@extends ('layouts.app')

@section ('content')
<div class="row">
    <div class="col-sm">
        <h1>Bills</h1>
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
            <?php $list = []; ?>           
            @foreach ($offers as $offer)
                @if($offer->status == "2")
                    <?php
                    //GET BILL ID
                    $billID = "error";
                        foreach($bills as $bill){
                            if($bill->offer == $offer->id){
                                $billID = $bill->id;
                            }
                        }
                    $billInfo = [$billID, $offer->id, $offer->customer];
                    array_push($list, $billInfo);
                    ?>
                    @endif
                @endforeach

            <?php arsort($list); ?>


            @foreach ($list as $billInfo)
            <tbody>
                <tr>
                    <td>{{ $billInfo[0] }}</td>
                    <td>
                    @foreach ($customers as $customer)
                        @if ($customer->id == $billInfo[2])
                            {{ $customer->name }}
                        @endif
                    @endforeach
                    </td>
                    <td style="text-align: right;">
                        <a class="btn btn-outline-primary" href="/bills/{{ $billInfo[1] }}">View</a>
                        <a class="btn btn-outline-danger"  href="/bills/delete/{{ $billInfo[1] }}">Delete</a>
                    </td>
                </tr>
            </tbody>
            @endforeach
        </table>
    </div>
</div>
@endsection
