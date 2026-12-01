<?php
session_start();
include '../koneksi/koneksi.php';

$q_cpu = mysqli_query($koneksi, "SELECT * FROM cpu");
$q_ram = mysqli_query($koneksi, "SELECT * FROM ram");
$q_mobo = mysqli_query($koneksi, "SELECT * FROM motherboard");
$q_gpu = mysqli_query($koneksi, "SELECT * FROM gpu");
$q_psu = mysqli_query($koneksi, "SELECT * FROM psu");

$hasil = "";

if (isset($_POST['submit'])) {
    $cpu         = htmlspecialchars($_POST['cpu']);
    $ram         = htmlspecialchars($_POST['ram']);
    $motherboard = htmlspecialchars($_POST['motherboard']);
    $vga         = htmlspecialchars($_POST['vga']);
    $psu         = htmlspecialchars($_POST['psu']);

    $hasil = "
        <strong>CPU:</strong> $cpu <br>
        <strong>RAM:</strong> $ram <br>
        <strong>Motherboard:</strong> $motherboard <br>
        <strong>VGA:</strong> $vga <br>
        <strong>PSU:</strong> $psu
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Komponen PC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-white text-black">

<div class="container mt-5">
    <h1 class="mb-4">Cek Kompatibilitas Rakitan PC</h1>
    <div class="border rounded-4 p-4 shadow">
        <h3>Input Komponen PC</h3>
        <form method="POST" action="">

            <label class="form-label mt-3">CPU</label>
            <select name="cpu" class="form-select mb-3" required>
                <option value="">-- Pilih CPU --</option>
                <?php while ($row = mysqli_fetch_assoc($q_cpu)) { 

                    $nama_cpu = $row['name'] ?? $row['nama'] ?? reset($row);
                ?>
                    <option value="<?= htmlspecialchars($nama_cpu); ?>"><?= htmlspecialchars($nama_cpu); ?></option>
                <?php } ?>
            </select>

            <label class="form-label">RAM</label>
            <select name="ram" class="form-select mb-3" required>
                <option value="">-- Pilih RAM --</option>
                <?php while ($row = mysqli_fetch_assoc($q_ram)) { 
                    $nama_ram = $row['name'] ?? $row['nama'] ?? reset($row);
                ?>
                    <option value="<?= htmlspecialchars($nama_ram); ?>"><?= htmlspecialchars($nama_ram); ?></option>
                <?php } ?>
            </select>

            <label class="form-label">Motherboard</label>
            <select name="motherboard" class="form-select mb-3" required>
                <option value="">-- Pilih Motherboard --</option>
                <?php while ($row = mysqli_fetch_assoc($q_mobo)) { 
                    $nama_mobo = $row['name'] ?? $row['nama'] ?? reset($row);
                ?>
                    <option value="<?= htmlspecialchars($nama_mobo); ?>"><?= htmlspecialchars($nama_mobo); ?></option>
                <?php } ?>
            </select>

            <label class="form-label">VGA</label>
            <select name="vga" class="form-select mb-3" required>
                <option value="">-- Pilih VGA --</option>
                <?php while ($row = mysqli_fetch_assoc($q_gpu)) { 
                    $nama_gpu = $row['name'] ?? $row['nama'] ?? reset($row);
                ?>
                    <option value="<?= htmlspecialchars($nama_gpu); ?>"><?= htmlspecialchars($nama_gpu); ?></option>
                <?php } ?>
            </select>

            <label class="form-label">PSU</label>
            <select name="psu" class="form-select mb-3" required>
                <option value="">-- Pilih PSU --</option>
                <?php while ($row = mysqli_fetch_assoc($q_psu)) { 
                    $nama_psu = $row['name'] ?? $row['nama'] ?? reset($row);
                ?>
                    <option value="<?= htmlspecialchars($nama_psu); ?>"><?= htmlspecialchars($nama_psu); ?></option>
                <?php } ?>
            </select>

            <div class="d-grid d-md-block">
                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
            </div>  

        </form>

        <hr class="my-4">

        <h3>Hasil</h3>
        <div class="border rounded-3 p-3 mt-3">
            <?php if ($hasil != "") { ?>
                <?php echo $hasil; ?>
            <?php } else { ?>
                <p class="text-secondary mb-0">
                    Hasil akan ditampilkan di sini.
                </p>
            <?php } ?>
        </div>

    </div>

</div>
</body>
</html>