
<?php
// ==========================================
// KONFIGURASI MYSQLI
// ==========================================

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// ==========================================
// MENAMPILKAN ID SIRKULASI BERIKUTNYA
// ==========================================

try {
    $query_id = mysqli_query(
        $koneksi,
        "SELECT nomor_terakhir
         FROM tb_urutan_sirkulasi
         WHERE id = 1"
    );

    $data_id = mysqli_fetch_assoc($query_id);

    if (!$data_id) {
        throw new Exception(
            "Nomor urut belum tersedia. Periksa tabel tb_urutan_sirkulasi."
        );
    }

    // Cari ID terbesar dari tabel aktif dan riwayat
    $query_max = mysqli_query(
        $koneksi,
        "SELECT MAX(CAST(SUBSTRING(id_sk, 2) AS UNSIGNED)) AS nomor_max
         FROM (
             SELECT id_sk FROM tb_sirkulasi
             UNION ALL
             SELECT id_sk FROM tb_riwayat_sirkulasi
         ) AS semua_sirkulasi"
    );

    $data_max = mysqli_fetch_assoc($query_max);

    $nomor_terakhir = max(
        (int)$data_id['nomor_terakhir'],
        (int)($data_max['nomor_max'] ?? 0)
    );

    $format = "S" . str_pad(
        $nomor_terakhir + 1,
        3,
        "0",
        STR_PAD_LEFT
    );

} catch (Throwable $e) {
    die("Gagal membuat ID sirkulasi: " . htmlspecialchars($e->getMessage()));
}
?>

<section class="content-header">
    <h1>
        Sirkulasi
        <small>Buku</small>
    </h1>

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
                    <h3 class="box-title">Tambah Peminjaman</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool"
                            data-widget="collapse">
                            <i class="fa fa-minus"></i>
                        </button>

                        <button type="button" class="btn btn-box-tool"
                            data-widget="remove">
                            <i class="fa fa-remove"></i>
                        </button>
                    </div>
                </div>

                <!-- FORM PEMINJAMAN -->
                <form action="" method="post" id="form-peminjaman">

                    <div class="box-body">

                        <div class="form-group">
                            <label>ID Sirkulasi</label>

                            <input type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($format); ?>"
                                readonly>

                            <small class="text-muted">
                                ID dibuat otomatis saat peminjaman disimpan.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Nama Peminjam</label>

                            <select name="id_anggota"
                                class="form-control select2"
                                style="width: 100%;"
                                required>

                                <option value="" selected disabled>
                                    -- Pilih Anggota --
                                </option>

                                <?php
                                $query = mysqli_query(
                                    $koneksi,
                                    "SELECT * FROM tb_anggota ORDER BY nama ASC"
                                );

                                while ($row = mysqli_fetch_assoc($query)) {
                                ?>
                                    <option value="<?= htmlspecialchars($row['id_anggota']); ?>">
                                        <?= htmlspecialchars($row['id_anggota']); ?>
                                        -
                                        <?= htmlspecialchars($row['nama']); ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Buku</label>

                            <select name="id_buku"
                                class="form-control select2"
                                style="width: 100%;"
                                required>

                                <option value="" selected disabled>
                                    -- Pilih Buku --
                                </option>

                                <?php
                                $query = mysqli_query(
                                    $koneksi,
                                    "SELECT * FROM tb_buku ORDER BY judul_buku ASC"
                                );

                                while ($row = mysqli_fetch_assoc($query)) {
                                ?>
                                    <option
                                        value="<?= htmlspecialchars($row['id_buku']); ?>"
                                        <?= ((int)$row['stok'] <= 0) ? 'disabled' : ''; ?>>

                                        <?= htmlspecialchars($row['id_buku']); ?>
                                        -
                                        <?= htmlspecialchars($row['judul_buku']); ?>
                                        (Stok: <?= (int)$row['stok']; ?>)

                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tgl Pinjam</label>

                            <input type="date"
                                name="tgl_pinjam"
                                class="form-control"
                                required>
                        </div>

                    </div>

                    <div class="box-footer">

                        <button type="submit"
                            id="btn-simpan"
                            class="btn btn-info">
                            <i class="fa fa-save"></i> Simpan
                        </button>

                        <!-- Penanda proses penyimpanan -->
                        <input type="hidden" name="aksi" value="Simpan">

                        <a href="?page=data_sirkul"
                            class="btn btn-warning">
                            Batal
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>
</section>

<script>
// Mencegah pengiriman form berulang kali
document.getElementById('form-peminjaman').addEventListener('submit', function() {
    var tombol = document.getElementById('btn-simpan');

    tombol.disabled = true;
    tombol.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
});
</script>

<?php
// ==========================================
// PROSES PENYIMPANAN PEMINJAMAN
// ==========================================

// PERBAIKAN: memeriksa input hidden aksi
if (isset($_POST['aksi']) && $_POST['aksi'] === 'Simpan') {

    $id_buku = trim($_POST['id_buku'] ?? '');
    $id_anggota = trim($_POST['id_anggota'] ?? '');
    $tgl_p = trim($_POST['tgl_pinjam'] ?? '');

    // ======================================
    // 1. VALIDASI INPUT
    // ======================================

    if (
        empty($id_buku) ||
        empty($id_anggota) ||
        empty($tgl_p)
    ) {
        echo "<script>
            Swal.fire({
                title: 'Peminjaman Gagal',
                text: 'Semua kolom wajib diisi!',
                icon: 'error'
            });
        </script>";

    } else {

        $tanggal = DateTime::createFromFormat('Y-m-d', $tgl_p);

        if (!$tanggal || $tanggal->format('Y-m-d') !== $tgl_p) {

            echo "<script>
                Swal.fire({
                    title: 'Peminjaman Gagal',
                    text: 'Format tanggal tidak valid!',
                    icon: 'error'
                });
            </script>";

        } else {

            $tgl_k = date(
                'Y-m-d',
                strtotime('+7 days', strtotime($tgl_p))
            );

            try {

                // ======================================
                // 2. MULAI TRANSAKSI
                // ======================================

                mysqli_begin_transaction($koneksi);

                // ======================================
                // 3. KUNCI NOMOR URUT
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "SELECT nomor_terakhir
                     FROM tb_urutan_sirkulasi
                     WHERE id = 1
                     FOR UPDATE"
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $nomor_terakhir);

                $nomor_ditemukan = mysqli_stmt_fetch($stmt);

                mysqli_stmt_close($stmt);

                if (!$nomor_ditemukan) {
                    throw new Exception(
                        "Nomor urut sirkulasi tidak ditemukan!"
                    );
                }

                // ======================================
                // 4. CEK ID TERBESAR AKTIF DAN RIWAYAT
                // ======================================

                $query_max = mysqli_query(
                    $koneksi,
                    "SELECT MAX(CAST(SUBSTRING(id_sk, 2) AS UNSIGNED)) AS nomor_max
                     FROM (
                         SELECT id_sk FROM tb_sirkulasi
                         UNION ALL
                         SELECT id_sk FROM tb_riwayat_sirkulasi
                     ) AS semua_sirkulasi"
                );

                $data_max = mysqli_fetch_assoc($query_max);

                $nomor_terakhir = max(
                    (int)$nomor_terakhir,
                    (int)($data_max['nomor_max'] ?? 0)
                );

                // Membuat ID baru
                $nomor_baru = $nomor_terakhir + 1;

                $id_sk = "S" . str_pad(
                    $nomor_baru,
                    3,
                    "0",
                    STR_PAD_LEFT
                );

                // ======================================
                // 5. CEK ANGGOTA
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "SELECT id_anggota
                     FROM tb_anggota
                     WHERE id_anggota = ?
                     FOR UPDATE"
                );

                mysqli_stmt_bind_param($stmt, "s", $id_anggota);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $anggota_ditemukan);

                $anggota_ada = mysqli_stmt_fetch($stmt);

                mysqli_stmt_close($stmt);

                if (!$anggota_ada) {
                    throw new Exception("Anggota tidak ditemukan!");
                }

                // ======================================
                // 6. CEK PEMINJAMAN AKTIF DUPLIKAT
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "SELECT id_sk
                     FROM tb_sirkulasi
                     WHERE id_anggota = ?
                     AND id_buku = ?
                     AND status = 'PIN'
                     LIMIT 1
                     FOR UPDATE"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "ss",
                    $id_anggota,
                    $id_buku
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $id_duplikat);

                $sudah_meminjam = mysqli_stmt_fetch($stmt);

                mysqli_stmt_close($stmt);

                if ($sudah_meminjam) {
                    throw new Exception(
                        "Anggota masih memiliki peminjaman aktif untuk buku tersebut!"
                    );
                }

                // ======================================
                // 7. CEK DAN KUNCI STOK BUKU
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "SELECT stok
                     FROM tb_buku
                     WHERE id_buku = ?
                     FOR UPDATE"
                );

                mysqli_stmt_bind_param($stmt, "s", $id_buku);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $stok);

                $buku_ditemukan = mysqli_stmt_fetch($stmt);

                mysqli_stmt_close($stmt);

                if (!$buku_ditemukan) {
                    throw new Exception("Buku tidak ditemukan!");
                }

                if ($stok <= 0) {
                    throw new Exception("Stok buku habis!");
                }

                // ======================================
                // 8. KURANGI STOK BUKU
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "UPDATE tb_buku
                     SET stok = stok - 1
                     WHERE id_buku = ?
                     AND stok > 0"
                );

                mysqli_stmt_bind_param($stmt, "s", $id_buku);
                mysqli_stmt_execute($stmt);

                if (mysqli_stmt_affected_rows($stmt) !== 1) {
                    throw new Exception("Stok buku gagal dikurangi!");
                }

                mysqli_stmt_close($stmt);

                // ======================================
                // 9. SIMPAN DATA SIRKULASI
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO tb_sirkulasi
                    (
                        id_sk,
                        id_buku,
                        id_anggota,
                        tgl_pinjam,
                        status,
                        tgl_kembali,
                        tgl_dikembalikan
                    )
                    VALUES (?, ?, ?, ?, 'PIN', ?, NULL)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssss",
                    $id_sk,
                    $id_buku,
                    $id_anggota,
                    $tgl_p,
                    $tgl_k
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // ======================================
                // 10. SIMPAN LOG PEMINJAMAN
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO log_pinjam
                    (
                        id_buku,
                        id_anggota,
                        tgl_pinjam
                    )
                    VALUES (?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "sss",
                    $id_buku,
                    $id_anggota,
                    $tgl_p
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // ======================================
                // 11. UPDATE NOMOR URUT
                // ======================================

                $stmt = mysqli_prepare(
                    $koneksi,
                    "UPDATE tb_urutan_sirkulasi
                     SET nomor_terakhir = ?
                     WHERE id = 1"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "i",
                    $nomor_baru
                );

                mysqli_stmt_execute($stmt);

                if (mysqli_stmt_affected_rows($stmt) !== 1) {
                    throw new Exception(
                        "Gagal memperbarui nomor urut sirkulasi!"
                    );
                }

                mysqli_stmt_close($stmt);

                // ======================================
                // 12. COMMIT TRANSAKSI
                // ======================================

                mysqli_commit($koneksi);

                $pesan = json_encode(
                    "Data berhasil disimpan dengan ID Sirkulasi: " . $id_sk
                );

                echo "<script>
                    Swal.fire({
                        title: 'Peminjaman Berhasil',
                        text: $pesan,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.replace('index.php?page=data_sirkul');
                    });
                </script>";

            } catch (Throwable $e) {

                // Batalkan seluruh perubahan jika terjadi kesalahan
                mysqli_rollback($koneksi);

                $pesan_error = json_encode(
                    $e->getMessage(),
                    JSON_HEX_TAG |
                    JSON_HEX_APOS |
                    JSON_HEX_QUOT |
                    JSON_HEX_AMP
                );

                echo "<script>
                    Swal.fire({
                        title: 'Peminjaman Gagal',
                        text: $pesan_error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.replace('index.php?page=add_sirkul');
                    });
                </script>";
            }
        }
    }
}
?>
