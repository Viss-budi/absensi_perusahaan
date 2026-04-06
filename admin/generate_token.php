<?php
include 'koneksi.php';

// proses generate
if (isset($_POST['generate'])) {

    $kode = rand(100000, 999999);
    date_default_timezone_set('Asia/Jakarta');
    $tanggal = date('Y-m-d');
    $expired = $_POST['expired'];

    // hapus token hari ini
    mysqli_query($conn, "DELETE FROM token WHERE tanggal='$tanggal'");

    // insert token baru
    mysqli_query($conn, "
        INSERT INTO token (kode, tanggal, expired)
        VALUES ('$kode', '$tanggal', '$expired')
    ");

    $success = "Token berhasil dibuat!";
}

// ambil token hari ini
$today = date('Y-m-d');
$data = mysqli_query($conn, "SELECT * FROM token WHERE tanggal='$today'");
$token_data = mysqli_fetch_assoc($data);
?>

<div class="card p-4">

    <h4 class="mb-3">Generate Token</h4>

    <?php if(isset($success)) : ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Expired (Jam Berakhir)</label>
            <input type="time" name="expired" class="form-control" required>
        </div>

        <button type="submit" name="generate" class="btn btn-primary w-100">
            Generate Token
        </button>

    </form>

    <?php if($token_data) : ?>
        <hr>

        <div class="text-center">
            <h5>Token Hari Ini</h5>

            <div style="font-size:40px; font-weight:bold;">
                <?= $token_data['kode'] ?>
            </div>

            <p>Expired: <?= $token_data['expired'] ?></p>

            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= $token_data['kode'] ?>">
        </div>

    <?php endif; ?>

</div>