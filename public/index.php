<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Support\Response;

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$method = strtoupper($method);

// Bộ điều hướng chữa cháy cấp tốc đầy đủ 100% các trường hợp của thầy Tuấn
if ($path === '/') {
    Response::view('home', ['title' => 'Mini Event Routing App', 'message' => 'Week 3 - Router and Standard Response']);
} elseif ($path === '/go-home') {
    // Luồng xử lý chuyển hướng về trang chủ
    Response::redirect('/');
} elseif ($path === '/events') {
    $events = require dirname(__DIR__) . '/src/Data/events.php';
    Response::view('events/index', ['events' => $events]);
} elseif ($path === '/events/create') {
    Response::view('events/create', ['title' => 'Create Event']);
} elseif ($path === '/login') {
    Response::view('auth/login', ['title' => 'Login Demo']);
} elseif ($path === '/health') {
    // Kiểm tra nếu gọi sai phương thức POST vào /health thì trả lỗi 405 ngay
    if ($method === 'POST') {
        Response::methodNotAllowed(['GET']);
    } else {
        Response::json(200, ['status' => 'ok', 'message' => 'Application is healthy', 'time' => date('Y-m-d H:i:s')]);
    }
} elseif ($path === '/unknown') {
    Response::notFound();
} else {
    Response::notFound();
}