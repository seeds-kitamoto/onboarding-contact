<?php
// Enumを読み込み
require_once __DIR__ . '/../enums/prefectures.php';
require_once __DIR__ . '/../enums/gender.php';
require_once __DIR__ . '/../enums/source.php';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>お問い合わせフォーム</h1>
        
        <?php if (isset($errorMessages) && !empty($errorMessages)): ?>
            <div class="error-messages">
                <ul>
                    <?php foreach ($errorMessages as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <!-- 氏名 -->
            <div class="form-group">
                <label for="name">氏名 <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($formData['name']) ?>" required>
            </div>

            <!-- フリガナ -->
            <div class="form-group">
                <label for="name_kana">フリガナ <span class="required">*</span></label>
                <input type="text" id="name_kana" name="name_kana" value="<?= htmlspecialchars($formData['name_kana']) ?>" required>
                <div class="note">例：ヤマダ タロウ</div>
            </div>

            <!-- メールアドレス -->
            <div class="form-group">
                <label for="email">メールアドレス <span class="required">*</span></label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($formData['email']) ?>" required>
            </div>

            <!-- 性別 -->
            <div class="form-group">
                <label>性別 <span class="required">*</span></label>
                <div class="radio-group">
                    <?= GenderEnum::generateOptions($formData['gender']) ?>
                </div>
            </div>

            <!-- 住所 -->
            <div class="form-group">
                <label>住所 <span class="required">*</span></label>
                <div class="address-group">
                    <div class="form-group">
                        <label for="postal_code">郵便番号 <span class="required">*</span></label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="text" id="postal_code1" name="postal_code1" value="<?= htmlspecialchars($formData['postal_code1'] ?? '') ?>" maxlength="3" style="width: 80px;" required>
                            <span style="font-size: 18px; font-weight: bold;">-</span>
                            <input type="text" id="postal_code2" name="postal_code2" value="<?= htmlspecialchars($formData['postal_code2'] ?? '') ?>" maxlength="4" style="width: 100px;" required>
                        </div>
                        <div class="note">例：123 4567</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="prefecture">都道府県 <span class="required">*</span></label>
                        <select id="prefecture" name="prefecture" required>
                            <?= PrefectureEnum::generateOptions($formData['prefecture']) ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">市区町村 <span class="required">*</span></label>
                        <input type="text" id="city" name="city" value="<?= htmlspecialchars($formData['city']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">それ以外の住所 <span class="required">*</span></label>
                        <input type="text" id="address" name="address" value="<?= htmlspecialchars($formData['address']) ?>" required>
                        <div class="note">例：1-2-3</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="building">建物名・部屋番号</label>
                        <input type="text" id="building" name="building" value="<?= htmlspecialchars($formData['building']) ?>">
                        <div class="note">例：○○マンション101号室</div>
                    </div>
                </div>
            </div>

            <!-- お問い合わせ内容 -->
            <div class="form-group">
                <label for="inquiry">お問い合わせ内容 <span class="required">*</span></label>
                <textarea id="inquiry" name="inquiry" required><?= htmlspecialchars($formData['inquiry']) ?></textarea>
            </div>

            <!-- このフォームを知った経由 -->
            <div class="form-group">
                <label>このフォームを知った経由（複数選択可）</label>
                <div class="checkbox-group">
                    <?= SourceEnum::generateOptions($formData['source']) ?>
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn">確認画面へ</button>
            </div>
        </form>
    </div>
</body>
</html> 