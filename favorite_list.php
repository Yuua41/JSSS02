<?php
include('functions.php');
$pdo = connect_to_db();

// ノンブル補正
$page_offsets = [
    'RealBk3'  => 5, 'RealBk2'  => 7, 'RealBk1'  => 13, 
    'NewReal1' => 15, 'NewReal2' => 12, 'NewReal3' => 10,
    'Library'  => 4, 'JazzFake' => -1, 'JazzLTD'  => 7,
    'EvansBk'  => 3, 'Colorado' => 3,  
];

// favorite_tableにある曲だけを、登録日時の新しい順に取得
$sql = "SELECT s.*, f.created_at AS fav_date 
        FROM favorite_table AS f 
        JOIN score_list AS s ON f.score_id = s.id 
        ORDER BY f.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$output = "";
foreach ($result as $record) {
    $book_name = $record["book"];
    $pdf_page = intval($record["page"]) + (isset($page_offsets[$book_name]) ? $page_offsets[$book_name] : 0);
    $pdf_url = "score_combo/" . rawurlencode($book_name) . ".pdf#page={$pdf_page}";

    $output .= "
      <tr id='row-{$record["id"]}'>
        <td>" . htmlspecialchars($record["song_title"]) . "</td>
        <td>" . htmlspecialchars($record["book"]) ."_" . htmlspecialchars($record["page"]) . "</td>
        <td><a href='{$pdf_url}' target='_blank' class='open-btn'>PDF</a></td>
        <td style='text-align:center;'>
            <button class='del-btn' data-id='{$record["id"]}'>削除</button>
        </td>
      </tr>";
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>私のお気に入り</title>
  <style>
    body { font-family: sans-serif; margin: 20px; }
    h1 { color: #2c3e50; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 12px; }
    th { background: #f39c12; color: white; }
    .open-btn { color: #3498db; text-decoration: none; font-weight: bold; }
    .del-btn { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
    .back-btn { text-decoration: none; color: #666; font-size: 14px; }
  </style>
</head>
<body>
  <a href="score_read.php" class="back-btn">← 検索画面へ戻る</a>
  <h1>私のお気に入り</h1>

  <table>
    <thead><tr><th>Title</th><th>Book</th><th>Link</th><th></th></tr></thead>
    <tbody><?= $output ?: "<tr><td colspan='4' style='text-align:center;'>お気に入りは空です。</td></tr>" ?></tbody>
  </table>

  <script>
    document.querySelectorAll('.del-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        if(!confirm('お気に入りから削除しますか？')) return;
        const scoreId = this.getAttribute('data-id');
        fetch(`fav_create.php?score_id=${scoreId}`)
          .then(res => res.json())
          .then(data => {
            if (data.status === 'success') {
              // 画面からその行を消す
              document.getElementById(`row-${scoreId}`).remove();
            }
          });
      });
    });
  </script>
</body>
</html>