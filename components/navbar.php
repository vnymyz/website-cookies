<!-- =============================================
     NAVBAR COMPONENT
     Modern design with dark mode support
     ============================================= -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/navbar.css">

<nav class="main-nav flex items-center justify-between px-10 py-4">

  <!-- Logo -->
  <a href="index.php" class="flex items-center gap-2 no-underline">
    <span class="text-2xl">🍪</span>
    <span class="serif text-xl font-bold nav-logo">Cookies Shop</span>
  </a>

  <!-- Links + Actions -->
  <div class="flex items-center gap-6">
    <a href="index.php"    class="nav-link">Home</a>
    <a href="product.php"  class="nav-link">Products</a>
    <a href="about.php"    class="nav-link">About</a>
    <a href="contact.php"  class="nav-link">Contact</a>

    <!-- Theme toggle -->
    <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()">🌙</button>

    <!-- Login / Admin -->
    <a href="admin/login.php" class="btn-login">Admin →</a>
  </div>

</nav>

<script>
  // =============================================
  // DARK MODE — shared across all pages
  // =============================================
  const _html = document.documentElement;
  const _btn  = document.getElementById('themeToggle');

  // Apply saved theme immediately to avoid flash
  const _saved = localStorage.getItem('theme') || 'light';
  _html.className = _saved;
  if (_btn) _btn.textContent = _saved === 'dark' ? '☀️' : '🌙';

  function toggleTheme() {
    const isDark = _html.className === 'dark';
    _html.className = isDark ? 'light' : 'dark';
    localStorage.setItem('theme', _html.className);
    if (_btn) _btn.textContent = isDark ? '🌙' : '☀️';
  }
</script>