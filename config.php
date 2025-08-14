<?php
// Configurações básicas e conexão PDO
// Atualize as credenciais do banco conforme seu ambiente

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'certificados_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Dados da instituição (personalize)
define('ORG_NAME', 'Sua Instituição');
define('ORG_SITE', 'https://www.seusite.com');
define('ORG_LOGO', '/public/img/logo.png'); // crie o arquivo conforme necessário

date_default_timezone_set('America/Sao_Paulo');

// Caminho base do app (ajuste se necessário, ex.: '/certificado')
if (!defined('BASE_PATH')) {
    define('BASE_PATH', '/certificado');
}

function base_url($path = '') {
    $base = rtrim(BASE_PATH, '/');
    if ($path === '' || $path === null) return $base;
    // garante que $path comece com barra única
    $p = (string)$path;
    if (strlen($p) > 0 && $p[0] !== '/') {
        $p = '/' . $p;
    }
    return $base . $p;
}

function abs_url($path = '') {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    return $scheme . '://' . $host . base_url($path);
}

function pdo_conn(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

// Gera um código único para o certificado
function generate_unique_code(int $length = 10): string {
    // Base32 sem caracteres ambíguos
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $bytes = random_bytes($length);
    $out = '';
    for ($i=0; $i<$length; $i++) {
        $out .= $alphabet[ord($bytes[$i]) % strlen($alphabet)];
    }
    return $out;
}

// Sanitiza saída
function e(?string $str): string { return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Função utilitária para obter parâmetro POST com trim
function post(string $key, $default = '') {
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
}

// Função utilitária para obter parâmetro GET com trim
function get(string $key, $default = '') {
    return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
}

?>
