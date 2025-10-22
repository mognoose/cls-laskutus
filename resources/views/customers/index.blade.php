@extends ('layouts.app')

@section ('content')
<div class="row">
    <div class="col-sm">
        <h1>Customers</h1>
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <a class="btn btn-outline-primary"  href="/customers/add"> + Add new</a>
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
            @foreach ($customers as $customer)
            <tbody>
                <tr>
                    <td>{{ $customer->id }}</td>    
                    <td>{{ $customer->name }}</td>    
                    <td style="text-align: right;">
                        <a class="btn btn-outline-primary" href="/customers/{{ $customer->id }}">Edit</a>
                        <a class="btn btn-outline-danger"  href="/customers/delete/{{ $customer->id }}">Delete</a>
                    </td>
                </tr>
            </tbody>
            @endforeach
        </table>
    </div>
</div>
@endsection
