<?php
require_once __DIR__ . '/../enums/gender.php';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ内容確認</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>お問い合わせ内容確認</h1>
        
        <!-- 基本情報 -->
        <div class="confirm-section">
            <h2>基本情報</h2>
            <div class="confirm-row">
                <div class="confirm-label">氏名</div>
                <div class="confirm-value"><?= htmlspecialchars($formData['name']) ?></div>
            </div>
            <div class="confirm-row">
                <div class="confirm-label">フリガナ</div>
                <div class="confirm-value"><?= htmlspecialchars($formData['name_kana']) ?></div>
            </div>
            <div class="confirm-row">
                <div class="confirm-label">メールアドレス</div>
                <div class="confirm-value"><?= htmlspecialchars($formData['email']) ?></div>
            </div>
            <div class="confirm-row">
                <div class="confirm-label">性別</div>
                <div class="confirm-value"><?= htmlspecialchars(GenderEnum::getLabel($formData['gender'])) ?></div>
            </div>
        </div>

        <!-- 住所情報 -->
        <div class="confirm-section">
            <h2>住所情報</h2>
            <div class="confirm-row">
                <div class="confirm-label">郵便番号</div>
                <div class="confirm-value"><?= htmlspecialchars($formData['postal_code1'] ?? '') ?>-<?= htmlspecialchars($formData['postal_code2'] ?? '') ?></div>
            </div>
            <div class="confirm-row">
                <div class="confirm-label">都道府県</div>
                <div class="confirm-value"><?= htmlspecialchars($formData['prefecture']) ?></div>
            </div>
            <div class="confirm-row">
                <div class="confirm-label">市区町村</div>
                <div class="confirm-value"><?= htmlspecialchars($formData['city']) ?></div>
            </div>
            <div class="confirm-row">
                <div class="confirm-label">それ以外の住所</div>
                <div class="confirm-value"><?= htmlspecialchars($formData['address']) ?></div>
            </div>
            <div class="confirm-row">
                <div class="confirm-label">建物名・部屋番号</div>
                <div class="confirm-value">
                    <?= !empty($formData['building']) ? htmlspecialchars($formData['building']) : '<span class="empty">未入力</span>' ?>
                </div>
            </div>
        </div>

        <!-- お問い合わせ内容 -->
        <div class="confirm-section">
            <h2>お問い合わせ内容</h2>
            <div class="confirm-row">
                <div class="confirm-label">内容</div>
                <div class="confirm-value"><?= nl2br(htmlspecialchars($formData['inquiry'])) ?></div>
            </div>
        </div>

        <!-- このフォームを知った経由 -->
        <div class="confirm-section">
            <h2>このフォームを知った経由</h2>
            <div class="confirm-row">
                <div class="confirm-label">選択項目</div>
                <div class="confirm-value">
                    <?php if (!empty($formData['source'])): ?>
                        <ul class="source-list">
                            <?php foreach ($formData['source'] as $source): ?>
                                <li><?= htmlspecialchars($source) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <span class="empty">選択なし</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="btn-container">
            <form method="POST" action="" style="display: inline;">
                <?php foreach ($formData as $key => $value): ?>
                    <?php if (is_array($value)): ?>
                        <?php foreach ($value as $item): ?>
                            <input type="hidden" name="<?= htmlspecialchars($key) ?>[]" value="<?= htmlspecialchars($item) ?>">
                        <?php endforeach; ?>
                    <?php else: ?>
                        <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <button type="submit" name="action" value="back" class="btn btn-secondary">修正する</button>
            </form>
            
            <form method="POST" action="thanks.php" style="display: inline;">
                <?php foreach ($formData as $key => $value): ?>
                    <?php if (is_array($value)): ?>
                        <?php foreach ($value as $item): ?>
                            <input type="hidden" name="<?= htmlspecialchars($key) ?>[]" value="<?= htmlspecialchars($item) ?>">
                        <?php endforeach; ?>
                    <?php else: ?>
                        <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary">送信する</button>
            </form>
        </div>
    </div>
</body>
</html> 