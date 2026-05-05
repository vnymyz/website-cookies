<!DOCTYPE html>
<html lang="en" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login · Cookies Shop 🍪</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<?php
// =============================================
// LOGIN LOGIC
// =============================================
session_start();

// Kalau sudah login → langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include '../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Ambil user berdasarkan email (prepared statement)
    $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    // Verifikasi password
    if ($user && password_verify($password, $user['password'])) {
        // Simpan session
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // Redirect ke dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>

<div class="theme-bg min-h-screen flex items-center justify-center px-4 relative overflow-hidden">

  <!-- Floating decoration -->
  <span class="absolute top-20 left-20 text-5xl opacity-20 cookie-float">🍪</span>
  <span class="absolute top-40 right-20 text-3xl opacity-20 cookie-float-delay">✨</span>
  <span class="absolute bottom-20 left-40 text-4xl opacity-20 cookie-float-delay">🍪</span>
  <span class="absolute bottom-32 right-32 text-5xl opacity-20 cookie-float">🌸</span>

  <!-- Dark mode toggle -->
  <button id="themeToggle"
    onclick="toggleTheme()"
    class="fixed top-5 right-5 w-10 h-10 rounded-full bg-white/20 backdrop-blur border border-white/30 flex items-center justify-center text-lg hover:scale-110 transition-transform z-50">
    🌙
  </button>

  <!-- Card -->
  <div class="card-bg rounded-3xl shadow-2xl p-10 w-full max-w-md border border-purple-100/30">

    <!-- Logo -->
    <div class="text-center mb-8">
      <div class="text-5xl mb-3 cookie-float inline-block">🍪</div>
      <h1 class="text-3xl text-main">Welcome Back!</h1>
      <p class="text-sub mt-1 text-sm">Sign in to your admin panel</p>
    </div>

    <!-- Error alert -->
    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6 text-sm dark:bg-red-900/20 dark:border-red-700 dark:text-red-300">
      ⚠️ <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" class="space-y-5">

      <div>
        <label class="label-style text-sm font-medium block mb-1">Email</label>
        <input type="email" name="email"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          placeholder="you@email.com"
          required
          class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
      </div>

      <div>
        <label class="label-style text-sm font-medium block mb-1">Password</label>
        <input type="password" name="password"
          placeholder="Your password"
          required
          class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
      </div>

      <button type="submit"
        class="w-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-semibold py-3 rounded-xl transition-all hover:shadow-lg hover:scale-[1.02] active:scale-100">
        Sign In 🍪
      </button>

    </form>

    <!-- Register link -->
    <p class="text-center text-sub text-sm mt-6">
      Don't have an account?
      <a href="register.php" class="text-purple-500 font-semibold hover:text-pink-500 transition-colors">Register →</a>
    </p>

    <!-- Back to site -->
    <p class="text-center mt-3">
      <a href="../index.php" class="text-sub text-xs hover:text-purple-400 transition-colors">
        ← Back to website
      </a>
    </p>

  </div>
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