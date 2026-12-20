<?php
require_once('function.php');
include_once('templates/header.php');


// jika ada tombol simpan
if (isset($_POST['simpan'])) {
    if (tambah_user($_POST) > 0) {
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


// jika ada tombol ganti password
if (isset($_POST['ganti_password'])) {
    if (ganti_password($_POST) > 0) {
    ?>
        <div class="alert alert-success" role="alert">
            Password berhasil diubah!
        </div>
    <?php
    } else {
    ?>
        <div class="alert alert-danger" role="alert">
            Password gagal diubah!
        </div>
<?php
    }
}


// pengecekan user role bukan admin maka tidak boleh mengakses halaman
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'operator') {
    echo "<script>alert('anda tidak memiliki akses')</script>";
    echo "<script>window.location.href='index.php'</script>";
}

// mengambil data user dengan kode terbesar
$query = mysqli_query($koneksi, "SELECT max(id_user) as kodeTerbesar FROM users");
$data = mysqli_fetch_array($query);
$kodeuser = $data['kodeTerbesar'];

// mengambil angka dari kode user terbesar
$urutan = (int) substr($kodeuser, 3, 2);

// nomor ditambah 1
$urutan++;

// membuat kode user baru
$huruf = "usr";
$kodeuser = $huruf . sprintf("%02s", $urutan);
?>


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Data User</h1>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <button type="button"
                class="btn btn-primary"
                onclick="document.getElementById('tambahModal').style.display='block';">

                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>

                <span class="text">Data User</span>

            </button>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered"
                    id="dataTable"
                    width="100%"
                    cellspacing="0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        $users = query("SELECT * FROM users");

                        foreach ($users as $user) :
                        ?>

                            <tr>

                                <td><?= $no++; ?></td>

                                <td><?= $user['username']; ?></td>

                                <td><?= $user['password']; ?></td>

                                <td><?= $user['user_role']; ?></td>

                                <td>

                                    <!-- Tombol Ganti Password -->
                                    <button type="button"
                                        class="btn btn-warning"
                                        onclick="gantiPassword('<?= $user['id_user']; ?>')">

                                        Ganti Password

                                    </button>


                                    <!-- Tombol Ubah -->
                                    <a href="edit_user.php?id=<?= $user['id_user']; ?>"
                                        class="btn btn-success">

                                        Ubah

                                    </a>


                                    <!-- Tombol Hapus -->
                                    <a href="hapus_user.php?id=<?= $user['id_user']; ?>"
                                        class="btn btn-danger">

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


            <!-- Modal Tambah User -->
            <div class="modal"
                id="tambahModal"
                style="display:none;">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h5 class="modal-title">
                                Tambah Data User
                            </h5>

                            <button type="button"
                                class="close"
                                onclick="document.getElementById('tambahModal').style.display='none';">

                                <span>&times;</span>

                            </button>

                        </div>


                        <div class="modal-body">

                            <form method="post" action="">

                                <input type="hidden"
                                    name="id_user"
                                    id="id_user"
                                    value="<?= $kodeuser ?>">


                                <div class="form-group row">

                                    <label for="username"
                                        class="col-sm-3 col-form-label">

                                        Username

                                    </label>

                                    <div class="col-sm-8">

                                        <input type="text"
                                            class="form-control"
                                            id="username"
                                            name="username" required>

                                    </div>

                                </div>


                                <div class="form-group row">

                                    <label for="password"
                                        class="col-sm-3 col-form-label">

                                        Password

                                    </label>

                                    <div class="col-sm-8">

                                        <input type="password"
                                            class="form-control"
                                            id="password"
                                            name="password" required>

                                    </div>

                                </div>


                                <div class="form-group row">

                                    <label for="user_role"
                                        class="col-sm-3 col-form-label">

                                        User Role

                                    </label>

                                    <div class="col-sm-8">

                                        <select class="form-control"
                                            id="user_role"
                                            name="user_role">

                                            <option value="admin">
                                                Administrator
                                            </option>

                                            <option value="operator">
                                                Operator
                                            </option>

                                        </select>

                                    </div>

                                </div>


                                <div class="modal-footer">

                                    <button type="button"
                                        class="btn btn-secondary"
                                        onclick="document.getElementById('tambahModal').style.display='none';">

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
            <!-- End Modal Tambah User -->



            <!-- Modal Ganti Password -->
            <div class="modal"
                id="passwordModal"
                style="display:none;">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h5 class="modal-title">
                                Ganti Password
                            </h5>

                            <button type="button"
                                class="close"
                                onclick="document.getElementById('passwordModal').style.display='none';">

                                <span>&times;</span>

                            </button>

                        </div>


                        <div class="modal-body">

                            <form method="post" action="">

                                <input type="hidden"
                                    name="id_user"
                                    id="password_id_user">


                                <div class="form-group row">

                                    <label for="password_baru"
                                        class="col-sm-3 col-form-label">

                                        Password Baru

                                    </label>

                                    <div class="col-sm-8">

                                        <input type="password"
                                            class="form-control"
                                            id="password_baru"
                                            name="password"
                                            required>

                                    </div>

                                </div>


                                <div class="modal-footer">

                                    <button type="button"
                                        class="btn btn-secondary"
                                        onclick="document.getElementById('passwordModal').style.display='none';">

                                        Keluar

                                    </button>


                                    <button type="submit"
                                        name="ganti_password"
                                        class="btn btn-primary">

                                        Simpan

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>
            <!-- End Modal Ganti Password -->


        </div>

    </div>

</div>
<!-- /.container-fluid -->


<?php
include_once('templates/footer.php');
?>