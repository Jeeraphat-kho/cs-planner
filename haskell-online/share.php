<?php
// share.php : บันทึก/อ่านโค้ดที่แชร์ (เก็บเป็นไฟล์ในโฟลเดอร์ shares/)
header('Content-Type: application/json; charset=utf-8');
$dir = __DIR__ . '/shares';
if (!is_dir($dir)) { mkdir($dir, 0755, true); file_put_contents("$dir/.htaccess", "Require all denied\n"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true);
    $code = is_array($in) ? ($in['code'] ?? '') : '';
    if (!is_string($code) || trim($code) === '' || strlen($code) > 100000) {
        http_response_code(400);
        echo json_encode(['error' => 'โค้ดว่างหรือยาวเกิน 100 KB']);
        exit;
    }
    $id = bin2hex(random_bytes(4)); // 8 ตัวอักษร
    file_put_contents("$dir/$id.txt", $code);
    echo json_encode(['id' => $id]);
    exit;
}

$id = $_GET['id'] ?? '';
if (!preg_match('/^[a-f0-9]{8}$/', $id) || !is_file("$dir/$id.txt")) {
    http_response_code(404);
    echo json_encode(['error' => 'ไม่พบโค้ดนี้']);
    exit;
}
echo json_encode(['code' => file_get_contents("$dir/$id.txt")]);
