<?php
// Require composer autoload
require_once  '../koneksi/koneksi.php';
require_once  '../vendor/autoload.php';
// Create an instance of the class:
$mpdf = new \Mpdf\Mpdf();



$tgl_mulai = $_GET['tglm'];
$tgl_selesai = $_GET['tgls'];
$status = $_GET['status'];

 $semuadata = array();
	$ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan
		ON pembelian.id_pelanggan=pelanggan.id_pelanggan
		WHERE status='$status' AND tanggal_pembelian 
		BETWEEN '$tgl_mulai' AND '$tgl_selesai'");
	while($pecah = $ambil->fetch_assoc())
	{
		$semuadata[] = $pecah;
	}


//echo "<pre>";
//print_r($semuadata);
//echo "</pre>";

$html ='

<h2 style="text-align: center;">Data Laporan Pembelian</h2>
<div style="border: solid black; margin: 0 500px 0;"></div>
<table border="1" style="border: 1 solid darkblue; color: #232323; width: 100%; text-align: center; margin-top: 20px; padding: 5px;">
	<tr style="background: #35a9db; color: #fff;">
		<th>No</th>
		<th>Nama</th>
		<th>Tanggal</th>
		<th>Status</th>
		<th>Jumlah</th>
	</tr>';

	$total = 0;
	foreach ($semuadata as $key => $value):
    $total_belanja = $total+=$value['total_pembelian'];
    $no = $key+1;
    $nama = $value['nama_pelanggan'];
    $tanggal = date("d F Y", strtotime($value['tanggal_pembelian']));
    $status = $value['status'];
    $jumlah = number_format($value['total_pembelian']);
    $total_belanja = number_format($total_belanja);

	$html.='
	<tr>
		<th>'.$no.'</th>
		<th>'.$nama.'</th>
		<th>'.$tanggal.'</th>
		<th>'.$status.'</th>
		<th>Rp. '.$jumlah.'</th>
	</tr>';

	endforeach;

    $html.='
	<tr>
		<th colspan="4">Total</th>
		<th>Rp. '.$total_belanja.'</th>
	</tr>
</table>

';



// Write some HTML code:
$mpdf->WriteHTML($html);

// Output a PDF file directly to the browser
$mpdf->Output();

