<?php

session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Login Dulu!!');
            document.location.href='login.php';
        </script>";
    exit;
}

$title = 'Daftar Akun';

include 'layout/header.php';

// ambil data akun
$data_akun = select("SELECT * FROM akun");

$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");

// tambah akun
if (isset($_POST['tambah'])) {

    if (create_akun($_POST) > 0) {

        echo "<script>
                alert('Data Akun Berhasil Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";

    } else {

        echo "<script>
                alert('Data Akun Gagal Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}

// ubah akun
if (isset($_POST['ubah'])) {

    if (update_akun($_POST) > 0) {

        echo "<script>
                alert('Data Akun Berhasil Diubah');
                document.location.href = 'crud-modal.php';
              </script>";

    } else {

        echo "<script>
                alert('Data Akun Gagal Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}

?>

<style>
.modal {
    z-index: 9999;
}
</style>

<div class="content-wrapper mt-5">

    <div class="container-fluid">

        <h1>Data Akun</h1>
        <hr>

        <section class="content">

            <div class="row">

                <div class="col-12">

                    <div class="card shadow-sm rounded">

                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title">Tabel Data Akun</h3>
                        </div>

                        <div class="card-body">

                            <?php if ($_SESSION['level'] == 1) : ?>

                                <button type="button"
                                        class="btn btn-primary mb-3 rounded-pill"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalTambah">

                                    <i class="fa-solid fa-circle-plus"></i> Tambah

                                </button>

                            <?php endif; ?>

                            <div class="table-responsive">

                                <table class="table table-bordered table-striped" id="table">

                                    <thead class="table-light">

                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Aksi</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                    <?php $no = 1; ?>

                                    <?php if ($_SESSION['level'] == 1) : ?>

                                        <?php foreach ($data_akun as $akun) : ?>

                                            <tr>

                                                <td><?= $no++; ?></td>

                                                <td><?= htmlspecialchars($akun['nama']); ?></td>

                                                <td><?= htmlspecialchars($akun['username']); ?></td>

                                                <td><?= htmlspecialchars($akun['email']); ?></td>

                                                <td>Password Ter-enkripsi</td>

                                                <td class="text-center">

                                                    <button type="button"
                                                            class="btn btn-warning btn-sm rounded-pill mb-1"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">

                                                        <i class="fa-regular fa-pen-to-square"></i> Ubah

                                                    </button>

                                                    <button type="button"
                                                            class="btn btn-danger btn-sm rounded-pill mb-1"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalHapus<?= $akun['id_akun']; ?>">

                                                        <i class="fa-solid fa-trash-can"></i> Hapus

                                                    </button>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else : ?>

                                        <?php foreach ($data_bylogin as $akun) : ?>

                                            <tr>

                                                <td><?= $no++; ?></td>

                                                <td><?= htmlspecialchars($akun['nama']); ?></td>

                                                <td><?= htmlspecialchars($akun['username']); ?></td>

                                                <td><?= htmlspecialchars($akun['email']); ?></td>

                                                <td>Password Ter-enkripsi</td>

                                                <td class="text-center">

                                                    <button type="button"
                                                            class="btn btn-success btn-sm rounded-pill"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">

                                                        <i class="fa-regular fa-pen-to-square"></i> Ubah

                                                    </button>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">Tambah Akun</h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

            </div>

            <form action="" method="post">

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               minlength="6"
                               required>
                    </div>

                    <div class="mb-3">

                        <label>Level</label>

                        <select name="level" class="form-control" required>

                            <option value="">-- Pilih Level --</option>
                            <option value="1">Admin</option>
                            <option value="2">Operator Barang</option>
                            <option value="3">Operator Mahasiswa</option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary rounded-pill"
                            data-bs-dismiss="modal">

                        Kembali

                    </button>

                    <button type="submit"
                            name="tambah"
                            class="btn btn-primary rounded-pill">

                        Tambah

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- MODAL UBAH -->
<?php foreach ($data_akun as $akun) : ?>

<div class="modal fade"
     id="modalUbah<?= $akun['id_akun']; ?>"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header bg-success text-white">

                <h5 class="modal-title">Ubah Akun</h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

            </div>

            <form action="" method="post">

                <input type="hidden"
                       name="id_akun"
                       value="<?= $akun['id_akun']; ?>">

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?= htmlspecialchars($akun['nama']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               value="<?= htmlspecialchars($akun['username']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= htmlspecialchars($akun['email']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               minlength="6"
                               required>
                    </div>

                    <?php if ($_SESSION['level'] == 1) : ?>

                    <div class="mb-3">

                        <label>Level</label>

                        <?php $level = $akun['level']; ?>

                        <select name="level" class="form-control" required>

                            <option value="1" <?= $level == '1' ? 'selected' : ''; ?>>
                                Admin
                            </option>

                            <option value="2" <?= $level == '2' ? 'selected' : ''; ?>>
                                Operator Barang
                            </option>

                            <option value="3" <?= $level == '3' ? 'selected' : ''; ?>>
                                Operator Mahasiswa
                            </option>

                        </select>

                    </div>

                    <?php else : ?>

                        <input type="hidden"
                               name="level"
                               value="<?= $akun['level']; ?>">

                    <?php endif; ?>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary rounded-pill"
                            data-bs-dismiss="modal">

                        Kembali

                    </button>

                    <button type="submit"
                            name="ubah"
                            class="btn btn-success rounded-pill">

                        Ubah

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endforeach; ?>

<!-- MODAL HAPUS -->
<?php foreach ($data_akun as $akun) : ?>

<div class="modal fade"
     id="modalHapus<?= $akun['id_akun']; ?>"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">Hapus Akun</h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <p>
                    Yakin ingin menghapus akun :
                    <strong><?= htmlspecialchars($akun['nama']); ?></strong> ?
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary rounded-pill"
                        data-bs-dismiss="modal">

                    Batal

                </button>

                <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>"
                   class="btn btn-danger rounded-pill">

                    Hapus

                </a>

            </div>

        </div>

    </div>

</div>

<?php endforeach; ?>

<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#table').DataTable();
});
</script>

<?php include 'layout/footer.php'; ?>