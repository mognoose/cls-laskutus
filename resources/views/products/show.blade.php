@extends ('layouts.app')

@section ('content')

<div class="row">
    <div class="col-sm">
        <h1>Edit product</h1>
    </div>
</div>
<div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
        <form method="POST" action="/products/{{ $product->id }}">

            {{ csrf_field() }}

            <div class="form-group row">
                <label for="id" class="col-sm-4 col-form-label text-md-right">ID:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="id" name="id" value="{{ $product->id }}">
                </div>
            </div>
            
            <div class="form-group row">
                <label for="name" class="col-sm-4 col-form-label text-md-right">Name:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}">
                </div>
            </div>

            <div class="form-group row">
                <label for="price" class="col-sm-4 col-form-label text-md-right">Price:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="price" name="price" value="{{ $product->price }}">
                </div>
            </div>

            <div class="form-group row">
                <label for="info" class="col-sm-4 col-form-label text-md-right">Info:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="info" name="info" value="{{ $product->info }}">
                </div>
            </div>
            
            <div class="form-group row">
                <label for="submit" class="col-sm-4 col-form-label text-md-right"></label>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-outline-primary">Save</button>
                    <a href="/products" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
                
            @include ('errors')
        </form>
        </div>
    </div>
</div>


@endsection