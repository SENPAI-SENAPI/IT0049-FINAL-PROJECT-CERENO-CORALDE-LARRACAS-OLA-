<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class SaleController extends Controller
{
    // Display sales history
    public function index()
    {
        $sales = Sale::with([
            'customer',
            'seller',
            'items.product',
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('sales.index', compact('sales'));
    }

    // Display record sale form
    public function create()
    {
        $products = Product::orderBy('name')->get();
        $customers = Customer::orderBy('id')->get();
        $users = User::orderBy('full_name')->get();

        return view('sales.create', compact(
            'products',
            'customers',
            'users'
        ));
    }

    // Save sale and sale items
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'customer_id' => [
                'nullable',
                'integer',
                'exists:customers,id',
            ],

            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'payment_method' => [
                'required',
                Rule::in([
                    'Cash',
                    'GCash',
                    'Credit Card',
                    'Debit Card',
                ]),
            ],
        ], [
            'product_id.required' => 'Please select a product.',
            'customer_id.exists' => 'Selected customer does not exist.',
            'user_id.required' => 'Please select a staff member.',
            'user_id.exists' => 'Selected staff member does not exist.',
            'quantity.required' => 'Please enter a quantity.',
            'quantity.min' => 'Quantity must be greater than zero.',
            'payment_method.required' => 'Please select a payment method.',
        ]);

        $totalAmount = DB::transaction(function () use ($validated) {

            // Lock product while processing the sale
            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (int) $validated['quantity'];

            // Check available stock
            if ($quantity > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Not enough stock. Available stock: '
                        . $product->stock_quantity,
                ]);
            }

            // Calculate sale amount
            $unitPrice = (float) $product->price;
            $subtotal = $unitPrice * $quantity;

            // Create sale record
            $sale = Sale::create([
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => $validated['user_id'],
                'total_amount' => $subtotal,
                'payment_method' => $validated['payment_method'],
            ]);

            // Create sale item
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ]);

            // Deduct product stock
            $product->stock_quantity -= $quantity;
            $product->save();

            return $subtotal;
        });

        return redirect('/sales/create')->with(
            'success',
            'Sale recorded successfully. Total: ₱'
                . number_format($totalAmount, 2)
        );
    }

// Delete a sale and restore product stock
public function destroy($id)
{
    DB::transaction(function () use ($id) {

        $sale = Sale::with('items')->findOrFail($id);

        // Restore the stock for every item in the sale
        foreach ($sale->items as $item) {

            $product = Product::where('id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if ($product) {
                $product->stock_quantity += $item->quantity;
                $product->save();
            }
        }

        // Delete associated sale items
        SaleItem::where('sale_id', $sale->id)->delete();

        // Delete the sale record
        $sale->delete();
    });

    return redirect('/sales')->with(
        'success',
        'Sale deleted successfully and product stock has been restored.'
    );
}
}
