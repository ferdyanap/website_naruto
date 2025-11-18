<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Website Naruto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">SI 3A</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="index.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">About</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-3">
        <h1>SELAMAT DATANG DI WEBSITE UNP 3A</h1>

        <?php
        $apiURL = "https://narutodb.xyz/api/character";

        $data = @file_get_contents($apiURL);

        if ($data === false) {
            $json = [];
        } else {
            $json = json_decode($data, true);

            // Jika JSON gagal decode → kosongkan
            if (!isset($json['characters']) || !is_array($json['characters'])) {
                $json['characters'] = [];
            }
        }
        ?>

        <div class="row mt-4">

        <?php if (empty($json['characters'])) : ?>

            <div class="col-12 text-center">
                <div class="alert alert-warning w-50 mx-auto">
                    ⚠️ Data tidak ditemukan atau API sedang offline.
                </div>
            </div>

        <?php else: ?>

            <?php foreach ($json['characters'] as $item): ?>

                <?php
                $nama   = $item['name'] ?? "Tanpa Nama";
                $gambar = $item['images'][0] 
                          ?? "https://via.placeholder.com/300x400?text=No+Image";
                ?>

                <div class='col-md-3 mb-4'>
                    <div class='card'>
                        <img src='<?= $gambar ?>' class='card-img-top' height='300'>
                        <div class='card-body text-center'>
                            <h6><?= $nama ?></h6>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
