<?php
Orders list and the receipt/detail page/ SQL view
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('vw_sales_summary');

        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('order_id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('order_date', 'desc')->paginate(10)->appends($request->all());
        return view('orders', compact('orders'));
    }

    public function show($id)
    {
        //Fetches the line items of one order
        $order = DB::table('vw_sales_summary')->where('order_id', $id)->first();
        $items = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('order_items.*', 'products.name as product_name')
            ->where('order_id', $id)
            ->get();

        $vatAmount = $order->total_amount - ($order->total_amount / 1.12);
        $subtotal = $order->total_amount - $vatAmount;

        return view('orders.show', compact('order', 'items', 'vatAmount', 'subtotal'));
    }

    // POS Interface (Replaces the old Create Order)
    public function pos()
    {
        //Populates the POS product grid — only in-stock, non-archived products are sellable.
        $products = DB::table('products')
            ->where('stock_quantity', '>', 0)
            ->whereNull('deleted_at')
            ->get();
        $customers = DB::table('customers')->get();
        
        return view('pos', compact('products', 'customers'));
    }

    // POS Checkout (Handles everything)
    public function posCheckout(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'cart_data' => 'required|json',
        ]);

        $cart = json_decode($request->cart_data, true);
        if (empty($cart)) {
            return back()->with('error', 'The cart is empty.');
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['qty'];
            }
            
            $vat = $subtotal * 0.12;
            $totalAmount = $subtotal + $vat;

            $orderId = DB::table('orders')->insertGetId([
                'customer_id' => $request->customer_id,
                'user_id' => auth()->id(),
                'order_date' => now(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($cart as $item) {
                $product = DB::table('products')->where('id', $item['id'])->first();
                if ($product->stock_quantity < $item['qty']) {
                    throw new \Exception("Not enough stock for {$product->name}.");
                }

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            
            DB::table('user_notifications')->insert([
                'title' => 'New Order',
                'message' => 'Order #ORD-' . $orderId . ' was processed successfully.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $updatedProduct = DB::table('products')->where('id', $cart[0]['id'])->first();
            if ($updatedProduct && $updatedProduct->stock_quantity <= 15) {
                DB::table('user_notifications')->insert([
                    'title' => '⚠️ Low Stock Alert',
                    'message' => 'Only ' . $updatedProduct->stock_quantity . ' items left for ' . $updatedProduct->name . '.',
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return redirect('/orders')->with('success', 'Order successfully processed!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    public function pay(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $order = DB::table('orders')->where('id', $id)->first();
            DB::table('payments')->insert([
                'order_id' => $id,
                'payment_date' => now(),
                'amount_paid' => $order->total_amount,
                'payment_method' => $request->payment_method ?? 'Cash',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('orders')->where('id', $id)->update([
                'status' => 'delivered', 
                'updated_at' => now(),
            ]);
            DB::commit();
            return redirect('/orders')->with('success', 'Payment recorded successfully via ' . ($request->payment_method ?? 'Cash') . '!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        DB::beginTransaction();
        try {
            $items = DB::table('order_items')->where('order_id', $id)->get();
            foreach ($items as $item) {
                DB::table('products')->where('id', $item->product_id)->increment('stock_quantity', $item->quantity);
            }
            DB::table('orders')->where('id', $id)->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);
            DB::commit();
            return redirect('/orders')->with('success', 'Order cancelled and stock returned!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Cancellation failed: ' . $e->getMessage());
        }
    }
}