<?php
require 'config1.php';
date_default_timezone_set('Asia/Manila');

$today = date('Y-m-d');
$thisMonthStart = date('Y-m-01');
$thisMonthEnd = date('Y-m-t');

// Total orders today
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at)='$today'")->fetchColumn();

// Sales today (completed)
$salesToday = $pdo->query("SELECT SUM(total) FROM orders WHERE DATE(created_at)='$today' AND status='completed'")->fetchColumn();
$salesToday = $salesToday ?: 0;

// Sales this month (completed)
$salesMonth = $pdo->query("SELECT SUM(total) FROM orders WHERE DATE(created_at) BETWEEN '$thisMonthStart' AND '$thisMonthEnd' AND status='completed'")->fetchColumn();
$salesMonth = $salesMonth ?: 0;

echo json_encode([
  'totalOrders' => $totalOrders,
  'salesToday' => number_format($salesToday,2),
  'salesMonth' => number_format($salesMonth,2)
]);
?>
