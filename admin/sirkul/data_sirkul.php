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
<!-- Main content -->
<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="?page=add_sirkul" title="Tambah Data" class="btn btn-primary">
                <i class="glyphicon glyphicon-plus"></i> Tambah Data</a>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="text-align: center;">No</th>
                            <th style="text-align: center;">ID SKL</th>
                            <th style="text-align: center;">Buku</th>
                            <th style="text-align: center;">Peminjam</th>
                            <th style="text-align: center;">Tgl Pinjam</th>
                            <th style="text-align: center;">Jatuh Tempo</th>
                            <th style="text-align: center;">Kelola</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $no = 1;
                        $sql = $koneksi->query("SELECT s.id_sk, b.judul_buku,
				  a.id_anggota,
				  a.nama,
				  s.tgl_pinjam, 
				  s.tgl_kembali
                  from tb_sirkulasi s inner join tb_buku b on s.id_buku=b.id_buku
				  inner join tb_anggota a on s.id_anggota=a.id_anggota where status='PIN' order by tgl_pinjam asc");
                        while ($data = $sql->fetch_assoc()) {
                        ?>

                            <tr>
                                <td style="text-align: center; vertical-align: middle;">
                                    <?php echo $no++; ?>
                                </td>

                                <td style="text-align: center; vertical-align: middle;">
                                    <?php echo htmlspecialchars($data['id_sk']); ?>
                                </td>

                                <td style="text-align: center; vertical-align: middle;">
                                    <?php echo htmlspecialchars($data['judul_buku']); ?>
                                </td>

                                <td style="text-align: center; vertical-align: middle;">
                                    <?php echo htmlspecialchars($data['id_anggota']); ?>
                                    -
                                    <?php echo htmlspecialchars($data['nama']); ?>
                                </td>

                                <td style="text-align: center; vertical-align: middle;">
                                    <?php
                                    $tgl = $data['tgl_pinjam'];
                                    echo date("d/M/Y", strtotime($tgl));
                                    ?>
                                </td>

                                <td style="text-align: center; vertical-align: middle;">
                                    <?php
                                    $tgl = $data['tgl_kembali'];
                                    echo date("d/M/Y", strtotime($tgl));
                                    ?>
                                </td>

                                <!-- Kolom Kelola -->
                                <td style="text-align: center; vertical-align: middle;">

                                    <a href="?page=panjang&kode=<?php echo urlencode($data['id_sk']); ?>"
                                        onclick="return konfirmasiPerpanjang(event, this.href)"
                                        title="Perpanjang"
                                        class="btn btn-success">
                                        <i class="glyphicon glyphicon-upload"></i>
                                    </a>

                                    <a href="?page=kembali&kode=<?php echo urlencode($data['id_sk']); ?>"
                                        onclick="return konfirmasiKembali(event, this.href)"
                                        title="Kembalikan"
                                        class="btn btn-danger">
                                        <i class="glyphicon glyphicon-download"></i>
                                    </a>

                                </td>
                            </tr>

                            <script>
                                function konfirmasiPerpanjang(event, url) {
                                    event.preventDefault();

                                    Swal.fire({
                                        title: 'Perpanjang Peminjaman?',
                                        text: 'Apakah Anda yakin ingin memperpanjang masa peminjaman buku ini?',
                                        icon: 'question',
                                        showCancelButton: true,
                                        confirmButtonColor: '#28a745',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Ya, Perpanjang',
                                        cancelButtonText: 'Batal'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = url;
                                        }
                                    });

                                    return false;
                                }

                                function konfirmasiKembali(event, url) {
                                    event.preventDefault();

                                    Swal.fire({
                                        title: 'Kembalikan Buku?',
                                        text: 'Pastikan buku sudah diterima dari peminjam. Stok buku akan bertambah setelah pengembalian berhasil.',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#d33',
                                        cancelButtonColor: '#6c757d',
                                        confirmButtonText: 'Ya, Kembalikan',
                                        cancelButtonText: 'Batal'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = url;
                                        }
                                    });

                                    return false;
                                }
                            </script>

                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <h4> *Note
        <br> Masa peminjaman buku adalah <span style="color:red; font-weight:bold;">7 hari</span> dari tanggal
        peminjaman.
    </h4>
</section>