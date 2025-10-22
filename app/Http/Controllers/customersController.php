<?php

namespace App\Http\Controllers;

use App\customer;

use Illuminate\Http\Request;

class customersController extends Controller
{


    public function index()
    {
        
        $customers = customer::all();
        
        return view('customers.index', compact('customers'));
    }
    


    public function show(customer $customer)
    {
        return view('customers.show', compact('customer'));
    }


    public function add()
    {
        return view('customers.add');
    }

    public function patch($id)
    {
        $this->validate(request(), [
            'id' => 'required',
            'name' => 'required',
        ]);

        customer::where('id', $id)->delete();

        customer::create([
            'id' => request('id'),
            'name' => request('name'),
            'contactname' => request('contactname'),
            'contactnumber' => request('contactnumber'),
            'address' => request('address'),
            'zip' => request('zip'),
            'city' => request('city'),
            'phone' => request('phone'),
            'email' => request('email')
            ]);
            
        return redirect('/customers');
    }

    public function store()
    {
        $this->validate(request(), [
            'id' => 'required',
            'name' => 'required',
        ]);

        customer::create([
            'id' => request('id'),
            'name' => request('name'),
            'contactname' => request('contactname'),
            'contactnumber' => request('contactnumber'),
            'address' => request('address'),
            'zip' => request('zip'),
            'city' => request('city'),
            'phone' => request('phone'),
            'email' => request('email')
            ]);
            
        return redirect('/customers');
    }


    public function delete($id) {
        
        customer::where('id', $id)->delete();
        
        return redirect('/customers');
    }


}
