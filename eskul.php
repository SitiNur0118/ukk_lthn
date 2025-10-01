<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bs/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>SMKN 4 TASIKMALAYA</title>
</head>
<body style="background-color: whitesmoke;">

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>
<!-- TUTUP NAVBAR -->

<!-- ESKUL -->
<section>
    <div class="container-fluid pt-5 mt-5">
         <div class="row">
            <div class="col-lg-12">
                 <div class="card border-0">
                      <h3 class="mb-0">Ekstrakulikuler</h3>
                      <h3 class="text-primary">Siswa</h3>
                       <div class="row">
                          <?php
                          $eskul =[
                            ["nama" => "PASKIBRA", "gambar" => "image/paskib.jpg"],
                            ["nama" => "PASKIBRA", "gambar" => "image/paskib.jpg"],
                            ["nama" => "PASKIBRA", "gambar" => "image/paskib.jpg"],
                            ["nama" => "PASKIBRA", "gambar" => "image/paskib.jpg"],
                          ];

                          foreach ($eskul as $item) { ?>
                                <div class="col-lg-3  ">
                                    <div class="card shadow rounded m-3 p-4 d-flex align-items-center">
                                        <img src="<?= $item['gambar']; ?>" alt="" width="150" height="150">
                                        <div class="card-body  border-0">
                                            <h4><?= $item['nama']; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                       </div>
                 </div>
            </div>
         </div>
    </div>
</section>
<!-- TUTUP ESKUL -->

</body>
</html>