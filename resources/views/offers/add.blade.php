@extends ('layouts.app')

@section ('content')

<div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card paper">

            <div class="form-group row">
                <label for="customer" class="col-sm-4 col-form-label text-md-right">Select customer:</label>
                <div class="col-md-6">
                <form method="POST" action="/offers/">
                    {{ csrf_field() }}
                    <input type="text" class="form-control" id="customer" name="customer" list="customers" onchange="this.form.submit()">
                    <datalist id="customers">
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </datalist>
                </form>
                </div>
            </div>



@endsection
