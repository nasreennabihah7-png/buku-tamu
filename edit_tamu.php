<?php
require_once('function.php');
include_once('templates/header.php');

// jika ada tombol simpan
if (isset($_POST['simpan'])) {
    if (ubah_tamu($_POST) > 0) {
?>
        <div class="alert alert-success" role="alert">
            Data berhasil diubah!
        </div>
    <?php
    } else {
    ?>
        <div class="alert alert-danger" role="alert">
            Data gagal diubah!
        </div>
<?php
    }
}

// mengambil id dari URL
$id = $_GET['id'];

// mengambil data berdasarkan id
$data = query("SELECT * FROM buku_tamu WHERE id_tamu = '$id'")[0];
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

    <!-- Konten Edit Data Tamu -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Tamu</h6>
        </div>

        <div class="card-body">

            <form method="post" action="" enctype="multipart/form-data">

                <input type="hidden"
                    name="id_tamu"
                    id="id_tamu"
                    value="<?= $data['id_tamu'] ?>">

                <input type="hidden" name="gambarLama" id="gambarLama" value="<?= $data['gambar']; ?>">

                <div class="form-group row">
                    <label for="nama_tamu"
                        class="col-sm-3 col-form-label">
                        Nama Tamu
                    </label>

                    <div class="col-sm-8">
                        <input type="text"
                            class="form-control"
                            id="nama_tamu"
                            name="nama_tamu"
                            value="<?= $data['nama_tamu'] ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="alamat"
                        class="col-sm-3 col-form-label">
                        Alamat
                    </label>

                    <div class="col-sm-8">
                        <textarea
                            class="form-control"
                            id="alamat"
                            name="alamat" required><?= $data['alamat'] ?></textarea>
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
                            name="no_hp"
                            value="<?= $data['no_hp'] ?>" required>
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
                            name="bertemu"
                            value="<?= $data['bertemu'] ?>" required>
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
                            name="kepentingan"
                            value="<?= $data['kepentingan'] ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Gambar</label>
                    <div class="col-sm-8">

                        <?php if (!empty($data['gambar'])) : ?>
                            <img src="assets/upload_g/<?= $data['gambar']; ?>" width="150" height="150" style="object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                        <?php endif; ?>

                        <input type="hidden" name="gambarLama" value="<?= $data['gambar']; ?>">
                        <input type="file" class="form-control" name="gambar" accept="image/*">

                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"></label>

                    <div class="col-sm-8 d-flex justify-content-end">

                        <a type="button"
                            class="btn btn-danger btn-icon-split"
                            href="buku-tamu.php">

                            <span class="icon text-white-50">
                                <i class="fas fa-chevron-left"></i>
                            </span>

                            <span class="text">Kembali</span>

                        </a>

                        <button type="submit"
                            name="simpan"
                            class="btn btn-primary ml-2">
                            Simpan
                        </button>

                    </div>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewGambar');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });
</script>

<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>