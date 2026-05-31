<?php

require '../../app/config/database.php';

$barcode = $_POST['barcode'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM barang
     WHERE barcode='$barcode'"
);

$barang = mysqli_fetch_assoc($query);

if(!$barang){
    exit;
}

$subtotal = $barang['harga_jual'];

?>

<tr>

<td><?= $barang['barcode']; ?></td>

<td><?= $barang['nama_barang']; ?></td>

<td><?= number_format($barang['harga_jual']); ?></td>

<td>1</td>

<td
class="subtotal"
data-subtotal="<?= $subtotal; ?>">
<?= number_format($subtotal); ?>
</td>

</tr>