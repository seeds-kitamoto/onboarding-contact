<?php
/**
 * 管理画面 - お問い合わせ一覧
 */

require_once __DIR__ . '/../models/Inquiry.php';
require_once __DIR__ . '/../enums/gender.php';

try {
    $inquiry = new Inquiry();
    
    // お問い合わせ一覧を取得
    $inquiries = $inquiry->findAll();
    
} catch (Exception $e) {
    error_log('Admin error: ' . $e->getMessage());
    $error = 'データの取得に失敗しました。';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理画面 - お問い合わせ一覧</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <h1>管理画面 - お問い合わせ一覧</h1>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($error)): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <!-- アクションボタン -->
        <div class="admin-actions">
            <a href="index.php" class="btn btn-primary">一覧を更新</a>
            <a href="../index.php" class="btn btn-secondary">サイトに戻る</a>
        </div>
        
        <!-- お問い合わせ一覧 -->
        <?php if (isset($inquiries) && !empty($inquiries)): ?>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>受信日時</th>
                        <th>氏名</th>
                        <th>メールアドレス</th>
                        <th>性別</th>
                        <th>都道府県</th>
                        <th>お問い合わせ内容</th>
                        <th>経由</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inquiries as $inquiry): ?>
                    <tr>
                        <td><?= htmlspecialchars($inquiry['id']) ?></td>
                        <td><?= date('Y/m/d H:i', strtotime($inquiry['created_at'])) ?></td>
                        <td><?= htmlspecialchars($inquiry['name']) ?></td>
                        <td><?= htmlspecialchars($inquiry['email']) ?></td>
                        <td><?= htmlspecialchars(GenderEnum::getLabel($inquiry['gender'])) ?></td>
                        <td><?= htmlspecialchars($inquiry['prefecture']) ?></td>
                        <td class="inquiry-content">
                            <?= nl2br(htmlspecialchars(trim($inquiry['inquiry']))) ?>
                        </td>
                        <td>
                            <?php if (!empty($inquiry['source'])): ?>
                            <div class="source-tags">
                                <?php foreach ($inquiry['source'] as $source): ?>
                                    <span class="source-tag"><?= htmlspecialchars($source) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php else: ?>
                            <span style="color: #999;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #666;">
            お問い合わせデータがありません。
        </div>
        <?php endif; ?>
    </div>
</body>
</html> 