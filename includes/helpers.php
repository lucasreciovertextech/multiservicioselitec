<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $dir = str_replace('\\', '/', dirname($script));
    $dir = rtrim($dir, '/');

    if ($dir === '' || $dir === '.' || $dir === '/') {
        $base = '';
        return $base;
    }

    $base = $dir;
    return $base;
}

function url(string $path = '/'): string
{
    if (preg_match('#^(https?:|mailto:|tel:)#', $path) === 1) {
        return $path;
    }

    $base = base_path();
    if ($path === '' || $path === '/') {
        return ($base === '' ? '' : $base) . '/';
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    return $base . $path;
}

function is_current(string $href): bool
{
    $path = (string) ($GLOBALS['page']['path'] ?? '/');
    return $path === $href;
}

function cities_line(string $separator): string
{
    return implode($separator, site_contact()['cities']);
}
