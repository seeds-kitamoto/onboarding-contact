<?php
/**
 * お問い合わせメール送信サービス
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../enums/gender.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class InquiryMailService
{
    /**
     * お問い合わせフォームからのメール送信専用ロジックを担当
     *
     * @param string $to 送信先メールアドレス
     * @param array $formData フォームデータ
     * @return bool
     */
    public static function send(string $to, array $formData): bool
    {
        $subject = '【お問い合わせ受付】内容のご確認';
        
        $body = "以下の内容でお問い合わせを受け付けました。\n\n";
        $body .= "-----------------------------\n";
        $body .= "■ 氏名: " . $formData['name'] . "\n";
        $body .= "■ フリガナ: " . $formData['name_kana'] . "\n";
        $body .= "■ メールアドレス: " . $formData['email'] . "\n";
        // 性別のラベルを取得
        $genderLabel = GenderEnum::getLabel($formData['gender']) ?? $formData['gender'];
        $body .= "■ 性別: " . $genderLabel . "\n";
        $body .= "■ 郵便番号: " . $formData['postal_code1'] . '-' . $formData['postal_code2'] . "\n";
        $body .= "■ 都道府県: " . $formData['prefecture'] . "\n";
        $body .= "■ 市区町村: " . $formData['city'] . "\n";
        $body .= "■ それ以外の住所: " . $formData['address'] . "\n";
        $body .= "■ 建物名・部屋番号: " . $formData['building'] . "\n";
        $body .= "■ お問い合わせ内容: \n" . $formData['inquiry'] . "\n";
        $body .= "■ このフォームを知った経由: " . (is_array($formData['source']) ? implode(', ', $formData['source']) : $formData['source']) . "\n";
        $body .= "-----------------------------\n";
        $body .= "\n本メールは自動送信です。\n";

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'mailhog';
        $mail->Port = 1025;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('noreply@example.com');
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body = $body;
        return $mail->send();

        // 本番環境用のメール送信（必要に応じてコメントアウトを外す）
        /*
        $headers = "From: noreply@example.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // mb_send_mailの日本語設定
        mb_language('Japanese');
        mb_internal_encoding('UTF-8');
        
        return mb_send_mail($to, $subject, $body, $headers);
        */
    }
} 