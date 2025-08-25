<?php
/**
 * 都道府県Enum
 * LaravelのEnumsに近い役割を果たす
 */
class PrefectureEnum
{
    /**
     * 都道府県の選択肢
     */
    public const PREFECTURES = [
        '北海道',
        '青森県',
        '岩手県',
        '宮城県',
        '秋田県',
        '山形県',
        '福島県',
        '茨城県',
        '栃木県',
        '群馬県',
        '埼玉県',
        '千葉県',
        '東京都',
        '神奈川県',
        '新潟県',
        '富山県',
        '石川県',
        '福井県',
        '山梨県',
        '長野県',
        '岐阜県',
        '静岡県',
        '愛知県',
        '三重県',
        '滋賀県',
        '京都府',
        '大阪府',
        '兵庫県',
        '奈良県',
        '和歌山県',
        '鳥取県',
        '島根県',
        '岡山県',
        '広島県',
        '山口県',
        '徳島県',
        '香川県',
        '愛媛県',
        '高知県',
        '福岡県',
        '佐賀県',
        '長崎県',
        '熊本県',
        '大分県',
        '宮崎県',
        '鹿児島県',
        '沖縄県'
    ];

    /**
     * 都道府県の選択肢を生成する
     * 
     * @param string $selectedValue 現在選択されている値
     * @return string HTMLのoption要素
     */
    public static function generateOptions($selectedValue = ''): string
    {
        $html = '<option value="">選択してください</option>';
        
        foreach (self::PREFECTURES as $prefecture) {
            $selected = ($selectedValue === $prefecture) ? 'selected' : '';
            $html .= '<option value="' . htmlspecialchars($prefecture) . '" ' . $selected . '>' . htmlspecialchars($prefecture) . '</option>';
        }
        
        return $html;
    }

    /**
     * 都道府県が有効かチェックする
     * 
     * @param string $prefecture チェックする都道府県
     * @return bool
     */
    public static function isValid($prefecture): bool
    {
        return in_array($prefecture, self::PREFECTURES, true);
    }
} 