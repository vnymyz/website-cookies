<!DOCTYPE html>
<html lang="en" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard · Cookies Shop 🍪</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>

<?php
// =============================================
// AUTH PROTECTION — must be first!
// =============================================
include '../../config/auth.php';   // Redirect if not logged in
include '../../config/database.php';

// Ambil data produk (prepared statement)
$stmt   = mysqli_prepare($conn, "SELECT * FROM product ORDER BY id DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Hitung total produk
$count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM product");
$count_row    = mysqli_fetch_assoc($count_result);
$total_products = $count_row['total'];

// Hitung total nilai produk (harga rata-rata)
$avg_result = mysqli_query($conn, "SELECT AVG(price) as avg_price FROM product");
$avg_row    = mysqli_fetch_assoc($avg_result);
$avg_price  = $avg_row['avg_price'] ?? 0;

// Flash message (dari form.php / delete.php)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<div class="page-bg flex min-h-screen">

  <!-- SIDEBAR -->
  <?php include '../../components/sidebar.php'; ?>

  <!-- MAIN CONTENT -->
  <main class="flex-1 p-8 overflow-y-auto">

    <!-- Top bar -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-2xl text-main">Dashboard 📊</h1>
        <p class="text-muted text-sm mt-1">
          Welcome back, <span class="text-purple-500 font-semibold"><?= htmlspecialchars($_SESSION['user_name']) ?></span>! 👋
        </p>
      </div>

      <!-- Dark mode toggle -->
      <button id="themeToggle" onclick="toggleTheme()"
        class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center text-lg hover:scale-110 transition-transform">
        🌙
      </button>
    </div>

    <!-- Flash message -->
    <?php if ($flash): ?>
    <div class="alert-anim mb-6 px-5 py-3 rounded-xl text-sm font-medium
      <?= $flash['type'] === 'success' ? 'bg-green-50 text-green-700 border border-green-200 dark:bg-green-900/20 dark:text-green-300 dark:border-green-700' : 'bg-red-50 text-red-600 border border-red-200' ?>">
      <?= $flash['type'] === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <!-- Stats cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">

      <div class="card-bg rounded-2xl p-6 shadow-sm border border-purple-100/50">
        <p class="text-muted text-xs font-semibold uppercase tracking-wide mb-2">Total Products</p>
        <p class="text-4xl font-bold text-purple-600"><?= $total_products ?></p>
        <p class="text-muted text-xs mt-1">cookies in store 🍪</p>
      </div>

      <div class="card-bg rounded-2xl p-6 shadow-sm border border-purple-100/50">
        <p class="text-muted text-xs font-semibold uppercase tracking-wide mb-2">Avg. Price</p>
        <p class="text-4xl font-bold text-pink-500">Rp <?= number_format($avg_price, 0, ',', '.') ?></p>
        <p class="text-muted text-xs mt-1">per item</p>
      </div>

      <div class="card-bg rounded-2xl p-6 shadow-sm border border-purple-100/50">
        <p class="text-muted text-xs font-semibold uppercase tracking-wide mb-2">Admin</p>
        <p class="text-2xl font-bold text-main"><?= htmlspecialchars($_SESSION['user_name']) ?></p>
        <p class="text-muted text-xs mt-1">logged in</p>
      </div>

    </div>

    <!-- Table section -->
    <div class="card-bg rounded-2xl shadow-sm border border-purple-100/50 overflow-hidden">

      <!-- Table header bar -->
      <div class="flex items-center justify-between px-6 py-5 border-b border-purple-100/30">
        <h2 class="text-lg text-main">Product List</h2>
        <a href="form.php"
           class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all hover:shadow-md hover:scale-[1.02]">
          + Add Product
        </a>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="table-header">
              <th class="text-left px-6 py-4 font-semibold">#</th>
              <th class="text-left px-6 py-4 font-semibold">Image</th>
              <th class="text-left px-6 py-4 font-semibold">Product Name</th>
              <th class="text-left px-6 py-4 font-semibold">Price</th>
              <th class="text-left px-6 py-4 font-semibold">Actions</th>
            </tr>
          </thead>
          <tbody>

          <?php if (mysqli_num_rows($result) === 0): ?>
            <!-- Empty state -->
            <tr>
              <td colspan="5" class="text-center py-16 text-muted">
                <div class="text-5xl mb-3">🍪</div>
                <p class="font-medium">No products yet!</p>
                <p class="text-xs mt-1">Add your first cookie product.</p>
                <a href="form.php" class="inline-block mt-4 text-purple-500 font-medium hover:underline text-sm">+ Add Product</a>
              </td>
            </tr>
          <?php endif; ?>

          <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr class="table-row border-b transition-colors">
              <td class="px-6 py-4 text-muted"><?= $no++ ?></td>
              <td class="px-6 py-4">
                <img src="<?= htmlspecialchars($row['image']) ?>"
                     alt="<?= htmlspecialchars($row['name']) ?>"
                     class="w-14 h-14 object-cover rounded-xl shadow-sm">
              </td>
              <td class="px-6 py-4 font-medium text-main"><?= htmlspecialchars($row['name']) ?></td>
              <td class="px-6 py-4">
                <span class="badge-price px-3 py-1 rounded-full text-xs font-semibold">
                  Rp <?= number_format($row['price'], 0, ',', '.') ?>
                </span>
              </td>
              <td class="px-6 py-4">
                <div class="flex gap-2">
                  <!-- Edit -->
                  <a href="form.php?id=<?= $row['id'] ?>"
                     class="px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-300 transition-colors">
                    ✏️ Edit
                  </a>
                  <!-- Delete -->
                  <a href="delete.php?id=<?= $row['id'] ?>"
                     onclick="return confirm('Delete <?= htmlspecialchars($row['name']) ?>? This cannot be undone!')"
                     class="px-3 py-1.5 rounded-lg text-xs font-medium bg-red-50 text-red-500 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 transition-colors">
                    🗑️ Delete
                  </a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>

          </tbody>
        </table>
      </div>

    </div>

  </main>
</div>

<script>
  const html = document.documentElement;
  const btn  = document.getElementById('themeToggle');

  const saved = localStorage.getItem('theme') || 'light';
  html.className = saved;
  btn.textContent = saved === 'dark' ? '☀️' : '🌙';

  function toggleTheme() {
    const isDark = html.className === 'dark';
    html.className = isDark ? 'light' : 'dark';
    localStorage.setItem('theme', html.className);
    btn.textContent = isDark ? '🌙' : '☀️';
  }
</script>
</body>
</html>