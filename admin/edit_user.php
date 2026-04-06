<?php
include 'koneksi.php';

$id = $_GET['id'];

// ambil data user
$user = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM users WHERE id='$id'
"));

// ambil departemen
$departemen = mysqli_query($conn, "SELECT * FROM departemen");

// ambil divisi berdasarkan departemen user
$divisi = mysqli_query($conn, "
    SELECT * FROM divisi WHERE departemen_id='$user[departemen_id]'
");
?>

<div class="container mt-4">

    <div class="card shadow-lg border-0">
        
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit User</h5>
        </div>

        <div class="card-body">

            <form method="POST" action="proses_user.php">

                <input type="hidden" name="id" value="<?= $user['id'] ?>">

                <div class="row">

                    <!-- NAMA -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control"
                               value="<?= $user['nama'] ?>" required>
                    </div>

                    <!-- EMAIL -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= $user['email'] ?>" required>
                    </div>

                    <!-- DEPARTEMEN -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Departemen</label>
                        <select name="departemen_id" id="departemen" class="form-select" required>
                            <?php while ($d = mysqli_fetch_assoc($departemen)) : ?>
                                <option value="<?= $d['id'] ?>"
                                    <?= ($d['id'] == $user['departemen_id']) ? 'selected' : '' ?>>
                                    <?= $d['nama_departemen'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- DIVISI -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Divisi</label>
                        <select name="divisi_id" id="divisi" class="form-select" required>
                            <?php while ($dv = mysqli_fetch_assoc($divisi)) : ?>
                                <option value="<?= $dv['id'] ?>"
                                    <?= ($dv['id'] == $user['divisi_id']) ? 'selected' : '' ?>>
                                    <?= $dv['nama_divisi'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between mt-3">
                    <a href="index.php?menu=user" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" name="update" class="btn btn-warning">
                        ✏️ Update User
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- 🔥 SCRIPT DINAMIS -->
<script>
document.getElementById("departemen").addEventListener("change", function() {
    var dep_id = this.value;

    fetch("get_divisi.php?departemen_id=" + dep_id)
    .then(response => response.text())
    .then(data => {
        document.getElementById("divisi").innerHTML = data;
    });
});
</script>