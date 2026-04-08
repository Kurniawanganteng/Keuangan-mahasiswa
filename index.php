<?php
	include_once "init.php";
    if ($getFromU->loggedIn() === true) {
        header('Location: templates/3-Dashboard.php');
    }
    
    $error = '';
    if(isset($_GET['error'])) {
        if($_GET['error'] == 1) {
            $error = t('login_failed');
        } else if($_GET['error'] == 2) {
            $error = t('user_not_found');
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
	<title>Keuangan Mahasiswa</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.css">
    <link rel="stylesheet" href="static/css/index.css?v=<?php echo time(); ?>">
    <link rel="icon" href="static/images/unimal-192.png" sizes="192x192" type="image/png">
    <link rel="alternate icon" href="static/images/unimal-logo.svg" type="image/svg+xml">
    <link rel="manifest" href="static/manifest.json">
    <meta name="theme-color" content="#1b5e20">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="static/images/unimal-192.png">
</head>
<body>
    <!-- Theme Toggle -->

    <div class="container">
        <div class="left">
            <div class="content">
                <div class="logo-wrapper">
                    <img src="static/images/unimal-192.png" alt="Universitas Malikussaleh" class="brand-logo">
                </div>
                <h1>Keuangan Mahasiswa</h1>
                <p>Kelola keuangan Anda dengan bijak dan efisien untuk masa depan yang lebih cerah.</p>
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fas fa-university"></i>
                        <span>Integrasi Bank</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-arrow-down"></i>
                        <span>Pemasukan</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-arrow-up"></i>
                        <span>Pengeluaran</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-bullseye"></i>
                        <span>Tabungan</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <span>Laporan</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Edukasi</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="right">
            <div class="form-container">
                <h2 class="form-title">Selamat Datang</h2>
                <?php if($error): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <form action="<?php echo BASE_URL; ?>ajaxfile.php" method="post" class="login-form">
                    <div class="input-group">
                        <label for="email"><i class="fas fa-envelope"></i> <?php echo t('email'); ?></label>
                        <input type="email" id="email" name="email" placeholder="mahasiswa@demo.com" required>
                    </div>
                    <div class="input-group password-group">
                        <label for="password"><i class="fas fa-lock"></i> <?php echo t('password'); ?></label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <i class="fas fa-eye-slash" id="togglePassword"></i>
                        </div>
                    </div>
                    <button type="submit" name="login" class="btn-login-premium">
                        <?php echo t('login'); ?> <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="button" id="installAppBtn" class="btn-install-premium" style="display: none;">
                        <i class="fas fa-mobile-alt"></i> <?php echo t('install_app'); ?>
                    </button>
                    <p class="signup-prompt"><?php echo t('signup_prompt'); ?></p>
                    <p class="install-guide" style="text-align: center; margin-top: 15px;">
                        <a href="cara-install.php" style="color: #0d9488; text-decoration: none; font-weight: 500; font-size: 0.9rem;">
                            <i class="fas fa-info-circle"></i> Cara Install di HP
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Theme Toggle Logic
        const toggleTheme = () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const targetTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', targetTheme);
            localStorage.setItem('theme', targetTheme);
            
            const icon = document.querySelector('#themeToggle i');
            if(icon) {
                icon.className = targetTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        };

        // Initialize theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);

        // Password Toggle Logic
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');

        if(togglePassword) {
            togglePassword.addEventListener('click', function (e) {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
    </script>
    
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('service-worker.js').then(function(registration) {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                }, function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }

        // PWA Install Prompt
        let deferredPrompt;
        const installBtn = document.getElementById('installAppBtn');

        window.addEventListener('beforeinstallprompt', (e) => {
            // Prevent Chrome 67 and earlier from automatically showing the prompt
            e.preventDefault();
            // Stash the event so it can be triggered later.
            deferredPrompt = e;
            // Update UI notify the user they can add to home screen
            installBtn.style.display = 'block';
        });
        
        installBtn.addEventListener('click', (e) => {
            e.preventDefault();
            // hide our user interface that shows our A2HS button
            installBtn.style.display = 'none';
            // Show the prompt
            if (deferredPrompt) {
                deferredPrompt.prompt();
                // Wait for the user to respond to the prompt
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the A2HS prompt');
                    } else {
                        console.log('User dismissed the A2HS prompt');
                        installBtn.style.display = 'block'; // Show again if dismissed
                    }
                    deferredPrompt = null;
                });
            } else {
                 // Redirect to detailed installation guide
                 window.location.href = 'cara-install.php';
            }
        });
    </script>
</body>
</html>