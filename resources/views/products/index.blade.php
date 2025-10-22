@extends ('layouts.app')

@section ('content')

<div class="row">
    <div class="col-sm">
        <h1>Products</h1>
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <a class="btn btn-outline-primary"  href="/products/add/"> + Add new</a>
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th></th>
                </tr>
            </thead>             
            @foreach ($products as $product)
            <tbody>
                <tr>
                    <td>{{ $product->id }}</td>    
                    <td>{{ $product->name }}</td>    
                    <td style="text-align: right;">
                        <a class="btn btn-outline-primary" href="/products/{{ $product->id }}">Edit</a>
                        <a class="btn btn-outline-danger"  href="/products/delete/{{ $product->id }}">Delete</a>
                    </td>
                </tr>
            </tbody>
            @endforeach
        </table>
    </div>
</div>
@endsection
