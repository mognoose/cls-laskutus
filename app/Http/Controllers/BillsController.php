<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\offer;
use App\customer;
use App\Product;
use App\bill;

class BillsController extends Controller
{
    public function index()
    {
                
        $offers = offer::orderBy('id', 'desc')->get();
        $customers = customer::orderBy('id', 'desc')->get();
        $products = product::orderBy('id', 'desc')->get();
        $bills = bill::orderBy('id', 'desc')->get();
        
        return view('bills.index', compact('offers', 'customers', 'products', 'bills'));
        
    }
    
public function show($id)
    {
        $offersInfo = offer::where('id', $id)->get();
        $offerInfo = $offersInfo[0];
        $offerID = $offerInfo->id;
        $customerID = $offerInfo->customer;
        $offeredProducts = $offerInfo->products;
        

        $slug = "?customer=".$customerID;


        $customers = customer::orderBy('id', 'asc')->get();
        $products = product::orderBy('id', 'asc')->get();
        $bills = bill::orderBy('id', 'asc')->get();

        //dd();
        return view("bills.show", compact('offerID', 'customerID', 'offeredProducts', 'slug', 'customers', 'products', 'bills'));
    }


public function cancel($id)
    {
        
        $offer = offer::where('id', $id)->get();

        $customer = $offer[0]->customer;
        $products = $offer[0]->products;
        
        //dd($products);

        offer::where('id', $id)->delete();
        bill::where('offer', $id)->delete();

        offer::create([
            'id' => $id,
            'customer' => $customer,
            'products' => $products,
            'status' => 1
            ]);
        return redirect('/bills');
        
    }


}
