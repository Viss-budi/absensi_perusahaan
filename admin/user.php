<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM users WHERE role='karyawan'");
?>

<div class="card p-4">

    <h4>Data Karyawan</h4>

    <a href="index.php?menu=tambah_user" class="btn btn-primary mb-3">
        + Tambah Karyawan
    </a>

    <table class="table table-bordered" id="tabelUser">

    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php $no=1; while($d = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['email'] ?></td>
            <td>
                <span class="badge bg-<?= $d['status']=='aktif' ? 'success' : 'danger' ?>">
                    <?= $d['status'] ?>
                </span>
            </td>
            <td>
                <a href="index.php?menu=edit_user&id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>

                <?php if($d['status']=='aktif'): ?>
                    <a href="proses_user.php?nonaktif=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Nonaktif</a>
                <?php else: ?>
                    <a href="proses_user.php?aktif=<?= $d['id'] ?>" class="btn btn-success btn-sm">Aktifkan</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>

</table>

        <?php $no=1; while($d = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['email'] ?></td>
            <td>
                <span class="badge bg-<?= $d['status']=='aktif' ? 'success' : 'danger' ?>">
                    <?= $d['status'] ?>
                </span>
            </td>
            <td>
                <a href="index.php?menu=edit_user&id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>

                <?php if($d['status']=='aktif'): ?>
                    <a href="proses_user.php?nonaktif=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Nonaktif</a>
                <?php else: ?>
                    <a href="proses_user.php?aktif=<?= $d['id'] ?>" class="btn btn-success btn-sm">Aktifkan</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>