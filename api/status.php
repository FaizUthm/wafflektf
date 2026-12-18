<?php
// JSON endpoint used by status.php to refresh the order status without reloading.
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/order_lookup.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$o = find_order($_GET['code'] ?? '', $_GET['phone'] ?? '');
if (!$o) { http_response_code(404); echo json_encode(['error' => 'not_found']); exit; }
echo json_encode(['code' => $o['order_code'], 'status' => $o['status'], 'updated_at' => $o['updated_at']]);
