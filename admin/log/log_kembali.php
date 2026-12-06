
<section class="content-header">
    <h1 style="text-align:center;">
        Riwayat Pengembalian Buku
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
                Data Riwayat Pengembalian
            </h3>
        </div>

        <div class="box-body">
            <div class="table-responsive">

                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="text-align:center; width:60px;">No</th>
                            <th style="text-align:center;">Buku</th>
                            <th style="text-align:center;">Peminjam</th>
                            <th style="text-align:center;">Tanggal Dikembalikan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        $sql = $koneksi->query("
                            SELECT
                                r.id_buku,
                                r.id_anggota,
                                b.judul_buku,
                                a.nama,
                                r.tgl_dikembalikan
                            FROM tb_riwayat_sirkulasi r
                            LEFT JOIN tb_buku b
                                ON r.id_buku = b.id_buku
                            LEFT JOIN tb_anggota a
                                ON r.id_anggota = a.id_anggota
                            WHERE r.status = 'KEM'
                            ORDER BY r.tgl_dikembalikan DESC
                        ");

                        if ($sql && $sql->num_rows > 0) {
                            while ($data = $sql->fetch_assoc()) {
                        ?>

                                <tr>
                                    <td style="text-align:center;">
                                        <?php echo $no++; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($data['judul_buku'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo htmlspecialchars($data['id_anggota'] ?? '-');
                                        echo ' - ';
                                        echo htmlspecialchars($data['nama'] ?? '-');
                                        ?>
                                    </td>

                                    <td style="text-align:center;">
                                        <?php
                                        if (!empty($data['tgl_dikembalikan'])) {
                                            $tanggal = DateTime::createFromFormat(
                                                'Y-m-d',
                                                $data['tgl_dikembalikan']
                                            );

                                            echo $tanggal
                                                ? $tanggal->format('d/m/Y')
                                                : '-';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                </tr>

                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="4" style="text-align:center;">
                                    Belum ada riwayat pengembalian buku.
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
