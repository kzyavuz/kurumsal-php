<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../core/BaseRepository.php';
require_once __DIR__ . '/../core/SettingsRepository.php';

function redirect(string $url)
{
    header("Location: " . $url);
    exit;
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $config = require __DIR__ . '/config.php';
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}

function public_url(string $path = ''): string
{
    return base_url('public/' . ltrim($path, '/'));
}

function uploads_url(string $path = ''): string
{
    return public_url('uploads/' . ltrim($path, '/'));
}

function uploads_path(string $path = ''): string
{
    return dirname(__DIR__) . '/public/uploads/' . ltrim($path, '/');
}

//Temiz URL oluştur
function route(string $page, array $params = []): string
{
    $routes = [
        'index.php' => '',
        'logo' => 'ana-sayfa',
        'about.php' => 'hakkimizda',
        'service-list.php' => 'hizmet-listesi',
        'service-details.php' => 'hizmet',
        'blog-list.php' => 'blog-listesi',
        'blog-details.php' => 'blog',
        'gallery.php' => 'galeri',
        'contact.php' => 'iletisim',
    ];

    $cleanUrl = $routes[$page] ?? $page;

    // Eğer ID parametresi varsa URL'e ekle
    if (isset($params['id'])) {
        $cleanUrl .= '/' . (int)$params['id'];
    }

    // Diğer query parametreleri varsa ekle
    unset($params['id']);
    if (!empty($params)) {
        $cleanUrl .= '?' . http_build_query($params);
    }

    return base_url($cleanUrl);
}

function get_setting(string $key, $default = null)
{
    static $cache = [];
    static $settingsRepo = null;

    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    global $db;
    try {
        if ($settingsRepo === null) {
            $settingsRepo = new SettingsRepository($db);
        }

        $value = $settingsRepo->getSetting($key, $default);
        $cache[$key] = $value;
        return $value;
    } catch (Exception $e) {
        // tablo yoksa sessiz geç
        $cache[$key] = $default;
        return $default;
    }
}
