<?php
// app/helpers/SentimentAnalyzer.php

namespace App\Helpers;

class SentimentAnalyzer {
    private static $positiveWords = [
        'tốt', 'tuyệt', 'hài lòng', 'nhanh', 'nhiệt tình', 'sạch', 'xuất sắc', 'thân thiện',
        'chuyên nghiệp', 'chu đáo', 'yêu thích', 'ngon', 'đẹp', 'vui vẻ', 'tận tình', 'hiệu quả'
    ];

    private static $negativeWords = [
        'tệ', 'kém', 'tồi', 'thất vọng', 'chậm', 'thái độ', 'bẩn', 'ẩu', 'cáu gắt',
        'khó chịu', 'chờ lâu', 'đắt', 'không tốt', 'yếu', 'sách nhiễu', 'quan liêu'
    ];

    /**
     * Phân tích sắc thái của văn bản tiếng Việt
     * 
     * @param string $text
     * @return string (Positive, Neutral, Negative)
     */
    public static function analyze($text) {
        if (empty($text) || trim($text) === '') {
            return 'Neutral';
        }

        $textLower = mb_strtolower($text, 'UTF-8');
        
        $posCount = 0;
        foreach (self::$positiveWords as $word) {
            if (mb_strpos($textLower, $word) !== false) {
                $posCount++;
            }
        }

        $negCount = 0;
        foreach (self::$negativeWords as $word) {
            if (mb_strpos($textLower, $word) !== false) {
                $negCount++;
            }
        }

        if ($posCount > $negCount) {
            return 'Positive';
        } elseif ($negCount > $posCount) {
            return 'Negative';
        } else {
            return 'Neutral';
        }
    }
}
