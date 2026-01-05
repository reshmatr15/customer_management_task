<?php
include 'db.php';

$allowed_columns = ['name','address','city','postbox','phone','region','company','email'];
$sort = (isset($_GET['sort']) && in_array($_GET['sort'],$allowed_columns)) ? $_GET['sort'] : 'name';
$order = (isset($_GET['order']) && $_GET['order']=='desc') ? 'DESC' : 'ASC';
$toggle_order = ($order == 'ASC') ? 'desc' : 'asc';


$allowed_limits = [10,20,50,100];
$limit = (isset($_GET['limit']) && in_array((int)$_GET['limit'],$allowed_limits)) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$offset = ($page-1)*$limit;


$conditions = ["status='Approved'"];
$params = [];

if(!empty($_GET['q'])){
    $q = $conn->real_escape_string($_GET['q']);
    $conditions[] = "(
        name LIKE '%$q%' OR
        address LIKE '%$q%' OR
        city LIKE '%$q%' OR
        postbox LIKE '%$q%' OR
        phone LIKE '%$q%' OR
        region LIKE '%$q%' OR
        company LIKE '%$q%' OR
        email LIKE '%$q%'
    )";
}


$searchable_columns = ['name','city'];
foreach($searchable_columns as $col){
    if(!empty($_GET[$col])){
        $val = $conn->real_escape_string($_GET[$col]);
        $conditions[] = "$col LIKE '%$val%'";
    }
}


$where = '';
if(!empty($conditions)){
    $where = "WHERE ".implode(" AND ",$conditions);
}


$total_sql = "SELECT COUNT(*) AS total FROM cberp_customers $where";
$total_result = $conn->query($total_sql);
if(!$total_result) die("Count query failed: ".$conn->error);
$total_records = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);


$data_sql = "SELECT * FROM cberp_customers $where ORDER BY $sort $order LIMIT $limit OFFSET $offset";
$data_result = $conn->query($data_sql);
if(!$data_result) die("Data query failed: ".$conn->error);
?>
