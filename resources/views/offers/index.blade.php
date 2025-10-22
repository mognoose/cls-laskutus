@extends ('layouts.app')

@section ('content')
<div class="row">
    <div class="col-sm">
        <h1>Offers</h1>
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <a class="btn btn-outline-primary"  href="/offers/add"> + Add new</a>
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
            @foreach ($offers as $offer)
                @if($offer->status == "1")


            <tbody>
                <tr>
                    <td>{{ $offer->id }}</td>
                    <td>
                    @foreach ($customers as $customer)
                        @if ($customer->id == $offer->customer)
                            {{ $customer->name }}
                        @endif
                    @endforeach
                    </td>
                    <td style="text-align: right;">
                        <a class="btn btn-outline-primary" href="/offers/{{ $offer->id }}">Edit</a>
                        <a class="btn btn-outline-danger"  href="/offers/delete/{{ $offer->id }}">Delete</a>
                    </td>
                </tr>
            </tbody>
                @endif
            @endforeach
        </table>
    </div>
</div>
@endsection
