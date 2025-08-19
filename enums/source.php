<?php
/**
 * フォームを知ったきっかけEnum
 * LaravelのEnumsに近い役割を果たす
 */
class SourceEnum
{
    /**
     * フォームを知ったきっかけの選択肢
     */
    public const SOURCES = [
        '家族から聞いて',
        '友達から聞いて',
        '新聞',
        'ラジオ',
        'Web'
    ];

    /**
     * フォームを知ったきっかけの選択肢を生成する
     * 
     * @param array $selectedValues 現在選択されている値の配列
     * @return string HTMLのcheckbox要素
     */
    public static function generateOptions($selectedValues = []): string
    {
        $html = '';
        
        foreach (self::SOURCES as $source) {
            $checked = in_array($source, $selectedValues) ? 'checked' : '';
            $html .= '<label><input type="checkbox" name="source[]" value="' . htmlspecialchars($source) . '" ' . $checked . '>' . htmlspecialchars($source) . '</label>';
        }
        
        return $html;
    }

    /**
     * フォームを知ったきっかけが有効かチェックする
     * 
     * @param string $source チェックするきっかけ
     * @return bool
     */
    public static function isValid($source): bool
    {
        return in_array($source, self::SOURCES, true);
    }

    /**
     * 選択された値の配列が有効かチェックする
     * 
     * @param array $sources チェックするきっかけの配列
     * @return bool
     */
    public static function areValid(array $sources): bool
    {
        foreach ($sources as $source) {
            if (!self::isValid($source)) {
                return false;
            }
        }
        return true;
    }
} 