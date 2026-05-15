<?php
/** @var string $title */
/** @var string|null $description */
$title       = $title ?? config('app.name');
$description = $description ?? 'Exim Integrated Club — connecting Export-Import professionals across India through events, networking, and knowledge sharing.';
$pageClass   = $pageClass ?? '';
?><!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="<?= e($description) ?>">
    <meta name="theme-color" content="#0B1F3A" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0A0E1A" media="(prefers-color-scheme: dark)">
    <title><?= e($title) ?> · <?= e(config('app.name')) ?></title>

    <!-- Avoid theme flash -->
    <script>
      (function () {
        var s = localStorage.getItem('eic-theme');
        var d = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', s || (d ? 'dark' : 'light'));
      })();
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind via Play CDN (no build step) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script>
      tailwind.config = {
        darkMode: ['class', '[data-theme="dark"]'],
        theme: {
          extend: {
            colors: {
              navy: { DEFAULT: '#0B1F3A', 700: '#102A4F' },
              teal: { DEFAULT: '#00C8A8', 600: '#00A88E' },
              amber: { DEFAULT: '#F5A623', 600: '#DA8F12' },
            },
            fontFamily: {
              sans: ['Inter', 'system-ui', 'sans-serif'],
              display: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
            },
            animation: {
              'fade-up': 'fadeUp .8s cubic-bezier(.2,.8,.2,1) both',
              'fade-in': 'fadeIn .6s ease both',
            },
          },
        },
      };
    </script>

    <!-- AOS for scroll animations -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

    <!-- App styles -->
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">

    <!-- Lucide icons (loaded after DOM) -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>

    <!-- Alpine for small interactivity -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js" defer></script>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230B1F3A'/%3E%3Cpath d='M16 8 L24 14 L24 22 L16 26 L8 22 L8 14 Z' fill='none' stroke='%2300C8A8' stroke-width='2'/%3E%3Ctext x='16' y='20' text-anchor='middle' fill='%2300C8A8' font-family='Arial' font-size='9' font-weight='bold'%3EE%3C/text%3E%3C/svg%3E">
</head>
<body class="<?= e($pageClass) ?>">

<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main>
    <?= \App\Core\View::yield('content') ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>

<?php // Flash toast container — read by app.js
$flashSuccess = \App\Core\Session::flash('success');
$flashError   = \App\Core\Session::flash('error');
$flashInfo    = \App\Core\Session::flash('info');
if ($flashSuccess || $flashError || $flashInfo): ?>
<div id="eic-flashes" class="hidden">
    <?php if ($flashSuccess): ?><div data-flash="success"><?= e($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError):   ?><div data-flash="error"><?= e($flashError) ?></div><?php endif; ?>
    <?php if ($flashInfo):    ?><div data-flash="info"><?= e($flashInfo) ?></div><?php endif; ?>
</div>
<?php endif; ?>

<script src="<?= asset('js/app.js') ?>"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) window.lucide.createIcons();
  });
  document.addEventListener('themechange', () => {
    if (window.lucide) window.lucide.createIcons();
  });
</script>
</body>
</html>
