<?php
session_start();
require '../../app/config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Kasir</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
#barcode{
    font-size:24px;
    height:60px;
}
</style>

</head>
<body>
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between mb-3">

        <a href="../../app/dashboard/"
           class="btn btn-primary">
            ← Dashboard
        </a>

        <div>
            <button class="btn btn-warning">
                Hold (F3)
            </button>

            <button class="btn btn-danger">
                Batal (F4)
            </button>
        </div>

    </div>

</div>
<div class="container-fluid mt-3">

<div class="row">

<div class="col-md-8">

<div class="card">
<div class="card-header">
<h4>Scan Barcode</h4>
</div>

<div class="card-body">

<input
type="text"
id="barcode"
class="form-control"
placeholder="Scan Barcode..."
autocomplete="off"
autofocus>

</div>
</div>

<br>

<table class="table table-bordered">

<thead>
<tr>
<th>Barcode</th>
<th>Nama</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody id="keranjang">
</tbody>

</table>

</div>

<div class="col-md-4">

<div class="card">
<div class="card-body">

<h2>Total</h2>

<h1 id="total">
Rp 0
</h1>

<hr>

<button class="btn btn-success w-100">
Bayar (F2)
</button>

</div>
</div>

</div>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$("#barcode").keypress(function(e){

    if(e.which==13){

        let barcode = $(this).val();

        $.ajax({
            url:"scan.php",
            method:"POST",
            data:{barcode:barcode},

            success:function(data){

                $("#keranjang").append(data);

                $("#barcode").val('');
                $("#barcode").focus();

                hitungTotal();
            }
        });

    }

});

function hitungTotal(){

    let total = 0;

    $(".subtotal").each(function(){

        total += parseFloat($(this).data("subtotal"));

    });

    $("#total").html(
        "Rp " + total.toLocaleString('id-ID')
    );
}
</script>

</body>
</html>