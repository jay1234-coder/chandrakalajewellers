<?php
/**
 * Lightweight endpoint to log real customer jewellery questions into MySQL
 * so the showroom team can answer on WhatsApp and promote common ones to /faq.
 */
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

$name = trim((string)($_POST['name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$question = trim((string)($_POST['question'] ?? ''));
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$sourcePage = trim((string)($_POST['source_page'] ?? 'faq'));

if ($question === '' || mb_strlen($question) < 5) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please enter your question (at least 5 characters).']);
    exit;
}

$name = mb_substr($name, 0, 120);
$phone = mb_substr($phone, 0, 20);
$question = mb_substr($question, 0, 1000);
$sourcePage = mb_substr($sourcePage, 0, 80);

$saved = false;
if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    @$conn->query("CREATE TABLE IF NOT EXISTS customer_questions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL DEFAULT '',
        phone VARCHAR(20) NOT NULL DEFAULT '',
        question TEXT NOT NULL,
        product_id INT NOT NULL DEFAULT 0,
        source_page VARCHAR(80) NOT NULL DEFAULT 'faq',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $stmt = @$conn->prepare("INSERT INTO customer_questions (name, phone, question, product_id, source_page) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param('sssis', $name, $phone, $question, $productId, $sourcePage);
        $saved = $stmt->execute();
        $stmt->close();
    }
}

echo json_encode(['ok' => true, 'saved' => $saved]);
