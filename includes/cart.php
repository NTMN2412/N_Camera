<?php

function cart_session_id(): string
{
    return session_id();
}

function cart_identity_params(): array
{
    $user = auth_user();
    if ($user) {
        return ['user_id' => (int) $user['user_id'], 'session_id' => null];
    }
    return ['user_id' => null, 'session_id' => cart_session_id()];
}

function cart_merge_guest_to_user(int $userId): void
{
    $pdo = db();
    $sessionId = cart_session_id();
    $guest = $pdo->prepare('SELECT * FROM cart_items WHERE session_id = ? AND user_id IS NULL');
    $guest->execute([$sessionId]);
    $rows = $guest->fetchAll();

    foreach ($rows as $row) {
        $find = $pdo->prepare('SELECT cart_id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?');
        $find->execute([$userId, $row['product_id']]);
        $existing = $find->fetch();
        if ($existing) {
            $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE cart_id = ?')->execute([
                (int) $existing['quantity'] + (int) $row['quantity'],
                $existing['cart_id'],
            ]);
            $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?')->execute([$row['cart_id']]);
        } else {
            $pdo->prepare('UPDATE cart_items SET user_id = ?, session_id = NULL WHERE cart_id = ?')->execute([
                $userId,
                $row['cart_id'],
            ]);
        }
    }
}

function cart_count(): int
{
    $pdo = db();
    $id = cart_identity_params();
    if ($id['user_id']) {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?');
        $stmt->execute([$id['user_id']]);
    } else {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE session_id = ? AND user_id IS NULL');
        $stmt->execute([$id['session_id']]);
    }
    return (int) $stmt->fetchColumn();
}

function cart_items(): array
{
    $pdo = db();
    $id = cart_identity_params();
    if ($id['user_id']) {
        $sql = 'SELECT c.cart_id, c.quantity, p.product_id, p.name, p.slug, p.sku, p.price, p.stock_qty, p.is_active,
                       b.name AS brand_name,
                       (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id ORDER BY pi.is_primary DESC, pi.sort_order ASC LIMIT 1) AS image_url
                FROM cart_items c
                JOIN products p ON p.product_id = c.product_id
                JOIN brands b ON b.brand_id = p.brand_id
                WHERE c.user_id = ?
                ORDER BY c.cart_id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id['user_id']]);
    } else {
        $sql = 'SELECT c.cart_id, c.quantity, p.product_id, p.name, p.slug, p.sku, p.price, p.stock_qty, p.is_active,
                       b.name AS brand_name,
                       (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id ORDER BY pi.is_primary DESC, pi.sort_order ASC LIMIT 1) AS image_url
                FROM cart_items c
                JOIN products p ON p.product_id = c.product_id
                JOIN brands b ON b.brand_id = p.brand_id
                WHERE c.session_id = ? AND c.user_id IS NULL
                ORDER BY c.cart_id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id['session_id']]);
    }
    return $stmt->fetchAll();
}

function cart_add(int $productId, int $qty = 1): void
{
    $qty = max(1, $qty);
    $pdo = db();
    $product = $pdo->prepare('SELECT product_id, stock_qty, is_active FROM products WHERE product_id = ?');
    $product->execute([$productId]);
    $p = $product->fetch();
    if (!$p || !(int) $p['is_active']) {
        throw new RuntimeException('Sản phẩm không tồn tại hoặc đã ngừng bán.');
    }

    $id = cart_identity_params();
    if ($id['user_id']) {
        $find = $pdo->prepare('SELECT cart_id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?');
        $find->execute([$id['user_id'], $productId]);
    } else {
        $find = $pdo->prepare('SELECT cart_id, quantity FROM cart_items WHERE session_id = ? AND user_id IS NULL AND product_id = ?');
        $find->execute([$id['session_id'], $productId]);
    }
    $row = $find->fetch();
    $newQty = $row ? (int) $row['quantity'] + $qty : $qty;
    if ($newQty > (int) $p['stock_qty']) {
        throw new RuntimeException('Số lượng vượt quá tồn kho.');
    }

    if ($row) {
        $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE cart_id = ?')->execute([$newQty, $row['cart_id']]);
    } else {
        $pdo->prepare('INSERT INTO cart_items (user_id, session_id, product_id, quantity) VALUES (?, ?, ?, ?)')
            ->execute([$id['user_id'], $id['session_id'], $productId, $qty]);
    }
}

function cart_update(int $cartId, int $qty): void
{
    $qty = max(1, $qty);
    $pdo = db();
    $id = cart_identity_params();
    if ($id['user_id']) {
        $stmt = $pdo->prepare('SELECT c.cart_id, p.stock_qty FROM cart_items c JOIN products p ON p.product_id = c.product_id WHERE c.cart_id = ? AND c.user_id = ?');
        $stmt->execute([$cartId, $id['user_id']]);
    } else {
        $stmt = $pdo->prepare('SELECT c.cart_id, p.stock_qty FROM cart_items c JOIN products p ON p.product_id = c.product_id WHERE c.cart_id = ? AND c.session_id = ? AND c.user_id IS NULL');
        $stmt->execute([$cartId, $id['session_id']]);
    }
    $row = $stmt->fetch();
    if (!$row) {
        throw new RuntimeException('Không tìm thấy sản phẩm trong giỏ.');
    }
    if ($qty > (int) $row['stock_qty']) {
        throw new RuntimeException('Số lượng vượt quá tồn kho.');
    }
    $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE cart_id = ?')->execute([$qty, $cartId]);
}

function cart_remove(int $cartId): void
{
    $pdo = db();
    $id = cart_identity_params();
    if ($id['user_id']) {
        $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ? AND user_id = ?')->execute([$cartId, $id['user_id']]);
    } else {
        $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ? AND session_id = ? AND user_id IS NULL')->execute([$cartId, $id['session_id']]);
    }
}

function cart_clear(): void
{
    $pdo = db();
    $id = cart_identity_params();
    if ($id['user_id']) {
        $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?')->execute([$id['user_id']]);
    } else {
        $pdo->prepare('DELETE FROM cart_items WHERE session_id = ? AND user_id IS NULL')->execute([$id['session_id']]);
    }
}
