<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;


class ProductController extends Controller
{
    public function index(){
        $products = Product::paginate(10);
        return view('products.index', compact('products'));
    }


    public function create(){
        return view('products.create');
    }


    public function store(StoreProductRequest $request){
        Product::create($request->validated());
        return redirect()->route('products.index')->with('success','Product created');
    }


    public function edit(Product $product){
        return view('products.edit', compact('product'));
    }


    public function update(StoreProductRequest $request, Product $product){
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success','Product updated');
    }


    public function destroy(Product $product){
        $product->delete();
        return back()->with('success','Product deleted');
    }
}
