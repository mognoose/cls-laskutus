@extends('layouts.app')

@section('content')

@if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }} 
    </div>
@endif

@auth
<div class="row">
    <div class="col-sm">
        <h1>Welcome {{ Auth::user()->name }}</h1>
    </div>
</div>

<div class="row">
    <div class="col-sm" style="text-align:center;">

        <a href="/offers/add" class="front-btn">
            <img src="{{ URL::to('img/offer.svg') }}">
            New offer
        </a>

        <a href="/products/add" class="front-btn">
            <img src="{{ URL::to('img/product.svg') }}">
            New product
        </a>

        <a href="/customers/add" class="front-btn">
            <img src="{{ URL::to('img/customer.svg') }}">
            New customer
        </a>
    
    </div>
</div>
@endauth
@endsection
