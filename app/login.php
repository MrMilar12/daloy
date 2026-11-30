<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Sign in · DALOY+</title>
    <link rel="icon" type="image/png" href="<?=e(asset_url('daloy-emblem.png'))?>">
    <link rel="stylesheet" href="<?=e(asset_url('login.css'))?>">
    <script src="<?=e(asset_url('app.js'))?>" defer></script>
</head>
<body class="auth-page">
    <header class="auth-topbar">
        <a class="auth-wordmark" href="./" aria-label="DALOY home">DALOY<span>+</span></a>
        <div class="auth-topbar-right"><button class="theme-toggle" type="button" aria-label="Toggle color theme"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/></svg></button></div>
    </header>
    <main class="auth-shell">
        <div class="auth-brand-panel">
            <img class="auth-logo" src="<?=e(asset_url('daloy-emblem.png'))?>" alt="" width="500" height="500" fetchpriority="high">
            <div class="auth-brand-copy">
                <strong>DALOY+</strong>
                <p>Nursing Workforce Management</p>
                <p class="auth-tagline">One team. Better care.</p>
            </div>
        </div>
        <section class="login-form auth-panel" aria-labelledby="auth-title">
            <h1 id="auth-title">Welcome back</h1>
            <p class="auth-intro">Sign in to your Daloy workspace.</p>
            <?php if($error): ?><div class="auth-alert" role="alert" tabindex="-1" data-focus-error><?=e($error)?></div><?php endif ?>
            <?php if(isset($_SESSION['flash'])): ?><div class="auth-alert auth-success" role="status"><?=e($_SESSION['flash'])?></div><?php unset($_SESSION['flash']); endif ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
                <input type="hidden" name="action" value="login">
                <label for="auth-email">Email address</label>
                <input id="auth-email" name="email" type="email" required maxlength="190" autocomplete="username" value="<?=e($_POST['email']??'')?>" placeholder="Email address">
                <div class="auth-password-label"><label for="auth-password">Password</label><button class="auth-password-toggle" type="button" data-password-toggle data-show-label="Show password" data-hide-label="Hide password" aria-pressed="false" aria-controls="auth-password">Show password</button></div>
                <input id="auth-password" name="password" type="password" required maxlength="72" autocomplete="current-password" placeholder="Enter your password">
                <button class="auth-submit" type="submit">Sign in</button>
            </form>
            <p class="auth-support">Need help? Contact your system administrator.</p>
        </section>
    </main>
    <footer class="auth-footer">DALOY &middot; Duty Allocation &amp; Logistics Operations for Your Workforce</footer>
</body>
</html>
