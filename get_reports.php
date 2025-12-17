<?php
header('Content-Type: application/json');
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "cakeshop"; 

$conn = new mysqli($servername, $username, $password, $dbname); 
if ($conn->connect_error) { 
    die(json_encode(['error'=>'Connection failed'])); 
}

$range = $_GET['range'] ?? 'today';
$where = "";
if ($range === "today") {
    $where = "DATE(o.created_at) = CURDATE()";
} elseif ($range === "week") {
    $where = "YEARWEEK(o.created_at, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($range === "month") {
    $where = "MONTH(o.created_at) = MONTH(CURDATE()) AND YEAR(o.created_at) = YEAR(CURDATE())";
}

// Fetch orders
$sql = "
SELECT o.*, c.name AS cake_name, oi.quantity
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
LEFT JOIN cakes c ON oi.cake_id = c.id
" . ($where ? "WHERE $where" : "") . "
ORDER BY o.created_at DESC
";

$result = $conn->query($sql);

$ordersGrouped = [];
$totalOrders = 0;      // all orders
$totalCompletedSales = 0; // only completed orders total
$topProducts = [];
$topCustomers = [];

if($result){
    while($row = $result->fetch_assoc()){
        $totalOrders++; // count all orders

        if($row['status'] === 'completed'){
            $totalCompletedSales += (float)$row['total']; // sum only completed orders
        }

        if($row['cake_name']){
            $topProducts[$row['cake_name']] = ($topProducts[$row['cake_name']] ?? 0) + (int)$row['quantity'];
        }

        $topCustomers[$row['name']] = ($topCustomers[$row['name']] ?? 0) + 1;

        $orderId = $row['id'];
        if(!isset($ordersGrouped[$orderId])){
            $ordersGrouped[$orderId] = [
                'id'=>$orderId,
                'customer_name'=>$row['name'],
                'total'=>$row['total'],
                'status'=>$row['status'],
                'created_at'=>$row['created_at'],
                'items'=>[],
                'qty'=>0
            ];
        }
        if($row['cake_name']){
            $ordersGrouped[$orderId]['items'][] = "{$row['cake_name']}";
            $ordersGrouped[$orderId]['qty'] += (int)$row['quantity'];
        }
    }
}

arsort($topProducts);
arsort($topCustomers);

echo json_encode([
    'totalOrders'=>$totalOrders,
    'totalSales'=>$totalCompletedSales,
    'topProduct'=>key($topProducts) ?? '—',
    'topCustomer'=>key($topCustomers) ?? '—',
    'orders'=>array_values(array_map(function($o){
        $o['items'] = implode('<br>',$o['items']);
        return $o;
    }, $ordersGrouped))
]);
