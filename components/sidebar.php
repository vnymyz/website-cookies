<!-- =============================================
     SIDEBAR COMPONENT (Admin Panel)
     Includes: navigation, user info, logout
     ============================================= -->
<aside class="w-64 min-h-screen flex flex-col"
       style="background: linear-gradient(180deg, #1e0a3c 0%, #2d0a4e 100%);">

  <!-- Logo -->
  <div class="px-6 py-8 border-b border-white/10">
    <div class="flex items-center gap-3">
      <span class="text-3xl">🍪</span>
      <div>
        <h2 class="text-white font-bold text-lg leading-tight" style="font-family:'Playfair Display',serif;">Admin Panel</h2>
        <p class="text-purple-300 text-xs">Cookies Shop</p>
      </div>
    </div>
  </div>

  <!-- Logged-in user info -->
  <?php if (isset($_SESSION['user_name'])): ?>
  <div class="px-6 py-4 border-b border-white/10">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center text-white font-bold text-sm">
        <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
      </div>
      <div>
        <p class="text-white text-sm font-medium"><?= htmlspecialchars($_SESSION['user_name']) ?></p>
        <p class="text-purple-400 text-xs">Administrator</p>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Navigation -->
  <nav class="flex-1 px-4 py-6">
    <p class="text-purple-400 text-xs font-semibold uppercase tracking-widest mb-4 px-2">Menu</p>
    <ul class="space-y-1">

      <li>
        <a href="dashboard.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium">
          <span>📊</span> Dashboard
        </a>
      </li>

      <li>
        <a href="form.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium">
          <span>➕</span> Tambah Produk
        </a>
      </li>

      <li>
        <a href="../index.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium">
          <span>🏠</span> Back to Website
        </a>
      </li>

    </ul>
  </nav>

  <!-- Logout button (bottom) -->
  <div class="px-4 py-6 border-t border-white/10">
    <a href="logout.php"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-300 hover:bg-red-500/20 hover:text-red-200 transition-all text-sm font-medium w-full">
      <span>🚪</span> Logout
    </a>
  </div>

</aside>