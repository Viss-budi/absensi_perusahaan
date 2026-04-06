<?php include 'koneksi.php'; ?>

<div class="container mt-4">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah User</h5>
        </div>

        <div class="card-body">

            <form method="POST" action="proses_user.php">

                <div class="row">

                    <!-- NAMA -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                    </div>

                    <!-- EMAIL -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                    </div>

                    <!-- PASSWORD -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <!-- ROLE -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="karyawan">Karyawan</option>
                        </select>
                    </div>

                    <!-- DEPARTEMEN -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Departemen</label>
                        <select name="departemen_id" id="departemen" class="form-select" required>
                            <option value="">-- Pilih Departemen --</option>
                            <?php
                            $dep = mysqli_query($conn, "SELECT * FROM departemen");
                            while ($d = mysqli_fetch_assoc($dep)) {
                                echo "<option value='$d[id]'>$d[nama_departemen]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- DIVISI -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Divisi</label>
                        <select name="divisi_id" id="divisi" class="form-select" required>
                            <option value="">-- Pilih Divisi --</option>
                        </select>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between mt-3">
                    <a href="index.php?menu=user" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" name="tambah" class="btn btn-primary">
                        💾 Simpan User
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- SCRIPT DROPDOWN -->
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