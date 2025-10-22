<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\offer;
use App\customer;
use App\Product;
use App\bill;

class OffersController extends Controller
{
    public function index()
    {
                
        $offers = offer::orderBy('id', 'desc')->get();
        $customers = customer::orderBy('id', 'desc')->get();
        $products = product::orderBy('id', 'desc')->get();
        
        return view('offers.index', compact('offers', 'customers', 'products'));
        
    }
    
    public function show($offer)
    {
        $offerInfo = offer::where('id', $offer)->get();
        $offerID = $offerInfo[0]->id;
        $customerID = $offerInfo[0]->customer;
        $offeredProducts = $offerInfo[0]->products;
        
        $customers = customer::orderBy('id', 'asc')->get();
        $products = Product::orderBy('id', 'asc')->get();
        return view("offers.show", compact('offerID', 'customerID', 'offeredProducts', 'customers', 'products'));
    }

    public function add()
    {


        $customers = customer::orderBy('id', 'asc')->get();
        $products = Product::orderBy('id', 'asc')->get();


        return view('offers.add', compact('id', 'customers', 'products'));
    }

    public function patch($id)
    {
        $this->validate(request(), [
            'id' => 'required',
            'customer' => 'required',
            'products' => 'required'
        ]);

        offer::where('id', $id)->delete();

        offer::create([
            'id' => request('id'),
            'customer' => request('customer'),
            'products' => request('products'),
            'status' => request('status')
            ]);
            
        return redirect('/offers');
    }

    public function store()
    {

        $offers = offer::latest('id', 'asc')->pluck('id');
        $offerid = $offers[0];
        $offerid++;

        $this->validate(request(), [
            'customer' => 'required'
        ]);

        offer::create([
            'id' => $offerid,
            'customer' => request('customer'),
            'products' => "",
            'status' => "1"
            ]);
            //dd($offerid);
        return redirect('/offers/'. $offerid );
    }


    public function delete($id) {
        
        offer::where('id', $id)->delete();
        
        return redirect('/offers');
    }

public function bill($id)
    {
        
        $offer = offer::where('id', $id)->get();

        $customer = $offer[0]->customer;
        $products = $offer[0]->products;
        
        //dd($products);

        offer::where('id', $id)->delete();

        offer::create([
            'id' => $id,
            'customer' => $customer,
            'products' => $products,
            'status' => 2
            ]);

        $bills = bill::latest('id', 'asc')->pluck('id');
        $billID = $bills[0];
        $billID++;
        
        bill::create([
            'id' => $billID,
            'offer' => $id,
            'date' => date("j.n.Y")
        ]);


        return redirect('/bills/'.$id);
        
    }


}
