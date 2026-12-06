
<?php
// Mengambil data dari tabel riwayat sirkulasi
$sql = mysqli_query($koneksi, "
    SELECT
        r.id_sk,
        r.id_buku,
        b.judul_buku,
        r.id_anggota,
        a.nama,
        r.tgl_pinjam,
        r.tgl_kembali,
        r.tgl_dikembalikan
    FROM tb_riwayat_sirkulasi r
    LEFT JOIN tb_buku b
        ON r.id_buku = b.id_buku
    LEFT JOIN tb_anggota a
        ON r.id_anggota = a.id_anggota
    WHERE r.status = 'KEM'
    ORDER BY r.tgl_dikembalikan DESC
");

if (!$sql) {
    die("Query laporan gagal: " . mysqli_error($koneksi));
}

$no = 1;
?>

<section class="content-header">
    <h1 style="text-align:center;">
        Laporan Sirkulasi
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

    <div class="box box-primary">

        <div class="box-header with-border">
            <button type="button"
                class="btn btn-success"
                onclick="bukaCetak()">
                <i class="glyphicon glyphicon-print"></i> Print
            </button>
        </div>

        <div class="box-body">
            <div class="table-responsive">

                <table id="example1"
                    class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID SKL</th>
                            <th>Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tgl Dikembalikan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (mysqli_num_rows($sql) > 0) { ?>

                            <?php while ($data = mysqli_fetch_assoc($sql)) { ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($data['id_sk']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['judul_buku'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            ($data['id_anggota'] ?? '-') .
                                            ' - ' .
                                            ($data['nama'] ?? '-')
                                        ); ?>
                                    </td>

                                    <td>
                                        <?= !empty($data['tgl_pinjam'])
                                            ? date('d/m/Y', strtotime($data['tgl_pinjam']))
                                            : '-'; ?>
                                    </td>

                                    <td>
                                        <?= !empty($data['tgl_kembali'])
                                            ? date('d/m/Y', strtotime($data['tgl_kembali']))
                                            : '-'; ?>
                                    </td>

                                    <td>
                                        <?= !empty($data['tgl_dikembalikan'])
                                            ? date('d/m/Y', strtotime($data['tgl_dikembalikan']))
                                            : '-'; ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada riwayat pengembalian buku.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</section>

<script>
function bukaCetak() {
    window.open(
        'admin/laporan/print_laporan.php',
        '_blank'
    );
}
</script>
