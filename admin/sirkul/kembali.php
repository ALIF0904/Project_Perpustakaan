
<?php

if (isset($_GET['kode'])) {

    $id_sk = $_GET['kode'];

    try {

        // Memulai transaksi
        mysqli_begin_transaction($koneksi);

        // 1. Ambil data peminjaman berdasarkan ID sirkulasi
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_buku, id_anggota, tgl_pinjam, tgl_kembali
             FROM tb_sirkulasi
             WHERE id_sk = ?
             FOR UPDATE"
        );

        if (!$stmt) {
            throw new Exception(mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, "s", $id_sk);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $id_buku,
            $id_anggota,
            $tgl_pinjam,
            $tgl_kembali
        );

        $data_ditemukan = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if (!$data_ditemukan) {
            throw new Exception("Data peminjaman tidak ditemukan!");
        }

        // 2. Tambahkan stok buku
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE tb_buku
             SET stok = stok + 1
             WHERE id_buku = ?"
        );

        if (!$stmt) {
            throw new Exception(mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, "s", $id_buku);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) != 1) {
            throw new Exception("Stok buku gagal diperbarui!");
        }

        mysqli_stmt_close($stmt);

        // 3. Simpan data ke tabel riwayat sirkulasi
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO tb_riwayat_sirkulasi
            (
                id_sk,
                id_buku,
                id_anggota,
                tgl_pinjam,
                status,
                tgl_kembali,
                tgl_dikembalikan
            )
            VALUES (?, ?, ?, ?, 'KEM', ?, CURDATE())"
        );

        if (!$stmt) {
            throw new Exception(mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $id_sk,
            $id_buku,
            $id_anggota,
            $tgl_pinjam,
            $tgl_kembali
        );

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) != 1) {
            throw new Exception("Riwayat pengembalian gagal disimpan!");
        }

        mysqli_stmt_close($stmt);

        // 4. Hapus data dari tabel sirkulasi aktif
        $stmt = mysqli_prepare(
            $koneksi,
            "DELETE FROM tb_sirkulasi
             WHERE id_sk = ?"
        );

        if (!$stmt) {
            throw new Exception(mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, "s", $id_sk);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) != 1) {
            throw new Exception("Data sirkulasi gagal dihapus!");
        }

        mysqli_stmt_close($stmt);

        // 5. Simpan seluruh transaksi
        mysqli_commit($koneksi);

        echo "<script>
            Swal.fire({
                title: 'Pengembalian Berhasil',
                text: 'Stok buku bertambah dan riwayat pengembalian berhasil disimpan.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location = 'index.php?page=data_sirkul';
            });
        </script>";

    } catch (Throwable $e) {

        // Batalkan seluruh perubahan jika terjadi kesalahan
        mysqli_rollback($koneksi);

        echo "<script>
            Swal.fire({
                title: 'Pengembalian Gagal',
                text: " . json_encode($e->getMessage()) . ",
                icon: 'error',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location = 'index.php?page=data_sirkul';
            });
        </script>";
    }
}

?>
