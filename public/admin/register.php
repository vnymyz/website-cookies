<!DOCTYPE html>
<html lang="en" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register · Cookies Shop 🍪</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>

<?php
// =============================================
// REGISTER LOGIC
// =============================================
session_start();
include '../../config/database.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // --- VALIDATION ---
    if (empty($name))     $errors[] = "Name is required.";
    if (empty($email))    $errors[] = "Email is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm)  $errors[] = "Passwords do not match.";

    // --- CHECK EMAIL UNIQUE ---
    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Email already registered. Please login.";
        }
        mysqli_stmt_close($stmt);
    }

    // --- INSERT USER ---
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Account created! You can now login.";
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="theme-bg min-h-screen flex items-center justify-center px-4 relative overflow-hidden">

  <!-- Floating cookies decoration -->
  <span class="absolute top-16 left-16 text-5xl opacity-20 cookie-float">🍪</span>
  <span class="absolute top-32 right-24 text-4xl opacity-20 cookie-float-delay">🍪</span>
  <span class="absolute bottom-24 left-32 text-3xl opacity-20 cookie-float-delay">🍪</span>
  <span class="absolute bottom-16 right-16 text-5xl opacity-20 cookie-float">🍪</span>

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
      <div class="text-5xl mb-3">🍪</div>
      <h1 class="text-3xl text-main">Create Account</h1>
      <p class="text-sub mt-1 text-sm">Join the cookie family!</p>
    </div>

    <!-- Errors -->
    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6 text-sm dark:bg-red-900/20 dark:border-red-700 dark:text-red-300">
      <?php foreach ($errors as $e): ?>
        <p>⚠️ <?= htmlspecialchars($e) ?></p>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Success -->
    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6 text-sm dark:bg-green-900/20 dark:border-green-700 dark:text-green-300">
      ✅ <?= htmlspecialchars($success) ?>
      <a href="login.php" class="font-semibold underline ml-1">Login here →</a>
    </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" class="space-y-4">

      <div>
        <label class="label-style text-sm font-medium block mb-1">Full Name</label>
        <input type="text" name="name"
          value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
          placeholder="Your name"
          class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
      </div>

      <div>
        <label class="label-style text-sm font-medium block mb-1">Email</label>
        <input type="email" name="email"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          placeholder="you@email.com"
          class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
      </div>

      <div>
        <label class="label-style text-sm font-medium block mb-1">Password</label>
        <input type="password" name="password"
          placeholder="Min. 6 characters"
          class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
      </div>

      <div>
        <label class="label-style text-sm font-medium block mb-1">Confirm Password</label>
        <input type="password" name="confirm_password"
          placeholder="Repeat password"
          class="input-style w-full px-4 py-3 rounded-xl text-sm transition-all">
      </div>

      <button type="submit"
        class="w-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-semibold py-3 rounded-xl mt-2 transition-all hover:shadow-lg hover:scale-[1.02] active:scale-100">
        Create Account 🍪
      </button>

    </form>

    <!-- Login link -->
    <p class="text-center text-sub text-sm mt-6">
      Already have an account?
      <a href="login.php" class="text-purple-500 font-semibold hover:text-pink-500 transition-colors">Sign in →</a>
    </p>

  </div>
</div>

<script>
  // =============================================
  // DARK MODE TOGGLE
  // =============================================
  const html = document.documentElement;
  const btn  = document.getElementById('themeToggle');

  // Load saved preference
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