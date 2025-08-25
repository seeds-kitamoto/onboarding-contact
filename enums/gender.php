<?php
/**
 * 性別Enum
 * LaravelのEnumsに近い役割を果たす
 */
class GenderEnum
{
    /**
     * 性別の選択肢
     */
    public const GENDERS = [
        1 => '男性',
        2 => '女性'
    ];

    /**
     * 性別の選択肢を生成する
     * 
     * @param int $selectedValue 現在選択されている値
     * @return string HTMLのradio要素
     */
    public static function generateOptions($selectedValue = ''): string
    {
        $html = '';
        
        foreach (self::GENDERS as $value => $label) {
            $checked = ($selectedValue == $value) ? 'checked' : '';
            $html .= '<label><input type="radio" name="gender" value="' . $value . '" ' . $checked . ' required>' . htmlspecialchars($label) . '</label>';
        }
        
        return $html;
    }

    /**
     * 性別が有効かチェックする
     * 
     * @param mixed $gender チェックする性別
     * @return bool
     */
    public static function isValid($gender): bool
    {
        return array_key_exists($gender, self::GENDERS);
    }

    /**
     * 性別のラベルを取得
     * 
     * @param mixed $gender 性別の値
     * @return string|null
     */
    public static function getLabel($gender): ?string
    {
        return self::GENDERS[$gender] ?? null;
    }
} 