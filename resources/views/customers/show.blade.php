@extends ('layouts.app')

@section ('content')

<div class="row">
    <div class="col-sm">
        <h1>Edit customer information</h1>
    </div>
</div>
<div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
        <form method="POST" action="/customers/{{ $customer->id }}">

            {{ csrf_field() }}

            <div class="form-group row">
                <label for="id" class="col-sm-4 col-form-label text-md-right">ID:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="id" name="id" value="{{ $customer->id }}">
                </div>
            </div>
            
            <div class="form-group row">
                <label for="name" class="col-sm-4 col-form-label text-md-right">Name:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="name" name="name" value="{{ $customer->name }}">
                </div>
            </div>

            <div class="form-group row">
                <label for="contactname" class="col-sm-4 col-form-label text-md-right">Contact:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="contactname" name="contactname" value="{{ $customer->contactname }}">
                </div>
            </div>

            <div class="form-group row">
                <label for="contactnumber" class="col-sm-4 col-form-label text-md-right">Contact number:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="contactnumber" name="contactnumber" value="{{ $customer->contactnumber }}">
                </div>
            </div>
            
            <div class="form-group row">
                <label for="address" class="col-sm-4 col-form-label text-md-right">Address:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="address" name="address" value="{{ $customer->address }}">
                </div>
            </div>

            <div class="form-group row">
                <label for="zip" class="col-sm-4 col-form-label text-md-right">Zip code:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="zip" name="zip" value="{{ $customer->zip }}">
                </div>
            </div>
         
            <div class="form-group row">
                <label for="city" class="col-sm-4 col-form-label text-md-right">City:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="city" name="city" value="{{ $customer->city }}">
                </div>
            </div>
         
            <div class="form-group row">
                <label for="phone" class="col-sm-4 col-form-label text-md-right">Phone:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="phone" name="phone" value="{{ $customer->phone }}">
                </div>
            </div>
         
            <div class="form-group row">
                <label for="email" class="col-sm-4 col-form-label text-md-right">Email:</label>
                <div class="col-md-6">
                    <input type="text" class="form-control" id="email" name="email" value="{{ $customer->email }}">
                </div>
            </div>
         
            
            <div class="form-group row">
                <label for="submit" class="col-sm-4 col-form-label text-md-right"></label>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-outline-primary">Save</button>
                    <a href="/customers" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
                
            @include ('errors')
        </form>
        </div>
    </div>
</div>


@endsection
