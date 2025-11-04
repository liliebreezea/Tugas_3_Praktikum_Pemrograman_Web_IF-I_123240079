<?php

require_once(__DIR__ . "/koneksi.php");

$sql = "SELECT id, nim, nama, jenis_kelamin FROM mahasiswa";
$result = $connection->query($sql);

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Speda</title>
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
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="tambah.php">Tambah Mahasiswa</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
   
  <div class="container-fluid">
    Daftar Mahasiswa
  </div>

  <div class="input-group">
    <div class="col-6">
    <input type="text" id="search" class="form-control" placeholder="Cari mahasiswa">
    </div>
    <button class="btn btn-outline-dark" type="button">Cari</button>
  </div>

 <table class="table table-dark table-striped">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">NIM</th>
      <th scope="col">Nama</th>
      <th scope="col">Jenis Kelamin</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody id="Tabel_mahasiswa">
    <?php if($result->num_rows > 0) : ?>
      <?php while($row = $result->fetch_assoc()) : ?>
        <tr>
          <td> <?=$row["id"] ?> </td>
          <td> <?=$row["nim"] ?> </td>
          <td> <?=$row["nama"] ?> </td>
          <td> <?=$row["jenis_kelamin"] ?> </td>
          <td><a href="update.php?id=<?= $row['id'] ?>" class="btn btn-primary">Update</a>
          <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?=$row['id']?>">Hapus</button></td>
        </tr>
      <?php endwhile; ?>
      <?php else : ?>
        <tr>
            <td colspan="5" style="text-align : center;">data kosong</td>
        </tr>
      <?php endif; ?>
  </tbody>
</table>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="delete.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Hapus Data</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="delete_id">
          Apakah anda yakin ingin menghapus data mahasiswa ini?
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
  const deleteButtons = document.querySelectorAll('.btn-danger[data-id]');
  const deleteIdInput = document.getElementById('delete_id');

  deleteButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      const id = this.getAttribute('data-id');
      deleteIdInput.value = id;
    });
  });

  const updateButtons = document.querySelectorAll('.btn-update');
  updateButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      document.getElementById('update_id').value = this.getAttribute('data-id');
      document.getElementById('update_nim').value = this.getAttribute('data-nim');
      document.getElementById('update_nama').value = this.getAttribute('data-nama');
      document.getElementById('update_gender').value = this.getAttribute('data-gender');
    });
  });
});
</script>
<script src = "search.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>