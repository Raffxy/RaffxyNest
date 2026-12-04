<?php
require_once __DIR__ . '/../config/app.php';

$pageTitle = $pageTitle ?? 'RaffxyNest - Personal Portfolio';
$pageDescription = $pageDescription ?? 'RaffxyNest adalah personal space untuk project web development, ide, growth, dan visual works perkeretaapian.';
$pageOgImage = $pageOgImage ?? asset_path('images/og-placeholder.svg');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?></title>
    <meta name="description" content="<?= e($pageDescription); ?>">
    <meta property="og:title" content="<?= e($pageTitle); ?>">
    <meta property="og:description" content="<?= e($pageDescription); ?>">
    <meta property="og:image" content="<?= e($pageOgImage); ?>">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FFF7E8',
                        skysoft: '#EAF3FF',
                        primary: '#2563EB',
                        yellowx: '#FFD166',
                        coral: '#FF6B6B',
                        mint: '#6EE7B7',
                        ink: '#111827',
                        muted: '#64748B'
                    },
                    fontFamily: {
                        heading: ['Space Grotesk', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        accent: ['Caveat', 'cursive']
                    },
                    boxShadow: {
                        soft: '0 18px 55px rgba(17, 24, 39, 0.10)'
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= asset_path('css/style.css'); ?>">
</head>
<body class="bg-cream text-ink font-body antialiased">
    <div class="site-texture"></div>
