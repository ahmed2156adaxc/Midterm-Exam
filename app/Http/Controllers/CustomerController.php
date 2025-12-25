<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Show customer profile with credit balance
     */
    public function profile()
    {
        $user = auth()->user();
        return view('customer.profile', compact('user'));
    }

    /**
     * Show purchase history
     */
    public function purchaseHistory()
    {
        $purchases = auth()->user()->purchases()
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.purchases', compact('purchases'));
    }

    /**
     * Process product purchase
     */
    public function purchase(Request $request, $productId)
    {
        $user = auth()->user();
        $product = Product::findOrFail($productId);

        // Validate quantity
        $quantity = $request->input('quantity', 1);

        if ($quantity < 1) {
            return back()->with('error', 'Invalid quantity.');
        }

        // Check if product is in stock
        if (!$product->hasStock($quantity)) {
            return back()->with('error', 'Product is out of stock or insufficient quantity available.');
        }

        // Calculate total amount
        $totalAmount = $product->price * $quantity;

        // Check if customer has enough credit
        if (!$user->hasEnoughCredit($totalAmount)) {
            return back()->with('error', 'Insufficient Credit. You need ' . number_format($totalAmount, 2) . ' but have ' . number_format($user->credit, 2) . ' available.');
        }

        // Process purchase using transaction for data integrity
        try {
            DB::beginTransaction();

            // Deduct credit from customer
            $user->deductCredit($totalAmount);

            // Decrease product stock
            $product->decreaseStock($quantity);

            // Record purchase
            Purchase::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price_at_purchase' => $product->price,
                'total_amount' => $totalAmount,
            ]);

            DB::commit();

            return redirect()->route('purchases.history')
                ->with('success', 'Purchase successful! You bought ' . $quantity . ' x ' . $product->name . ' for $' . number_format($totalAmount, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Purchase failed. Please try again.');
        }
    }
}
