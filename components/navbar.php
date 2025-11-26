<header class="site-header">
    <div class="header-content">
        <!-- BARU: Tombol Hamburger yang hanya akan muncul di HP -->
        <button class="hamburger-btn" id="hamburger-btn" aria-label="Buka Menu">
            <i class="fas fa-bars"></i>
        </button>

        <!-- DIUBAH: Membungkus link dalam div baru untuk kontrol lebih mudah -->
        <div class="nav-links" id="nav-links">
            
            <span class="welcome-text">Selamat Datang,
                <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </span>
            <div class="theme-switch-wrapper">
                <label class="theme-switch" for="theme-toggle">
                    <input type="checkbox" id="theme-toggle" />
                    <span class="slider round"></span>
                </label>
            </div>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
    </div>
</header>