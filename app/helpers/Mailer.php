<?php
// app/helpers/Mailer.php

namespace App\Helpers;

class Mailer {
    /**
     * Giả lập gửi email cảnh báo phản hồi tiêu cực
     * 
     * @param string $to
     * @param string $subject
     * @param string $body
     * @return bool
     */
    public static function send($to, $subject, $body) {
        $logDir = dirname(__DIR__) . '/../storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        $logFile = $logDir . '/sent_emails.log';
        $timestamp = date('Y-m-d H:i:s');
        
        $logEntry = "=========================================\n";
        $logEntry .= "TIME: $timestamp\n";
        $logEntry .= "TO: $to\n";
        $logEntry .= "SUBJECT: $subject\n";
        $logEntry .= "BODY:\n$body\n";
        $logEntry .= "=========================================\n\n";
        
        return file_put_contents($logFile, $logEntry, FILE_APPEND) !== false;
    }
}
