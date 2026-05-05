```
cookies_shop/
├── index.php                  ← Redesigned landing page
├── product.php                ← Product page with empty state
├── config/
│   ├── database.php           ← DB connection (unchanged)
│   └── auth.php               ← 🔐 NEW: Session middleware
├── components/
│   ├── navbar.php             ← Redesigned + dark mode toggle
│   ├── sidebar.php            ← Redesigned + user info + logout button
│   └── footer.php             ← Redesigned
└── admin/
    ├── login.php              ← 🔐 NEW: Login form
    ├── register.php           ← 🔐 NEW: Register form
    ├── logout.php             ← 🔐 NEW: Destroys session
    ├── dashboard.php          ← Protected + stats cards + flash alerts
    ├── form.php               ← Protected + image preview + validation
    └── delete.php             ← Protected + flash messages
```
