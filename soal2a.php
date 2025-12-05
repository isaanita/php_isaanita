<?php
// STEP 1: Jika belum ada input apa pun → tampilkan form NAMA
if (!isset($_POST['step'])) {
?>
    <form method="post">
        <label>Nama Anda:</label><br>
        <input type="text" name="nama" required><br><br>

        <input type="hidden" name="step" value="2">
        <input type="submit" value="SUBMIT">
    </form>

<?php
// STEP 2: Setelah input nama → tampilkan form UMUR
} elseif ($_POST['step'] == 2) {
    $nama = $_POST['nama'];
?>
    <form method="post">
        <label>Umur Anda:</label><br>
        <input type="number" name="umur" required><br><br>

        <input type="hidden" name="nama" value="<?= $nama ?>">
        <input type="hidden" name="step" value="3">
        <input type="submit" value="SUBMIT">
    </form>

<?php   
// STEP 3: Setelah input umur → tampilkan form HOBI
} elseif ($_POST['step'] == 3) {
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
?>
    <form method="post">
        <label>Hobi Anda:</label><br>
        <input type="text" name="hobi" required><br><br>

        <input type="hidden" name="nama" value="<?= $nama ?>">
        <input type="hidden" name="umur" value="<?= $umur ?>">
        <input type="hidden" name="step" value="4">
        <input type="submit" value="SUBMIT">
    </form>

<?php
// STEP 4: Tampilkan hasil akhir
} elseif ($_POST['step'] == 4) {
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $hobi = $_POST['hobi'];

    echo "<strong>Nama:</strong> $nama<br>";
    echo "<strong>Umur:</strong> $umur<br>";
    echo "<strong>Hobi:</strong> $hobi<br>";
}
?>
