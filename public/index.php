<!DOCTYPE html>
<html lang="en" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cookies Shop 🍪 · Fresh & Delicious</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Apply theme before render to avoid flash -->
  <script>
    const t = localStorage.getItem('theme') || 'light';
    document.documentElement.className = t;
  </script>
  <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>

<!-- NAVBAR -->
<?php include '../components/navbar.php'; ?>

<!-- ==================== HERO ==================== -->
<section class="hero-section px-10 py-24 flex flex-col md:flex-row items-center justify-between gap-12 max-w-7xl mx-auto">

  <!-- Text -->
  <div class="max-w-xl fade-up">
    <span class="badge mb-4">🍪 Homemade · Premium</span>
    <h1 class="text-5xl md:text-6xl font-bold leading-tight mt-4 serif section-title">
      Fresh & Delicious<br>
      <span style="background: linear-gradient(135deg, var(--accent), var(--accent2)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        Cookies Daily
      </span>
    </h1>
    <p class="mt-6 section-sub text-lg leading-relaxed">
      Nikmati cookies homemade dengan rasa premium, dibuat dari bahan terbaik dan selalu fresh setiap hari. 🧡
    </p>
    <div class="flex gap-4 mt-8 flex-wrap fade-up-delay">
      <a href="product.php"
         style="background: linear-gradient(135deg, var(--accent), var(--accent2));"
         class="text-white font-semibold px-8 py-3.5 rounded-xl hover:opacity-90 hover:scale-[1.03] transition-all inline-block">
        Shop Now →
      </a>
      <a href="about.php"
         style="border: 2px solid var(--border); color: var(--muted);"
         class="font-medium px-8 py-3.5 rounded-xl hover:border-purple-400 hover:opacity-80 transition-all inline-block">
        Learn More
      </a>
    </div>
  </div>

  <!-- Image -->
  <div class="fade-up-delay2 cookie-bob">
    <img src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=600"
         class="w-80 md:w-[460px] rounded-3xl shadow-2xl object-cover"
         style="box-shadow: 0 30px 80px rgba(168,85,247,0.25);">
  </div>

</section>

<!-- ==================== BEST SELLERS ==================== -->
<section class="px-10 py-20 max-w-7xl mx-auto">

  <div class="text-center mb-14">
    <h2 class="text-4xl serif section-title">Our Best Cookies 🍪</h2>
    <p class="section-sub mt-3 text-base">Customer favorites, baked with love</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

    <!-- Card 1 -->
    <div class="product-card p-5">
      <img src="https://images.unsplash.com/photo-1583743089695-4b816a340f82?w=600"
           class="rounded-xl mb-5 w-full h-52 object-cover">
      <span class="badge text-xs">Best Seller</span>
      <h3 class="text-lg font-bold mt-3 section-title serif">Chocolate Chip</h3>
      <p class="section-sub text-sm mt-1 mb-3">Classic & timeless, always crispy outside soft inside.</p>
      <div class="flex items-center justify-between mt-2">
        <span class="font-bold text-xl" style="color: var(--accent);">Rp 25.000</span>
      </div>
      <button class="btn-buy">Buy Now 🛒</button>
    </div>

    <!-- Card 2 -->
    <div class="product-card p-5">
      <img src="https://images.unsplash.com/photo-1567945520067-d37a381fd5e5?w=600"
           class="rounded-xl mb-5 w-full h-52 object-cover">
      <span class="badge text-xs">Premium</span>
      <h3 class="text-lg font-bold mt-3 section-title serif">Matcha Cookie</h3>
      <p class="section-sub text-sm mt-1 mb-3">Japanese matcha infused with white chocolate chips.</p>
      <div class="flex items-center justify-between mt-2">
        <span class="font-bold text-xl" style="color: var(--accent);">Rp 30.000</span>
      </div>
      <button class="btn-buy">Buy Now 🛒</button>
    </div>

    <!-- Card 3 -->
    <div class="product-card p-5">
      <img src="https://images.unsplash.com/photo-1586788680434-30d324b2d46f?w=600"
           class="rounded-xl mb-5 w-full h-52 object-cover">
      <span class="badge text-xs">Limited</span>
      <h3 class="text-lg font-bold mt-3 section-title serif">Red Velvet</h3>
      <p class="section-sub text-sm mt-1 mb-3">Velvet soft crumb with cream cheese frosting drizzle.</p>
      <div class="flex items-center justify-between mt-2">
        <span class="font-bold text-xl" style="color: var(--accent);">Rp 28.000</span>
      </div>
      <button class="btn-buy">Buy Now 🛒</button>
    </div>

  </div>

  <!-- See all products -->
  <div class="text-center mt-12">
    <a href="product.php"
       style="border: 2px solid var(--border); color: var(--accent);"
       class="font-semibold px-8 py-3 rounded-xl hover:border-purple-400 hover:opacity-80 transition-all inline-block">
      View All Products →
    </a>
  </div>

</section>

<!-- ==================== WHY US ==================== -->
<section class="px-10 py-16 max-w-7xl mx-auto">

  <div class="text-center mb-12">
    <h2 class="text-4xl serif section-title">Why Choose Us? 💜</h2>
    <p class="section-sub mt-3">We put love in every batch</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
    <div class="why-card">
      <div class="text-4xl mb-4">🥚</div>
      <h3 class="font-bold text-lg section-title">Premium Ingredients</h3>
      <p class="section-sub text-sm mt-2">Only the finest butter, flour & chocolate — no shortcuts.</p>
    </div>
    <div class="why-card">
      <div class="text-4xl mb-4">🔥</div>
      <h3 class="font-bold text-lg section-title">Baked Fresh Daily</h3>
      <p class="section-sub text-sm mt-2">Every batch is made fresh each morning, no preservatives.</p>
    </div>
    <div class="why-card">
      <div class="text-4xl mb-4">🚚</div>
      <h3 class="font-bold text-lg section-title">Same-Day Delivery</h3>
      <p class="section-sub text-sm mt-2">Order before 2PM and get your cookies delivered today!</p>
    </div>
  </div>

</section>

<!-- FOOTER -->
<?php include '../components/footer.php'; ?>

</body>
</html>