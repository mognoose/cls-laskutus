@extends ('layouts.app')

@section ('content')


<div class="row justify-content-center" id="paper">
    <div class="col-md-12">
        <div class="card paper">
            <div class="row">
                <div class="col-sm">
                    <h2>CLS Designs</h2>
                </div>
                <div class="col-sm">
                    <h2>Tarjous</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                <p>
                CL Szilagyi Designs Oy<br>
                Pukkilankuja 32<br>
                61800 Kauhajoki<br>
                </p>

                    @foreach($customers as $customer)
                        @if ($customer->id == $customerID)
                            <p>
                                {{ $customer->name }}<br>
                                {{ $customer->contactname }}<br>
                                {{ $customer->contactnumber }}<br>
                                {{ $customer->address }}<br>
                                {{ $customer->zip }}<br>
                                {{ $customer->city }}
                            </p>
                        @endif
                    @endforeach
                </div>

                <div class="col-md-3">
                    <p>
                        Päivämäärä:<br>
                        Tarjousnumero:<br>
                        Tarjous voimassa:
                    </p>
                </div>

                <div class="col-md-3">
                    <p>
                        {{ date("j.n.Y") }}<br>
                        {{ $offerID }}<br>
                        {{ date("j.n.Y", strtotime("+2 week")) }}
                    </p>
                </div>

            </div>
<hr class="addProduct">
            <div class="form-group row addProduct">
                <label for="products" class="col-sm-2 col-form-label text-md-right">Add product:</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" id="productselector" name="productselector" list="productSelection" onchange="addProduct(this.value, '{{ $products }}')">
                <datalist id="productSelection">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} {{ $product->price }} €</option>
                    @endforeach
                </datalist>
                </div>
            </div>
<hr>
            <div class="row">
                <div class="col-md-1">
                <span style="font-weight: bold;">ID</span>
                </div>
                <div class="col-md-4">
                <span style="font-weight: bold;">Nimike</span>
                </div>
                <div class="col-md-1" style="text-align: right;">
                <span style="font-weight: bold;">á Hinta</span>
                </div>
                <div class="col-md-2" style="text-align: right;">
                <span style="font-weight: bold;">Alennus</span>
                </div>
                <div class="col-md-2" style="text-align: right;">
                <span style="font-weight: bold;">Määrä</span>
                </div>
                <div class="col-md-2" style="text-align: right;">
                <span style="font-weight: bold;">Yhteensä</span>
                </div>
            </div>

            <div id ="products">



            </div>

<hr>

            <div class="row">
                <div class="col-sm-7" style="text-align: right;">
                    <?php
                        $total = 0;
                        $alvPercent=24;
                        $alv = $total*$alvPercent/100;
                    ?>
                </div>
                <div class="col-sm-3" style="text-align: right;">
                    <p>Yhteensä (ALV 0%)</p>
                    <p>ALV {{ $alvPercent }}%</p>
                    <p style="font-weight: bold">Yhteensä</p>
                </div>
                <div class="col-sm-2" style="text-align: right;">
                    <p id="total">0.00 €</p>
                    <p id="alv">0.00 €</p>
                    <p id="totalalv" style="font-weight: bold">0.00 €</p>
                </div>
            </div>
<div id="transfer-form">
<hr>
@include('layouts.paperfooter')
</div>

                </div>
            </div>
        </div>
    </div>
</div>
         
            
            <div class="row">
                <div class="col-md-12" style="text-align: center;">
                    <form method="POST" action="/offers/{{ $offerID }}">
                    {{ csrf_field() }}
                    <input type="hidden" class="form-control" id="id" name="id" value="{{ $offerID }}">
                    <input type="hidden" class="form-control" id="customer" name="customer" value="{{ $customerID }}">
                    <input type="hidden" class="form-control" id="productsInput" name="products" value="{{ $offeredProducts }}">
                    <input type="hidden" class="form-control" id="status" name="status" value="1">

                    <button type="submit" class="btn btn-outline-success">Save</button>
                    <a href="#" onclick="printing()" class="btn btn-outline-primary">Print</a>
                    <a href="/offers/bill/{{ $offerID }}" class="btn btn-outline-primary">Bill</a>
                    <a href="/offers" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
                
            @include ('errors')
        </form>

<script>
  

function addProduct(id){

    var data = document.getElementById('productsInput').value;

    var values = new Object();
        values["id"] = id;
        values["discount"] = 0;
        values["amount"] = 1;

    if(data == 0){
        var firstEntry = '{ "product" : [{ "id":"' + id + '" , "discount":"0" , "amount":"1" } ]}';
        data = JSON.parse(firstEntry);
    }
    else{
        data = JSON.parse(data);
        data.product.push(values);
    }
    
    document.getElementById('productsInput').value = JSON.stringify(data);
    document.getElementById('productselector').value = null;
    renderRows()
}

function renderRows(products){

var name;
var price;

var data = document.getElementById('productsInput').value;
data = JSON.parse(data);

var allProducts = JSON.parse('<?php echo $products ?>');

document.getElementById('products').innerHTML = "";

var totals = 0;

var i = 0;
    data.product.forEach(
        function renderRow(row) {

            allProducts.forEach(
                function getDetails(product) {
                    if(product.id == row.id){
                        name = product.name;
                        price = product.price;
                    }
                }
            );

            var rawtotal = row.amount * (price - ((row.discount*price)/100))

            total = parseFloat(Math.round(rawtotal * 100) / 100).toFixed(2);

            var rowHTML = "<div class='row'>"+
                "<div class='col-md-1'>"+
                    row.id +
                "</div>"+
                "<div class='col-md-4'>"+
                "<a href='#' onclick='removeRow(" + i + ")' class='btn btn-outline-danger jsButtons'> X </a> "+
                    name +
                "</div>"+
                "<div class='col-md-1' style='text-align: right;'>"+
                    price +
                " €</div>"+
                "<div class='col-md-2' style='text-align: right;'>"+
                    "<a href='#' class='btn btn-outline-danger jsButtons' onclick='decreaseDiscount(" + i + ")'> - </a>"+
                    "<input class='value' value='" + row.discount + "' onchange='setDiscount(this.value, " + i + ")' type='text'>"+
                    "<a href='#' class='btn btn-outline-success jsButtons' onclick='increaseDiscount(" + i + ")'> + </a>"+
                "</div>"+
                "<div class='col-md-2' style='text-align: right;'>"+
                    "<a href='#' class='btn btn-outline-danger jsButtons' onclick='decreaseAmount(" + i + ")'> - </a>"+
                    "<input class='value' value='" + row.amount + "' onchange='setAmount(this.value, " + i + ")' type='text'>"+
                    "<a href='#' class='btn btn-outline-success jsButtons' onclick='increaseAmount(" + i + ")'> + </a> "+
                "</div>"+
                "<div class='col-md-2' style='text-align: right;'>"+
                    total +
                "€ </div>"+
            "</div>";
            i++;
            totals = totals + rawtotal;
        document.getElementById('products').innerHTML += rowHTML;

        }
    );

    alvPercent = 24

    var alv = totals*alvPercent/100;
    var totalalv = totals + alv;

    totals = parseFloat(Math.round(totals * 100) / 100).toFixed(2);
    alv = parseFloat(Math.round(alv * 100) / 100).toFixed(2);
    totalalv = parseFloat(Math.round(totalalv * 100) / 100).toFixed(2);

    document.getElementById('total').innerHTML = totals;
    document.getElementById('alv').innerHTML = alv;
    document.getElementById('totalalv').innerHTML = totalalv;

}

	  
function removeRow(row){
    var data = document.getElementById('productsInput').value;
    data = JSON.parse(data);

    delete data.product[row];
    data.product.splice(row,1);

    
    document.getElementById('productsInput').value = JSON.stringify(data);
    renderRows();

}
	
	
	  
function decreaseDiscount(row){
    var data = document.getElementById('productsInput').value;
    data = JSON.parse(data);

    data.product[row].discount--;
    
    document.getElementById('productsInput').value = JSON.stringify(data);
    renderRows();

}
	
	
		  
function setDiscount(value, row){
    var data = document.getElementById('productsInput').value;
    data = JSON.parse(data);

    data.product[row].discount = value;
    
    document.getElementById('productsInput').value = JSON.stringify(data);
    renderRows();

  }
	
	
	  
function increaseDiscount(row){
    var data = document.getElementById('productsInput').value;
    data = JSON.parse(data);

    data.product[row].discount++;
    
    document.getElementById('productsInput').value = JSON.stringify(data);
    renderRows();

  }



function decreaseAmount(row){
    var data = document.getElementById('productsInput').value;
    data = JSON.parse(data);

    data.product[row].amount--;
    
    document.getElementById('productsInput').value = JSON.stringify(data);
    renderRows();

}

		  
function setAmount(value, row){
    var data = document.getElementById('productsInput').value;
    data = JSON.parse(data);

    data.product[row].amount = value;
    
    document.getElementById('productsInput').value = JSON.stringify(data);
    renderRows();

}
	
	
	
function increaseAmount(row){

    var data = document.getElementById('productsInput').value;
    data = JSON.parse(data);

    data.product[row].amount++;
    
    document.getElementById('productsInput').value = JSON.stringify(data);
    renderRows();

}

function printing()
{   
    var mywindow = window.open('', 'PRINT', 'height=1500,width=1050');


    mywindow.document.write('<link href="https://fonts.googleapis.com/css?family=Biryani" rel="stylesheet">');
    mywindow.document.write("<style>body{font-family: 'biryani';}</style>");

    mywindow.document.write('<html><head><title>' + document.title  + '</title>');
    mywindow.document.write("<link rel='stylesheet' type='text/css' href='/css/bootstrap.min.css'>");
    mywindow.document.write("<link rel='stylesheet' type='text/css' href='/css/style.css'>");
    mywindow.document.write("<link rel='stylesheet' type='text/css' href='/css/paper.css'>");
   
    mywindow.document.write("<link rel='stylesheet' type='text/css' href='printti.css'>");
    mywindow.document.write('</head><body style="color: #000 !important;>');
    mywindow.document.write(document.getElementById('paper').innerHTML);
    mywindow.document.write('</body></html>');

    mywindow.document.write('<script type="text/javascript">window.print(); window.close();</scri'+'pt>');

}


renderRows();

</script>


@endsection
