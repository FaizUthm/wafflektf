<?php
// Returns the order (with items) matching code + phone, or null.
function find_order(string $code, string $phone): ?array {
    $st = db()->prepare('SELECT * FROM orders WHERE order_code = ? AND phone = ?');
    $st->execute([strtoupper(trim($code)), preg_replace('/[\s-]/', '', $phone)]);
    $o = $st->fetch();
    if (!$o) return null;
    $it = db()->prepare('SELECT item_name, unit_price, quantity FROM order_items WHERE order_id = ?');
    $it->execute([$o['id']]);
    $o['items'] = $it->fetchAll();
    return $o;
}
