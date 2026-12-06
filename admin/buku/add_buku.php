<?php
// Mengambil ID buku terakhir untuk format otomatis (bisa dihapus jika tidak diperlukan)
$carikode = mysqli_query($koneksi, "SELECT id_buku FROM tb_buku ORDER BY id_buku DESC LIMIT 1");
$datakode = mysqli_fetch_array($carikode);

if ($datakode) {
    // Mengambil 3 karakter setelah "B" dari ID buku terakhir
    $kode = $datakode['id_buku'];
    $urut = substr($kode, 1, 3);
    $tambah = (int) $urut + 1;
} else {
    // Jika tabel kosong, mulai dari B001
    $tambah = 1;
}

if (strlen($tambah) == 1) {
    $format = "B" . "00" . $tambah;
} else if (strlen($tambah) == 2) {
    $format = "B" . "0" . $tambah;
} else if (strlen($tambah) == 3) {
    $format = "B" . $tambah;
}
?>

<section class="content-header">
    <ol class="breadcrumb">
        <li>
            <a href="index.php">
                <i class="fa fa-home"></i>
                <b>E-Library SMPN 3 Pekalongan</b>
            </a>
        </li>
    </ol>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Tambah Buku</h3>
                </div>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label>ID Buku</label>
                            <input type="text" name="id_buku" id="id_buku" class="form-control" placeholder="Masukkan ID Buku" value="<?php echo $format; ?>"/>
                        </div>

                        <div class="form-group">
                            <label>Judul Buku</label>
                            <input type="text" name="judul_buku" id="judul_buku" class="form-control" placeholder="Judul Buku">
                        </div>

                        <div class="form-group">
                            <label>Pengarang</label>
                            <input type="text" name="pengarang" id="pengarang" class="form-control" placeholder="Nama Pengarang">
                        </div>

                        <div class="form-group">
                            <label>Penerbit</label>
                            <input type="text" name="penerbit" id="penerbit" class="form-control" placeholder="Penerbit">
                        </div>

                        <div class="form-group">
                            <label>Tahun Terbit</label>
                            <input type="number" name="th_terbit" id="th_terbit" class="form-control" placeholder="Tahun Terbit">
                        </div>

                        <div class="form-group">
                            <label>Rak Buku</label>
                            <input type="text" name="rak_buku" id="rak_buku" class="form-control" placeholder="Rak Buku">
                        </div>

                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" id="stok" class="form-control" placeholder="Stok">
                        </div>

                    </div>

                    <div class="box-footer">
                        <input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
                        <a href="?page=MyApp/data_buku" class="btn btn-warning">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php

if (isset($_POST['Simpan'])) {
    $id_buku = $_POST['id_buku'];
    $judul_buku = $_POST['judul_buku'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $th_terbit = $_POST['th_terbit'];
    $rak_buku = $_POST['rak_buku'];
    $stok = $_POST['stok'];

    // Validasi ID buku
    if (empty($id_buku)) {
        echo "<script>
            Swal.fire({
                title: 'ID Buku tidak boleh kosong!',
                icon: 'error',
                confirmButtonText: 'OK'
            })</script>";
    } else {
        // Periksa apakah ID Buku sudah ada
        $cek_id_buku = mysqli_query($koneksi, "SELECT id_buku FROM tb_buku WHERE id_buku = '$id_buku'");
        if (mysqli_num_rows($cek_id_buku) > 0) {
            echo "<script>
                Swal.fire({
                    title: 'ID Buku sudah ada!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                })</script>";
        } else {
            // Simpan data buku
            $sql_simpan = "INSERT INTO tb_buku (id_buku, judul_buku, pengarang, penerbit, th_terbit, rak_buku, stok) 
            VALUES ('$id_buku', '$judul_buku', '$pengarang', '$penerbit', '$th_terbit', '$rak_buku', '$stok')";
            $query_simpan = mysqli_query($koneksi, $sql_simpan);
            mysqli_close($koneksi);

            if ($query_simpan) {
                echo "<script>
                    Swal.fire({
                        title: 'Tambah Data Berhasil',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.value) {
                            window.location = 'index.php?page=MyApp/data_buku';
                        }
                    })</script>";
            } else {
                echo "<script>
                    Swal.fire({
                        title: 'Tambah Data Gagal',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.value) {
                            window.location = 'index.php?page=MyApp/add_buku';
                        }
                    })</script>";
            }
        }
    }
}
?>
