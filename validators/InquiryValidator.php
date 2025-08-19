<?php
/**
 * お問い合わせフォームバリデーター
 */

require_once __DIR__ . '/../enums/prefectures.php';
require_once __DIR__ . '/../enums/gender.php';
require_once __DIR__ . '/../enums/source.php';

class InquiryValidator
{
    /**
     * お問い合わせデータをバリデーション
     * 
     * @param array $request リクエストデータ
     * @return array エラーメッセージの配列
     */
    public static function validate(array $request): array
    {
        $errorMessages = [];
        
        // 氏名のバリデーション
        if (empty($request['name'])) {
            $errorMessages[] = '氏名は必須です';
        } elseif (!is_string($request['name'])) {
            $errorMessages[] = '氏名は文字列で入力してください';
        }
        
        // フリガナのバリデーション
        if (empty($request['name_kana'])) {
            $errorMessages[] = 'フリガナは必須です';
        } elseif (!is_string($request['name_kana'])) {
            $errorMessages[] = 'フリガナは文字列で入力してください';
        } 
        
        // メールアドレスのバリデーション
        if (empty($request['email'])) {
            $errorMessages[] = 'メールアドレスは必須です';
        } elseif (!filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
            $errorMessages[] = '正しいメールアドレスを入力してください';
        }
        
        // 性別のバリデーション
        if (empty($request['gender'])) {
            $errorMessages[] = '性別は必須です';
        } elseif (!GenderEnum::isValid($request['gender'])) {
            $errorMessages[] = '正しい性別を選択してください';
        }
        
        // 郵便番号のバリデーション
        if (empty($request['postal_code1']) || empty($request['postal_code2'])) {
            $errorMessages[] = '郵便番号は必須です';
        } elseif (!preg_match('/^\d{3}$/', $request['postal_code1']) || !preg_match('/^\d{4}$/', $request['postal_code2'])) {
            $errorMessages[] = '郵便番号は正しい形式で入力してください（例：123-4567）';
        }
        
        // 都道府県のバリデーション
        if (empty($request['prefecture'])) {
            $errorMessages[] = '都道府県は必須です';
        } elseif (!PrefectureEnum::isValid($request['prefecture'])) {
            $errorMessages[] = '正しい都道府県を選択してください';
        }
        
        // 市区町村のバリデーション
        if (empty($request['city'])) {
            $errorMessages[] = '市区町村は必須です';
        } elseif (!is_string($request['city'])) {
            $errorMessages[] = '市区町村は正しい形式で入力してください';
        }
        
        // 住所のバリデーション
        if (empty($request['address'])) {
            $errorMessages[] = '住所は必須です';
        } elseif (!is_string($request['address'])) {
            $errorMessages[] = '住所は正しい形式で入力してください';
        }
        
        // 建物名・部屋番号のバリデーション（任意）
        if (!empty($request['building'])) {
            if (!is_string($request['building'])) {
                $errorMessages[] = '建物名・部屋番号は正しい形式で入力してください';
            }
        }
        
        // お問い合わせ内容のバリデーション
        if (empty($request['inquiry'])) {
            $errorMessages[] = 'お問い合わせ内容は必須です';
        } elseif (!is_string($request['inquiry'])) {
            $errorMessages[] = 'お問い合わせ内容は正しい形式で入力してください';
        }
        
        // フォームを知ったきっかけのバリデーション（任意）
        if (!empty($request['source'])) {
            if (!is_array($request['source'])) {
                $errorMessages[] = 'フォームを知ったきっかけは正しい形式で選択してください';
            } elseif (!SourceEnum::areValid($request['source'])) {
                $errorMessages[] = '正しいフォームを知ったきっかけを選択してください';
            }
        }
        
        return $errorMessages;
    }
    
} 