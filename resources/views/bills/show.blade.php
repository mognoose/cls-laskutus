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
                    <h2>Lasku</h2>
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
                            <?php
                                $customerCurrent = [
                                    "name" => $customer->name,
                                    "contact" => $customer->contactname,
                                    "number" => $customer->contactnumber,
                                    "address" => $customer->address,
                                    "zip" => $customer->zip,
                                    "city" => $customer->city
                                ];
                            ?>
                        @endif
                    @endforeach
                    <p>
                        {{ $customerCurrent['name'] }}<br>
                        {{ $customerCurrent['contact'] }}<br>
                        {{ $customerCurrent['number'] }}<br>
                        {{ $customerCurrent['address'] }}<br>
                        {{ $customerCurrent['zip'] }}<br>
                        {{ $customerCurrent['city'] }}
                    </p>
                </div>

                <div class="col-md-3">
                    <p>
                        Päivämäärä:<br>
                        Laskunumero:<br>
                        Maksuehto:<br>
                        Eräpäivä:
                    </p>
                </div>

                <?php
                    //GET BILL ID
                    $billID = "error";
                    foreach($bills as $bill){
                        if($bill->offer == $offerID){
                            $billID = $bill->id;
                            $billDate = $bill->date;
                        }
                    }
                ?>

                <div class="col-md-3">
                    <p>
                        {{ $billDate }}<br>
                        <span id="refnr">{{ $billID }}</span><br>
                        14 PV NETTO<br>
                        {{ $due = date("j.n.Y", strtotime( "$billDate +2 week")) }}
                    </p>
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
    <hr>
<div class="row">
    <div class="col-md-6 border" style="border-right: 0px !important;">
        <div class="row">
            <div class="col-2 border" style="font-size: 0.5em !important; text-align: right; border-right: 0px !important;">
                Saajan tilinumero
            </div>
            <div class="col-10 border">
                IBAN<br>
                FI73 5741 4020 1231 42
            </div>
        </div>
        <div class="row">
            <div class="col-2 border" style="font-size: 0.5em !important; text-align: right; border-right: 0px !important;">
                Saaja
            </div>
            <div class="col border">
            CL Szilagyi Designs Oy
            </div>
        </div>
        <div class="row">
            <div class="col-2 border" style="font-size: 0.5em !important; text-align: right; border-right: 0px !important;">
                Maksajan tiedot
            </div>
            <div class="col border" style="height: 145px;">

                {{ $customerCurrent['name'] }}<br>
                {{ $customerCurrent['contact'] }}<br>
                {{ $customerCurrent['number'] }}<br>
                {{ $customerCurrent['address'] }}<br>
                {{ $customerCurrent['zip'] }}&nbsp;
                {{ $customerCurrent['city'] }}
                
            </div>
        </div>
        <div class="row">
            <div class="col-2 border" style="font-size: 0.5em !important; text-align: right; border-right: 0px !important;">
                Tililtä
            </div>
            <div class="col-10 border">
                &nbsp;
            </div>
        </div>
    </div>
    <div class="col-md-6 border" style="height: 300px;">
        <div class="row">
            <div class="col border" style="height: 200px;">
                &nbsp;
            </div>
        </div>
        <div class="row" style="border-color: #F00 !important;">
            <div class="col-2 border" style="font-size: 0.5em !important;">
                Viitenro
            </div>
            <div class="col-10 border" id="ref">
                VIITE#
            </div>
        </div>
        <div class="row">
            <div class="col-2 border" style="font-size: 0.5em !important;">
                Eräpäivä
            </div>
            <div class="col-4 border">
                {{ $due }}
            </div>
            <div class="col-6 border" id="sum">
                
            </div>
            
    </div>
</div>
</div>



                </div>
            </div>
        </div>
    </div>
</div>
         
            
            <div class="row">
                <div class="col-md-12" style="text-align: center;">
                <input type="hidden" class="form-control" id="productsInput" name="products" value="{{ $offeredProducts }}">

                    <button onclick="printing()" class="btn btn-outline-primary">Print</button>
                    <a href="/bills" class="btn btn-outline-danger">Close</a>
                </div>
            </div>
                
            @include ('errors')
        </form>



<script>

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
                    name +
                "</div>"+
                "<div class='col-md-1' style='text-align: right;'>"+
                    price +
                "</div>"+
                "<div class='col-md-2' style='text-align: right;'>"+
                    row.discount +
                " %</div>"+
                "<div class='col-md-2' style='text-align: right;'>"+
                    row.amount +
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
    document.getElementById('sum').innerHTML = totalalv;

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

function referencenumber() {
  var billId = document.getElementById('refnr').innerHTML;

  var astring = billId.charAt(6);
  var a = parseInt(astring)*7; 
  
  var bstring = billId.charAt(5);
  var b = parseInt(bstring)*3; 
  
  var cstring = billId.charAt(4);
  var c = parseInt(cstring); 
  
  var dstring = billId.charAt(3);
  var d = parseInt(dstring)*7; 
  
  var estring = billId.charAt(2);
  var e = parseInt(estring)*3; 
  
  var fstring = billId.charAt(1);
  var f = parseInt(fstring); 
  
  var gstring = billId.charAt(0);
  var g = parseInt(gstring)*7; 
  
  var checkSum = 1000-a-b-c-d-e-f-g;
  var checkStr = String(checkSum);
  var ref = billId + checkStr.charAt(2);
  
  document.getElementById('ref').innerHTML = ref;

}


renderRows();

</script>

@endsection
