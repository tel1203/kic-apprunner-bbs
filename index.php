<?php
// 環境変数から接続情報を取得（App Runnerの設定画面で後ほど入力します）
$db_host = getenv('DB_HOST');
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASS');
$db_name = getenv('DB_NAME');

// DB接続
$db = new mysqli($db_host, $db_user, $db_pass, $db_name);

// フォーム送信処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $db->real_escape_string($_POST['name']);
    $msg  = $db->real_escape_string($_POST['message']);
    $db->query("INSERT INTO posts (name, message) VALUES ('$name', '$msg')");
}

$result = $db->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>App Runner BBS</title>
    <style>
        body { font-family: sans-serif; background: #0d1117; color: white; padding: 20px; }
        .post { background: #161b22; padding: 15px; margin-bottom: 10px; border-radius: 8px; border: 1px solid #30363d; }
    </style>
</head>
<body>
    <h1>App Runner Managed BBS</h1>
    <form method="POST">
        <input type="text" name="name" placeholder="Name" required><br><br>
        <textarea name="message" placeholder="Message" required></textarea><br><br>
        <button type="submit">Post to Cloud</button>
    </form>
    <hr>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="post">
            <strong><?php echo htmlspecialchars($row['name']); ?></strong>
            <p><?php echo htmlspecialchars($row['message']); ?></p>
        </div>
    <?php endwhile; ?>
</body>
</html>
