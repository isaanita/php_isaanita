<?php
// KONEKSI DATABASE
$pdo = new PDO("mysql:host=localhost;dbname=testdb", "root", "");

// --- HANDLE SEARCH ---
$nama = isset($_POST['nama']) ? $_POST['nama'] : '';
$alamat = isset($_POST['alamat']) ? $_POST['alamat'] : '';
$hobi = isset($_POST['hobi']) ? $_POST['hobi'] : '';

// Query dasar
$sql = "
    SELECT p.id, p.nama, p.alamat, GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobi
    FROM person p
    LEFT JOIN hobi h ON p.id = h.person_id
    WHERE 1=1
";

// Tambahkan filter jika diisi
$params = [];

if ($nama != '') {
    $sql .= " AND p.nama LIKE :nama";
    $params[':nama'] = "%$nama%";
}
if ($alamat != '') {
    $sql .= " AND p.alamat LIKE :alamat";
    $params[':alamat'] = "%$alamat%";
}
if ($hobi != '') {
    // filter pada hobi
    $sql .= " AND h.hobi LIKE :hobi";
    $params[':hobi'] = "%$hobi%";
}

// Akhir query
$sql .= " GROUP BY p.id ORDER BY p.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- TABEL LISTING -->
<h2>List Data Person + Hobi</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Hobi</th>
    </tr>

    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td><?= $row['hobi'] ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<br><br>

<!-- FORM SEARCH -->
<h3>Search:</h3>
<form method="post">
    Nama: <input type="text" name="nama" value="<?= $nama ?>"><br><br>
    Alamat: <input type="text" name="alamat" value="<?= $alamat ?>"><br><br>
    Hobi: <input type="text" name="hobi" value="<?= $hobi ?>"><br><br>

    <button type="submit">SEARCH</button>
</form>
