<?php
// Menghitung jumlah buku
$sql = $koneksi->query("
    SELECT COUNT(id_buku) AS buku
    FROM tb_buku
");
$data = $sql->fetch_assoc();
$buku = $data['buku'];

// Menghitung jumlah anggota
$sql = $koneksi->query("
    SELECT COUNT(id_anggota) AS agt
    FROM tb_anggota
");
$data = $sql->fetch_assoc();
$agt = $data['agt'];

// Menghitung sirkulasi yang sedang berjalan
$sql = $koneksi->query("
    SELECT COUNT(id_sk) AS pin
    FROM tb_sirkulasi
    WHERE status = 'PIN'
");
$data = $sql->fetch_assoc();
$pin = $data['pin'];

// Menghitung riwayat pengembalian
$sql = $koneksi->query("
    SELECT COUNT(id_sk) AS kem
    FROM tb_riwayat_sirkulasi
    WHERE status = 'KEM'
");
$data = $sql->fetch_assoc();
$kem = $data['kem'];
?>

<!-- Content Header -->
<section class="content-header">
	<h1>
		Dashboard Administrator
	</h1>
</section>

<!-- Main content -->
<section class="content">

	<div class="row">

		<!-- Jumlah Buku -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-blue">
				<div class="inner">
					<h4><?= $buku; ?></h4>
					<p>Buku</p>
				</div>

				<div class="icon">
					<i class="ion ion-stats-bars"></i>
				</div>

				<a href="?page=MyApp/data_buku" class="small-box-footer">
					More info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<!-- Jumlah Anggota -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-yellow">
				<div class="inner">
					<h4><?= $agt; ?></h4>
					<p>Anggota</p>
				</div>

				<div class="icon">
					<i class="ion ion-person-add"></i>
				</div>

				<a href="?page=MyApp/data_agt" class="small-box-footer">
					More info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<!-- Sirkulasi Berjalan -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-green">
				<div class="inner">
					<h4><?= $pin; ?></h4>
					<p>Sirkulasi yang Sedang Berjalan</p>
				</div>

				<div class="icon">
					<i class="ion ion-stats-bars"></i>
				</div>

				<a href="?page=data_sirkul" class="small-box-footer">
					More info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<!-- Riwayat Pengembalian -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-red">
				<div class="inner">
					<h4><?= $kem; ?></h4>
					<p>Riwayat Pengembalian</p>
				</div>

				<div class="icon">
					<i class="ion ion-checkmark-circled"></i>
				</div>

				<a href="?page=riwayat_sirkul" class="small-box-footer">
					More info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

	</div>

</section>