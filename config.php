<?php
// ====== Cấu hình kết nối CSDL (mặc định của XAMPP) ======
const DB_HOST = 'localhost';
const DB_NAME = 'shoe_shop';
const DB_USER = 'root';
const DB_PASS = '';

const SHOP_NAME = 'GoldSole';
const PER_PAGE  = 8;

// Tự nhận đường dẫn gốc của website (vd: /shoe-shop), không cần sửa tay
$__root = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: ''), '/');
$__dir  = str_replace('\\', '/', __DIR__);
define('BASE_URL', $__root && stripos($__dir, $__root) === 0 ? substr($__dir, strlen($__root)) : '');
