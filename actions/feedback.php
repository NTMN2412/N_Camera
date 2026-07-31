<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('products.php');
}

auth_require_login('Vui lòng đăng nhập để gửi đánh giá.');

$user = auth_user();
$productId = (int) ($_POST['product_id'] ?? 0);
$rating = (int) ($_POST['rating'] ?? 0);
$content = trim((string) ($_POST['content'] ?? ''));
$back = 'product-detail.php?id=' . $productId;

try {
    if ($productId < 1) {
        throw new RuntimeException('Sản phẩm không hợp lệ.');
    }
    if ($rating < 1 || $rating > 5) {
        throw new RuntimeException('Điểm đánh giá phải từ 1 đến 5.');
    }
    if (mb_strlen($content) < 10) {
        throw new RuntimeException('Nội dung đánh giá tối thiểu 10 ký tự.');
    }
    if (!user_has_purchased_product((int) $user['user_id'], $productId)) {
        throw new RuntimeException('Bạn chỉ có thể đánh giá sản phẩm đã mua và giao thành công.');
    }

    // Lấy order_id delivered gần nhất chứa product
    $ost = db()->prepare(
        "SELECT o.order_id
         FROM orders o
         JOIN order_items oi ON oi.order_id = o.order_id
         WHERE o.user_id = ? AND oi.product_id = ? AND o.order_status = 'delivered'
         ORDER BY o.created_at DESC LIMIT 1"
    );
    $ost->execute([(int) $user['user_id'], $productId]);
    $orderId = $ost->fetchColumn() ?: null;

    $exists = db()->prepare('SELECT feedback_id FROM feedback WHERE user_id = ? AND product_id = ?');
    $exists->execute([(int) $user['user_id'], $productId]);
    if ($exists->fetch()) {
        throw new RuntimeException('Bạn đã đánh giá sản phẩm này rồi.');
    }

    db()->prepare(
        'INSERT INTO feedback (product_id, user_id, order_id, rating, content, is_approved)
         VALUES (?, ?, ?, ?, ?, 0)'
    )->execute([$productId, (int) $user['user_id'], $orderId, $rating, $content]);

    flash_set('success', 'Đã gửi đánh giá. Admin sẽ duyệt trước khi hiển thị.');
} catch (Throwable $e) {
    flash_set('error', $e->getMessage());
}

redirect($back);
