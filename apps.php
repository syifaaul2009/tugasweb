<?php 
include 'connection.php';
?>

<main>
  <section class="featured-section py-5" id="games">
    <div class="container">
      <h2 class="section-title mb-4">Featured Products</h2>

      <div class="row">

        <?php 
        $query = "SELECT * FROM tb_produk WHERE kategori='Produk' ORDER BY id DESC";
        $tampil = mysqli_query($conn, $query);

        while ($data = mysqli_fetch_array($tampil)) {
        ?>

        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow">
            <img src="img/<?= $data['poto']; ?>" class="card-img-top" alt="<?= $data['nama']; ?>" style="height: 200px; object-fit: cover;">


            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= $data['nama']; ?></h5>
              <p class="card-text text-muted">Paddy Dev Studio</p>
              <p class="card-text"><?= $data['deskripsi']; ?></p>
              <p class="card-text fw-bold">Rp: <?= number_format($data['harga'], 0, ',', '.'); ?></p>

              <div>
  <div class="btn-group">
    <a href="detail.php?id=<?= $data['id'] ?>" type="button" class="btn btn-sm btn-outline-secondary">Lihat Detail</a>
  </div>
</div>

            </div>
          </div>
        </div>

        <?php } ?>

      </div>
    </div>
  </section>
</main>

<script>
  function addToCart(name, price) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    const index = cart.findIndex(item => item.name === name);
    if (index !== -1) {
      cart[index].quantity += 1;
    } else {
      cart.push({ name, price, quantity: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    alert(name + " telah ditambahkan ke keranjang!");
  }
</script>

