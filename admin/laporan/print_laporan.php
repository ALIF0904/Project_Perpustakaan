
<?php
include __DIR__ . "/../../inc/koneksi.php";

// Mengambil data riwayat pengembalian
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

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sirkulasi - E-Library</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 25px;
            color: #000;
        }

        h3 {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 25px;
            font-size: 28px;
        }


        /* Tabel utama */
        #tabel-laporan {
            width: 100%;
            margin-top: 25px;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: none !important;
        }

        /* Border setiap sel */
        #tabel-laporan th,
        #tabel-laporan td {
            border: 1px solid #000 !important;
            padding: 10px 8px;
            text-align: center;
            vertical-align: middle;
            color: #000;
        }

        /* Header */
        #tabel-laporan th {
            background: #e5e5e5;
            font-weight: bold;
        }

        /* Baris data */
        #tabel-laporan td {
            background: #fff;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            body {
                margin: 0;
            }

            #tabel-laporan {
                width: 100% !important;
                border-collapse: separate !important;
                border-spacing: 0 !important;
            }

            #tabel-laporan th,
            #tabel-laporan td {
                border: 1px solid #000 !important;
                padding: 9px 6px;
            }

            #tabel-laporan th {
                background: #e5e5e5 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            #tabel-laporan thead {
                display: table-header-group;
            }

            #tabel-laporan tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <h3>
        <strong>Laporan Perpustakaan</strong>
    </h3>

    <table id="tabel-laporan">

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
                            <?= htmlspecialchars($data['nama'] ?? '-'); ?>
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
                    <td colspan="7">
                        Belum ada riwayat pengembalian buku.
                    </td>
                </tr>

            <?php } ?>

        </tbody>

    </table>

    <script>
        window.onload = function() {
            window.print();
        };

        window.addEventListener('afterprint', function() {
            window.close();
        });
    </script>

</body>
</html>
