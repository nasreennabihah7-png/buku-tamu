<?php
require_once('function.php');
include_once('templates/header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Buku Tamu</h1>

    <?php
    // jika ada tombol simpan
    if (isset($_POST['simpan'])) {
        if (tambah_tamu($_POST) > 0) {
    ?>
            <div class="alert alert-success" role="alert">
                Data berhasil disimpan!
            </div>
        <?php
        } else {
        ?>
            <div class="alert alert-danger" role="alert">
                Data gagal disimpan!
            </div>
    <?php
        }
    }
    ?>

    <?php
    include_once('templates/header.php');

    // pengecekan user role bukan admin maka tidak boleh mengakses halaman
    if ($_SESSION['role'] != 'admin') {
        echo "<script>alert('anda tidak memiliki akses')</script>";
        echo "<script>window.location.href='index.php'</script>";
    }
    ?>


    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">

            <button type="button" class="btn btn-primary"
                onclick="document.getElementById('tambahModal').style.display='block';">
                <span class="text">Data Tamu</span>
            </button>

        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Tamu</th>
                            <th>Alamat</th>
                            <th>No. telp/HP</th>
                            <th>Bertemu dengan</th>
                            <th>Kepentingan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        // penomoran auto-increment
                        $no = 1;

                        // query untuk memanggil semua data dari table buku_tamu
                        $buku_tamu = query("SELECT * FROM buku_tamu");

                        foreach ($buku_tamu as $tamu) :
                        ?>

                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $tamu['tanggal'] ?></td>
                                <td><?= $tamu['nama_tamu'] ?></td>
                                <td><?= $tamu['alamat'] ?></td>
                                <td><?= $tamu['no_hp'] ?></td>
                                <td><?= $tamu['bertemu'] ?></td>
                                <td><?= $tamu['kepentingan'] ?></td>
                                <td>
                                    <a class="btn btn-success" href="edit_tamu.php?id=<?= $tamu['id_tamu'] ?>">Ubah</a>
                                    <a onclick="confirm('Apakah yakin ingin menghapus data ini?')" class="btn btn-danger"
                                        href="hapus_tamu.php?id=<?= $tamu['id_tamu'] ?>">Hapus</a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- Modal -->

            <?php
            // mengambil data dengan kode terbesar
            $query = mysqli_query($koneksi, "SELECT max(id_tamu) as kodeTerbesar FROM buku_tamu");
            $data = mysqli_fetch_array($query);
            $kodeTamu = $data['kodeTerbesar'];

            // mengambil angka dari kode terbesar
            $urutan = (int) substr($kodeTamu, 2, 3);

            // nomor ditambah 1
            $urutan++;

            // membuat kode tamu baru
            $huruf = "zt";
            $kodeTamu = $huruf . sprintf("%03s", $urutan);
            ?>

            <!-- Modal Tambah Data -->
            <div class="modal" id="tambahModal"
                style="display:none;">

                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">
                                Tambah Data Tamu
                            </h5>

                            <button type="button" class="close"
                                data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">

                            <form method="post" action="" enctype="multipart/form-data">

                                <input type="hidden"
                                    name="id_tamu"
                                    id="id_tamu"
                                    value="<?= $kodeTamu ?>">

                                <div class="form-group row">
                                    <label for="nama_tamu"
                                        class="col-sm-3 col-form-label">
                                        Nama Tamu
                                    </label>

                                    <div class="col-sm-8">
                                        <input type="text"
                                            class="form-control"
                                            id="nama_tamu"
                                            name="nama_tamu" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="alamat"
                                        class="col-sm-3 col-form-label">
                                        Alamat
                                    </label>

                                    <div class="col-sm-8">
                                        <textarea class="form-control"
                                            id="alamat"
                                            name="alamat" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="no_hp"
                                        class="col-sm-3 col-form-label">
                                        No. Telepon
                                    </label>

                                    <div class="col-sm-8">
                                        <input type="text"
                                            class="form-control"
                                            id="no_hp"
                                            name="no_hp" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="bertemu"
                                        class="col-sm-3 col-form-label">
                                        Bertemu dg.
                                    </label>

                                    <div class="col-sm-8">
                                        <input type="text"
                                            class="form-control"
                                            id="bertemu"
                                            name="bertemu" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="kepentingan"
                                        class="col-sm-3 col-form-label">
                                        Kepentingan
                                    </label>

                                    <div class="col-sm-8">
                                        <input type="text"
                                            class="form-control"
                                            id="kepentingan"
                                            name="kepentingan" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Gambar</label>
                                    <div class="col-sm-8">
                                        <input type="file" class="form-control" name="gambar" id="gambar" accept="image/*" onchange="tampilkanGambar(this)">
                                        <br>
                                        <img id="preview" src="" width="150" height="150" style="display:none; object-fit:cover; border-radius:8px;">
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button"
                                        class="btn btn-secondary"
                                        data-dismiss="modal">
                                        Keluar
                                    </button>

                                    <button type="submit"
                                        name="simpan"
                                        class="btn btn-primary">
                                        Simpan
                                    </button>
                                </div>

                            </form>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
<!-- /.container-fluid -->

<script>
    function tampilkanGambar(input) {
        const gambar = document.getElementById('preview');

        if (input.files && input.files[0]) {
            gambar.src = URL.createObjectURL(input.files[0]);
            gambar.style.display = 'block';
        }
    }
</script>