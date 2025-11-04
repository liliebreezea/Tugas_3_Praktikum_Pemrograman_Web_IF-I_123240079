<?php

if(strtolower($_SERVER['REQUEST_METHOD']) == "post") {
    require(__DIR__ . "/koneksi.php");

$nim = $_POST["nim"] ?? '';
$nama = $_POST["nama"] ?? '';
$jenis_kelamin = $_POST["gender"] ?? '';
$sql = "INSERT INTO mahasiswa(nim, nama, jenis_kelamin) values(?, ?, ?)";

$stmt = $connection->prepare($sql);

$stmt->bind_param("sss", $nim, $nama, $jenis_kelamin);

if($stmt->execute()) {
    $id = $connection->insert_id;
    header("Location: index.php");
    exit;
} else {
    echo "Data gagal ditambah";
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
    Tambah Mahasiswa
  </div>

<form action="" method="POST" id ="tambah">
  <div class="col-3">
    <label for="nim" class="form-label">NIM</label>
    <input type="text" class="form-control" id="nim" name="nim">
  </div>
  <div class="col-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" class="form-control" id="nama" name ="nama">
  </div>
  <div class="container-fluid">
    Jenis kelamin:
  </div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="boy" value ="Laki-laki">
  <label class="form-check-label" for="boy">
    Laki laki
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="girl" value ="Perempuan" checked>
  <label class="form-check-label" for="girl">
    Perempuan
  </label>
</div>
<button type="submit" class="btn btn-primary">Submit</button>
</form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>