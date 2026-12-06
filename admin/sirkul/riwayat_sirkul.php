<section class="content-header">
    <h1 style="text-align:center;">
        Riwayat Sirkulasi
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

    <div class="box box-primary">

        <div class="box-header with-border">
            <h3 class="box-title">
                Data Riwayat Pengembalian Buku
            </h3>

            <div class="box-tools pull-right">
                <a href="?page=MyApp/print_riwayat"
                    class="btn btn-success btn-sm"
                    target="_blank">
                    <i class="glyphicon glyphicon-print"></i>
                    Print
                </a>
            </div>
        </div>

        <div class="box-body">
            <div class="table-responsive">

                <table id="example1" class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID SKL</th>
                            <th>ID Buku</th>
                            <th>Judul Buku</th>
                            <th>ID Anggota</th>
                            <th>Nama Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tgl Dikembalikan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php

                        $no = 1;

                        $sql = mysqli_query($koneksi, "
                            SELECT
                                r.id_sk,
                                r.id_buku,
                                b.judul_buku,
                                r.id_anggota,
                                a.nama,
                                r.tgl_pinjam,
                                r.tgl_kembali,
                                r.tgl_dikembalikan,
                                r.status
                            FROM tb_riwayat_sirkulasi r

                            LEFT JOIN tb_buku b
                                ON r.id_buku = b.id_buku

                            LEFT JOIN tb_anggota a
                                ON r.id_anggota = a.id_anggota

                            ORDER BY
                                CAST(SUBSTRING(r.id_sk, 2) AS UNSIGNED) ASC
                        ");

                        if (!$sql) {
                            die("Query gagal: " . mysqli_error($koneksi));
                        }

                        if (mysqli_num_rows($sql) > 0) {

                            while ($data = mysqli_fetch_assoc($sql)) {
                        ?>

                                <tr>
                                    <td><?php echo $no++; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($data['id_sk']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($data['id_buku']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($data['judul_buku'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($data['id_anggota']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($data['nama'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo !empty($data['tgl_pinjam'])
                                            ? date('d/m/Y', strtotime($data['tgl_pinjam']))
                                            : '-';
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo !empty($data['tgl_kembali'])
                                            ? date('d/m/Y', strtotime($data['tgl_kembali']))
                                            : '-';
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo !empty($data['tgl_dikembalikan'])
                                            ? date('d/m/Y', strtotime($data['tgl_dikembalikan']))
                                            : '-';
                                        ?>
                                    </td>

                                    <td>
                                        <span class="label label-success">
                                            <?php echo htmlspecialchars($data['status']); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php
                            }
                        } else {
                            ?>

                            <tr>
                                <td colspan="10" class="text-center">
                                    Belum ada riwayat sirkulasi.
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</section>