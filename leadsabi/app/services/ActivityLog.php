<?php
class ActivityLog {
    public static function record($userId, $action, $details = '') {
        try {
            $db = Database::getInstance();
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
            $db->query("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)", 
                [$userId, $action, $details, $ip]);
        } catch (Exception $e) { /* Silent fail so app doesn't break if log fails */ }
    }
}
