<?php

namespace App\Http\Controllers;

use App\Product;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
                
        $products = Product::orderBy('id', 'asc')->get();
        
        return view('products.index', compact('products'));

    }


    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }


    public function add()
    {
        return view('products.add');
    }

    public function patch($id)
    {
        $this->validate(request(), [
            'id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'info' => 'required'
        ]);

        Product::where('id', $id)->delete();

        Product::create([
            'id' => request('id'),
            'name' => request('name'),
            'price' => request('price'),
            'info' => request('info')
            ]);
            
        return redirect('/products');
    }

    public function store()
    {
        $this->validate(request(), [
            'id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'info' => 'required'
        ]);

        Product::create([
            'id' => request('id'),
            'name' => request('name'),
            'price' => request('price'),
            'info' => request('info')
            ]);
            
        return redirect('/products');
    }


    public function delete($id) {
        
        Product::where('id', $id)->delete();
        
        return redirect('/products');
    }


}
