<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name');

        // Checkbox logic for Archives
        if ($request->has('archived') && $request->archived == 'true') {
            $query->whereNotNull('products.deleted_at');
        } else {
            $query->whereNull('products.deleted_at');
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('products.name', 'like', '%' . $request->search . '%')
                  ->orWhere('products.id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('categories.name', $request->category);
        }

        $products = $query->paginate(10)->appends($request->all());
        $categories = DB::table('categories')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = DB::table('categories')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        DB::table('products')->insert([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect('/products')->with('success', 'Product added successfully!');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        //Powers the Product Catalog table with category name.//active or archive
        DB::table('products')->where('id', $id)->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'updated_at' => now(),
        ]);
        return redirect('/products')->with('success', 'Product updated successfully!');
    }

    // Replaced Destroy with Archive
    public function archive($id)
    {
        DB::table('products')->where('id', $id)->update(['deleted_at' => now()]);
        return redirect('/products')->with('success', 'Product archived successfully!');
    }

    // Replaced Destroy with Restore
    public function restore($id)
    {
        DB::table('products')->where('id', $id)->update(['deleted_at' => null]);
        return redirect('/products?archived=true')->with('success', 'Product restored successfully!');
    }
}