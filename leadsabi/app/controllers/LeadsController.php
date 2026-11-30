<?php
class LeadsController {
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: " . APP_URL . "/login"); exit; }
        $db = Database::getInstance();
        $filter = $_GET['status'] ?? 'all';
        $search = $_GET['search'] ?? '';
        $sql = "SELECT * FROM leads WHERE user_id = ?";
        $params = [$_SESSION['user_id']];
        if ($filter !== 'all') { $sql .= " AND status = ?"; $params[] = $filter; }
        if (!empty($search)) { $sql .= " AND (client_phone LIKE ? OR client_name LIKE ?)"; $params[]="%$search%"; $params[]="%$search%"; }
        $sql .= " ORDER BY created_at DESC";
        $leads = $db->query($sql, $params)->fetchAll();
        require __DIR__ . '/../views/leads/list.php';
    }
}
