<?php
class DashboardController {
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: " . APP_URL . "/login"); exit; }
        $db = Database::getInstance();
        $userId = $_SESSION['user_id'];
        
        $stats = $db->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'hot' THEN 1 ELSE 0 END) as hot,
            SUM(CASE WHEN status = 'warm' THEN 1 ELSE 0 END) as warm
            FROM leads WHERE user_id = ?", [$userId])->fetch();
            
        $leads = $db->query("SELECT * FROM leads WHERE user_id = ? ORDER BY created_at DESC LIMIT 10", [$userId])->fetchAll();
        
        // LEVEL 9: Money Saved Calculator (Hot leads * 200k avg commission)
        $moneySaved = ($stats['hot'] ?? 0) * 200000;
        
        require __DIR__ . '/../views/dashboard/index.php';
    }
}