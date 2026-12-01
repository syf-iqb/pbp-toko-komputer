<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Carousel Card</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-4">
  <h2 class="mb-3">Produk</h2>

  <div id="carouselProduk" class="carousel slide">
    <div class="carousel-inner">

        
      <div class="carousel-item active">
        <div class="row px-5">
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">vga</h5>
                <p class="card-text">Rp 65.000</p>
                <p class="card-text text-muted">Stock: 24</p>
                <a href="#" class="btn btn-primary">Beli</a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">ram</h5>
                <p class="card-text">Rp 45.000</p>
                <p class="card-text text-muted">Stock: 6</p>
                <a href="#" class="btn btn-primary">Beli</a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">psu</h5>
                <p class="card-text">Rp 180.000</p>
                <p class="card-text text-muted">Stock: 15</p>
                <a href="#" class="btn btn-primary">Beli</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      
      <div class="carousel-item">
        <div class="row px-5">
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">cpu</h5>
                <p class="card-text">Rp 35.000</p>
                <p class="card-text text-muted">Stock: 3</p>
                <a href="#" class="btn btn-primary">Beli</a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">ram</h5>
                <p class="card-text">Rp 45.000</p>
                <p class="card-text text-muted">Stock: 6</p>
                <a href="#" class="btn btn-primary">Beli</a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">mother board</h5>
                <p class="card-text">Rp 180.000</p>
                <p class="card-text text-muted">Stock: 15</p>
                <a href="#" class="btn btn-primary">Beli</a>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button"
            data-bs-target="#carouselProduk" data-bs-slide="prev">
      <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
    </button>
    <button class="carousel-control-next" type="button"
            data-bs-target="#carouselProduk" data-bs-slide="next">
      <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
    </button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>