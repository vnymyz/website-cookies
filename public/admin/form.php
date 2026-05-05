<!DOCTYPE html>
<html lang="en" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk · Cookies Shop 🍪</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/form.css">
</head>
<body>

<?php
// =============================================
// AUTH PROTECTION
// =============================================
include '../../config/auth.php';
include '../../config/database.php';

$id   = $_GET['id'] ?? null;
$data = null;
$errors = [];

// --- Ambil data untuk EDIT ---
if ($id) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM product WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$data) {
        header("Location: dashboard.php");
        exit();
    }
}

// --- Handle SUBMIT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $post_id = $_POST['id'] ?? null;
    $name    = trim($_POST['name']);
    $price   = $_POST['price'];
    $image   = trim($_POST['image']);

    // Validation
    if (empty($name))  $errors[] = "Product name is required.";
    if (empty($price) || !is_numeric($price)) $errors[] = "Valid price is required.";
    if (empty($image)) $errors[] = "Image URL is required.";

    if (empty($errors)) {
        if ($post_id) {
            // UPDATE (prepared statement)
            $stmt = mysqli_prepare($conn, "UPDATE product SET name=?, price=?, image=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sdsi", $name, $price, $image, $post_id);
        } else {
            // INSERT (prepared statement)
            $stmt = mysqli_prepare($conn, "INSERT INTO product (name, price, image) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sds", $name, $price, $image);
        }

        if (mysqli_stmt_execute($stmt)) {
            // Flash success message
            $_SESSION['flash'] = [
                'type' => 'success',
                'msg'  => $post_id ? "Product updated successfully!" : "Product added successfully! 🍪"
            ];
            header("Location: dashboard.php");
            exit();
        } else {
            $errors[] = "Database error. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="page-bg flex min-h-screen">

  <!-- SIDEBAR -->
  <?php include '../../components/sidebar.php'; ?>

  <!-- MAIN CONTENT -->
  <main class="flex-1 p-8">

    <!-- Top bar -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-2xl text-main">
          <?= $data ? '✏️ Edit Produk' : '➕ Tambah Produk' ?>
        </h1>
        <p class="text-muted text-sm mt-1">
          <?= $data ? 'Update product details below' : 'Fill in the details to add a new cookie' ?>
        </p>
      </div>

      <button id="themeToggle" onclick="toggleTheme()"
        class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center text-lg hover:scale-110 transition-transform">
        🌙
      </button>
    </div>

    <!-- Form card -->
    <div class="card-bg rounded-2xl shadow-sm border border-purple-100/50 p-8 max-w-xl">

      <!-- Errors -->
      <?php if (!empty($errors)): ?>
      <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6 text-sm dark:bg-red-900/20 dark:border-red-700 dark:text-red-300">
        <?php foreach ($errors as $e): ?>
          <p>⚠️ <?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- Preview gambar (kalau ada) -->
      <?php if ($data && $data['image']): ?>
      <div class="mb-6">
        <img id="imgPreview" src="<?= htmlspecialchars($data['image']) ?>"
             class="w-full h-48 object-cover rounded-xl shadow-sm">
      </div>
      <?php else: ?>
      <div id="imgPreviewWrapper" class="mb-6 hidden">
        <img id="imgPreview" src="" class="w-full h-48 object-cover rounded-xl shadow-sm">
      </div>
      <?php endif; ?>

      <form method="POST" class="space-y-5">

        <!-- Hidden ID -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'] ?? '') ?>">

        <!-- Name -->
        <div>
          <label class="label-style text-sm font-medium block mb-1">Product Name</label>
          <input type="text" name="name"
            value="<?= htmlspecialchars($data['name'] ?? $_POST['name'] ?? '') ?>"
            placeholder="e.g. Chocolate Chip Cookie"
            class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
        </div>

        <!-- Price -->
        <div>
          <label class="label-style text-sm font-medium block mb-1">Price (Rp)</label>
          <input type="number" name="price"
            value="<?= htmlspecialchars($data['price'] ?? $_POST['price'] ?? '') ?>"
            placeholder="e.g. 25000"
            class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
        </div>

        <!-- Image URL -->
        <div>
          <label class="label-style text-sm font-medium block mb-1">Image URL</label>
          <input type="text" name="image" id="imageInput"
            value="<?= htmlspecialchars($data['image'] ?? $_POST['image'] ?? '') ?>"
            placeholder="https://images.unsplash.com/..."
            oninput="previewImage(this.value)"
            class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
          <p class="text-muted text-xs mt-1">Paste an image URL to see preview</p>
        </div>

        <!-- Submit -->
        <div class="flex gap-3 pt-2">
          <button type="submit"
            class="flex-1 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-semibold py-3 rounded-xl transition-all hover:shadow-lg hover:scale-[1.02] active:scale-100">
            <?= $data ? '💾 Update Product' : '🍪 Save Product' ?>
          </button>
          <a href="dashboard.php"
             class="px-5 py-3 rounded-xl border-2 border-purple-200 dark:border-purple-700 text-muted hover:border-purple-400 transition-colors text-sm font-medium flex items-center">
            Cancel
          </a>
        </div>

      </form>
    </div>

  </main>
</div>

<script>
  // Image preview on URL input
  function previewImage(url) {
    const wrapper = document.getElementById('imgPreviewWrapper');
    const img = document.getElementById('imgPreview');
    if (url) {
      if (wrapper) wrapper.classList.remove('hidden');
      img.src = url;
      img.onerror = () => { if (wrapper) wrapper.classList.add('hidden'); };
    } else {
      if (wrapper) wrapper.classList.add('hidden');
    }
  }

  // Dark mode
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