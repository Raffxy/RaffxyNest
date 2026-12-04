<?php

require_once __DIR__ . '/../includes/functions.php';

function is_active_page(string $page): bool
{
    $current = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));

    if ($page === 'index.php' && ($current === '' || $current === 'RaffxyNest')) {
        return true;
    }

    return $current === $page;
}
