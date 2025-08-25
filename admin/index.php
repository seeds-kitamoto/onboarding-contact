<?php
/**
 * 管理画面 - お問い合わせ一覧
 */

require_once __DIR__ . '/../models/Contact.php';
require_once __DIR__ . '/../enums/gender.php';

try {
    $contact = new Contact();
    
    // お問い合わせ一覧を取得
    $contacts = $contact->findAll();
    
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
    <div class="admin-container">
        <h1>管理画面 - お問い合わせ一覧</h1>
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
        <?php if (isset($contacts) && !empty($contacts)): ?>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>氏名</th>
                        <th>フリガナ</th>
                        <th>メールアドレス</th>
                        <th>性別</th>
                        <th>郵便番号</th>
                        <th>住所</th>
                        <th>お問い合わせ内容</th>
                        <th>経由</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?= htmlspecialchars($contact['id']) ?></td>
                        <td><?= htmlspecialchars($contact['name']) ?></td>
                        <td><?= htmlspecialchars($contact['name_kana']) ?></td>
                        <td><?= htmlspecialchars($contact['email']) ?></td>
                        <td><?= htmlspecialchars(GenderEnum::getLabel($contact['gender'])) ?></td>
                        <td><?= htmlspecialchars($contact['postal_code1'] . '-' . $contact['postal_code2']) ?></td>
                        <td><?= htmlspecialchars($contact['prefecture'] . $contact['city'] . $contact['address'] . ($contact['building'] ? ' ' . $contact['building'] : '')) ?></td>
                        <td class="inquiry-content">
                            <?= nl2br(htmlspecialchars(trim($contact['inquiry']))) ?>
                        </td>
                        <td>
                            <?php if (!empty($contact['source'])): ?>
                            <div class="source-tags">
                                <?php foreach ($contact['source'] as $source): ?>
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