<?php
/* ----------------------------------------
 * 必要なファイルを読み込む
 * ---------------------------------------- */
require_once 'private/bootstrap.php';
require_once 'private/database.php';
require_once 'validators/InquiryValidator.php';

// フォームデータの初期化
$formData = [
    'name' => '',
    'name_kana' => '',
    'email' => '',
    'gender' => '',
    'postal_code1' => '',
    'postal_code2' => '',
    'prefecture' => '',
    'city' => '',
    'address' => '',
    'building' => '',
    'inquiry' => '',
    'source' => []
];

// POSTデータがある場合は確認画面
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    
    // 修正ボタンが押された場合は入力画面に戻る
    if (isset($_POST['action']) && $_POST['action'] === 'back') {
        include 'views/input.php';
    } else {
        // バリデーション実行
        $errorMessages = InquiryValidator::validate($formData);
        
        if (!empty($errorMessages)) {
            // エラーがある場合は入力画面に戻る
            include 'views/input.php';
        } else {
            // 確認画面を表示
            include 'views/confirm.php';
        }
    }
} else {
    // 入力画面を表示
    include 'views/input.php';
}
?>

<!-- 描画するHTML -->
