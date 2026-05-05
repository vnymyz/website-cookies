<!DOCTYPE html>
<html lang="en" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products · Cookies Shop 🍪</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    const t = localStorage.getItem('theme') || 'light';
    document.documentElement.className = t;
  </script>
  <link rel="stylesheet" href="assets/css/navbar.css">
  <link rel="stylesheet" href="assets/css/product.css">
</head>
<body>

<?php include '../components/navbar.php'; ?>
<?php include '../config/database.php'; ?>

<?php
// Ambil semua produk (prepared statement)
$stmt   = mysqli_prepare($conn, "SELECT * FROM product ORDER BY id DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!-- Page header -->
<section class="text-center pt-20 pb-10 px-10" style="background: linear-gradient(135deg, #fdf6ff, #fff1f8); transition: background 0.3s;">
  <div class="dark:hidden"></div>
  <h1 class="text-5xl serif section-title" style="color: var(--text);">Our Cookies 🍪</h1>
  <p class="mt-3 text-base" style="color: var(--muted);">
    <?= count($products) ?> delicious cookies waiting for you
  </p>
</section>

<section class="px-10 py-16 max-w-7xl mx-auto">

  <!-- Empty state -->
  <?php if (empty($products)): ?>
  <div class="text-center py-24">
    <div class="text-7xl mb-6">🍪</div>
    <h2 class="text-2xl font-bold serif" style="color: var(--text);">No cookies yet!</h2>
    <p class="mt-3 text-base" style="color: var(--muted);">Our bakers are working on it. Check back soon!</p>
  </div>

  <?php else: ?>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php foreach ($products as $i => $row): ?>
    <div class="product-card" style="animation-delay: <?= $i * 0.08 ?>s">

      <img src="<?= htmlspecialchars($row['image']) ?>"
           alt="<?= htmlspecialchars($row['name']) ?>"
           class="w-full h-52 object-cover">

      <div class="p-5">
        <h3 class="font-bold text-base serif" style="color: var(--text);">
          <?= htmlspecialchars($row['name']) ?>
        </h3>
        <p class="text-lg font-bold mt-1" style="color: var(--accent);">
          Rp <?= number_format($row['price'], 0, ',', '.') ?>
        </p>
        <button class="btn-buy mt-3">Buy Now 🛒</button>
      </div>

    </div>
    <?php endforeach; ?>
  </div>

  <?php endif; ?>

</section>

<!-- Dark mode override for hero gradient -->


<?php include '../components/footer.php'; ?>
</body>
</html>