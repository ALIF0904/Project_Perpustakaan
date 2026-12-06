<?php
include "inc/koneksi.php";
?>
<?php
error_reporting(0);
if (!empty($_GET['download'] == 'doc')) {
    header("Content-Type: application/vnd.ms-word");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("content-disposition: attachment;filename=" . date('d-m-Y') . "_laporan_E-Library_SMPN 3 Pekalongan.doc");
}
if (!empty($_GET['download'] == 'xls')) {
    header("Content-Type: application/force-download");
    header("Cache-Control: no-cache, must-revalidate");
    header("Expires: 0");
    header("content-disposition: attachment;filename=" . date('d-m-Y') . "_laporan_E-Library_SMPN 3 Pekalongan.xls");
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="assets_style/assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css">
    <title><?= $title_web; ?></title>
    <style>
        body {
            background: rgba(0, 0, 0, 0.2);
        }

        page[size="A4"] {
            background: white;
            width: 21cm;
            height: 29.7cm;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5pc;
            box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);
            padding-left: 2.54cm;
            padding-right: 2.54cm;
            padding-top: 1.54cm;
            padding-bottom: 1.54cm;
        }

        @media print {
            body,
            page[size="A4"] {
                margin: 0;
                box-shadow: 0;
            }

            /* Menyembunyikan tombol dan input file saat print */
            .hideOnPrint {
                display: none !important;
                visibility: hidden !important;
                position: absolute !important;
            }

            /* Pastikan tombol di luar area cetak */
            .button-container {
                display: none !important;
            }
        }

        /* Agar tombol berjejer dalam satu baris */
        .button-container {
            display: flex;
            justify-content: flex-start;
            gap: 10px; /* Memberikan jarak antar tombol */
        }
    </style>
</head>

<body>
    <div class="container">
        <br />
        <div class="center">
            Preview HTML to DOC [ size paper A4 ]
        </div>
        
        <!-- Tombol Print dan Ganti Foto disebelah -->
        <div class="button-container">
            <button type="button" class="btn btn-success btn-md hideOnPrint" onclick="printDiv('printableArea')">
                <i class="fa fa-print"> </i> Print File
            </button>
            <button class="btn btn-info btn-md hideOnPrint" onclick="document.getElementById('fileInput').click()">
                <i class="glyphicon glyphicon-picture"> </i> Ganti Foto</button>
        </div>
    </div>
    <br />
    <div id="printableArea">
        <page size="A4">
            <div class="panel panel-default">
                <div class="panel-body bg-primary">
                    <h4 class="text-center">KARTU ANGGOTA PERPUSTAKAAN</h4>
                    <br />
                    <div class="row">
                        <div class="col-sm-8">
                            <table class="table table-stripped">
                                <?php
                                $sql = $koneksi->query("SELECT * FROM tb_anggota WHERE id_anggota='" . $_GET['kode'] . "'");
                                while ($data = $sql->fetch_assoc()) {
                                ?>
                                    <tr>
                                        <td>ID Anggota</td>
                                        <td>:</td>
                                        <td>
                                            <?php echo $data['id_anggota']; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Nama</td>
                                        <td>:</td>
                                        <td>
                                            <?php echo $data['nama']; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin</td>
                                        <td>:</td>
                                        <td>
                                            <?php echo $data['jekel']; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Kelas</td>
                                        <td>:</td>
                                        <td>
                                            <?php echo $data['kelas']; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>No HP</td>
                                        <td>:</td>
                                        <td>
                                            <?php echo $data['no_hp']; ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </table>
                        </div>
                        <div class="col-sm-4 text-center">
                            <center>
                                <div style="border: 1px solid rgb(255, 255, 255); height: 4cm; width: 3cm; overflow: hidden; padding: 0; text-align: center;">
                                    <div style="width: 100%; height: 100%;">
                                        <!-- Foto Anggota -->
                                        <img id="profileImage" src="images/default.jpg<?php echo $data['Foto']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                </div>
                                <!-- Input file untuk ganti foto -->
                                <input type="file" class="hideOnPrint" id="fileInput" style="display: none;" onchange="changePhoto(event)">
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </page>
    </div>

    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }

        // Fungsi untuk mengganti foto anggota
        function changePhoto(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>

</html>
