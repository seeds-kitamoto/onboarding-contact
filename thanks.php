<?php
/**
 * お問い合わせ完了ページ
 * データベースに問い合わせ内容を保存し、メール送信
 */

require_once __DIR__ . '/private/database.php';
require_once __DIR__ . '/models/Contact.php';
require_once __DIR__ . '/services/InquiryMailService.php';

// POSTデータが存在しない場合はリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$mailSent = false;

try {
    // 問い合わせデータを取得
    $formData = [
        'name' => $_POST['name'] ?? '',
        'name_kana' => $_POST['name_kana'] ?? '',
        'email' => $_POST['email'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'postal_code1' => $_POST['postal_code1'] ?? '',
        'postal_code2' => $_POST['postal_code2'] ?? '',
        'prefecture' => $_POST['prefecture'] ?? '',
        'city' => $_POST['city'] ?? '',
        'address' => $_POST['address'] ?? '',
        'building' => $_POST['building'] ?? '',
        'inquiry' => $_POST['inquiry'] ?? '',
        'source' => $_POST['source'] ?? []
    ];
    
    // トランザクション開始
    $pdo = getPDO();
    $pdo->beginTransaction();
    
    try {
            // データベースに保存
    $contact = new Contact();
    $contact->save($formData);

        // メール送信
        $mailSent = InquiryMailService::send($formData['email'], $formData);
        
        if (!$mailSent) {
            throw new Exception('メール送信に失敗しました');
        }
        
        // トランザクション確定
        $pdo->commit();
        
    } catch (Exception $e) {
        // トランザクションロールバック
        $pdo->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    // エラーログを記録
    error_log('Inquiry save or mail error: ' . $e->getMessage());
    // エラーが発生してもサンクス画面は表示する
    $mailSent = false;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="thanks-content">
            <h1>お問い合わせありがとうございました</h1>
            
            <?php if ($mailSent): ?>
                <div class="mail-success">
                    <p>確認メールを送信成功しました！</p>
                </div>
            <?php else: ?>
                <div class="mail-error">
                    <p>確認メールを送信失敗しました...</p>
                </div>
            <?php endif; ?>
            
            <div class="thanks-actions">
                <a href="index.php" class="btn btn-primary">トップページに戻る</a>
            </div>
        </div>
    </div>
</body>
</html>
