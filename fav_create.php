<?php
include('functions.php');
$pdo = connect_to_db();

$score_id = $_GET['score_id'];

// 既にお気に入りテーブルに存在するか確認
$sql = "SELECT COUNT(*) FROM favorite_table WHERE score_id = :score_id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':score_id', $score_id, PDO::PARAM_INT);
$stmt->execute();
$count = $stmt->fetchColumn();

if ($count > 0) {
    // 登録済みなら削除
    $sql = "DELETE FROM favorite_table WHERE score_id = :score_id";
    $action = 'removed';
} else {
    // 未登録なら登録
    $sql = "INSERT INTO favorite_table (score_id, created_at) VALUES (:score_id, sysdate())";
    $action = 'added';
}

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':score_id', $score_id, PDO::PARAM_INT);

try {
    $stmt->execute();
    echo json_encode(['status' => 'success', 'action' => $action]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit();