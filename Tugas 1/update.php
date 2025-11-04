<?php

require_once(__DIR__ . "/koneksi.php");
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "SELECT * FROM mahasiswa WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        
        exit;
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["id"] ?? '';
    $nimbaru = $_POST["nim"] ?? '';
    $namabaru = $_POST["nama"] ?? '';
    $jenis_kelaminbaru = $_POST["gender"] ?? '';

    $sql = "UPDATE mahasiswa SET nama = ?, jenis_kelamin = ?, nim = ? WHERE id = ?";
    $stmt = $connection->prepare($sql); 
    $stmt->bind_param("sssi", $namabaru, $jenis_kelaminbaru, $nimbaru, $id);

    if($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal update";
    }

    $stmt->close();
    $connection->close();
}

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="style.css">
  </head>
<body>
 <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.html">Speda</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.html">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="tambah.html">Tambah Mahasiswa</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    Update Mahasiswa
  </div>

<form action="" method="POST">
      <input type="hidden" name="id" value="<?= $data['id'] ?? '' ?>">

      <div class="mb-3 col-4">
        <label for="nim" class="form-label">NIM</label>
        <input type="text" class="form-control" id="nim" name="nim" value="<?= $data['nim'] ?? '' ?>" required>
      </div>

      <div class="mb-3 col-4">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= $data['nama'] ?? '' ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" id="boy" value="Laki-laki"
          <?= (isset($data['jenis_kelamin']) && $data['jenis_kelamin'] === 'Laki-laki') ? 'checked' : '' ?>>
          <label class="form-check-label" for="boy">Laki-laki</label>
        </div>

        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" id="girl" value="Perempuan"
          <?= (isset($data['jenis_kelamin']) && $data['jenis_kelamin'] === 'Perempuan') ? 'checked' : '' ?>>
          <label class="form-check-label" for="girl">Perempuan</label>
        </div>
      </div>
<button type="submit" class="btn btn-primary">Submit</button>
</form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>