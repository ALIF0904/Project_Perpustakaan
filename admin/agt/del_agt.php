<?php
$kode = $_GET['kode'];

// Ambil data dari tb_anggota
$sql = $koneksi->query("SELECT * FROM tb_anggota WHERE id_anggota='$kode'");
$data = $sql->fetch_assoc();

if ($data) {
    // Masukkan ke tabel alumni
    $insert = $koneksi->query("INSERT INTO tb_alumni (id_anggota, nama, jekel, kelas, no_hp) VALUES (
        '".$data['id_anggota']."',
        '".$data['nama']."',
        '".$data['jekel']."',
        '".$data['kelas']."',
        '".$data['no_hp']."'
    )");

    if ($insert) {
        // Hapus dari tabel anggota
        $delete = $koneksi->query("DELETE FROM tb_anggota WHERE id_anggota='$kode'");
        if ($delete) {
            echo "<script>
                alert('Data berhasil dipindahkan ke alumni.');
                window.location.href='?page=MyApp/data_agt';
            </script>";
        } else {
            echo "<script>alert('Gagal menghapus dari data anggota.');</script>";
        }
    } else {
        echo "<script>alert('Gagal memasukkan ke data alumni.');</script>";
    }
} else {
    echo "<script>alert('Data tidak ditemukan.');</script>";
}
?>
