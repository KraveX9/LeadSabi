<?php
class AdminController {
    private function requireAdmin() {
        if(!isset($_SESSION['user_id'])){header("Location: ".APP_URL."/login");exit;}
        $db=Database::getInstance();
        $me=$db->query("SELECT is_admin FROM users WHERE id=?",[$_SESSION['user_id']])->fetch();
        if(!$me || !$me['is_admin']){http_response_code(403);echo "403 - Admins Only";exit;}
    }

    public function index(){ // Platform Analytics
        $this->requireAdmin();
        $db=Database::getInstance();
        $stats=$db->query("SELECT 
            (SELECT COUNT(*) FROM users WHERE is_admin=0 AND is_active=1) as total_agents,
            (SELECT COUNT(*) FROM users WHERE subscription_status='pro') as pro_agents,
            (SELECT COUNT(*) FROM leads) as total_leads,
            (SELECT COUNT(*) FROM leads WHERE DATE(created_at) = CURDATE()) as leads_today,
            (SELECT COUNT(*) FROM leads WHERE status='hot' AND DATE(created_at) = CURDATE()) as hot_today
        ")->fetch();
        require __DIR__.'/../views/admin/dashboard.php';
    }

    public function users(){ // List all agents
        $this->requireAdmin();
        $db=Database::getInstance();
        $users=$db->query("SELECT u.*, (SELECT COUNT(*) FROM leads l WHERE l.user_id=u.id) as lead_count FROM users u WHERE u.is_admin=0 ORDER BY u.id DESC")->fetchAll();
        require __DIR__.'/../views/admin/users.php';
    }

    public function editUser(){ // Edit agent, reset password, ban
        $this->requireAdmin();
        $db=Database::getInstance();
        $id = $_GET['id'] ?? $_POST['user_id'] ?? null;
        if(!$id){header("Location: ".APP_URL."/admin/users");exit;}
        
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $sql = "UPDATE users SET business_name=?, subscription_status=?, is_active=? WHERE id=?";
            $params = [$_POST['business_name'], $_POST['plan'], $_POST['is_active'], $id];
            
            if(!empty($_POST['new_password'])){
                $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                $sql = "UPDATE users SET business_name=?, subscription_status=?, is_active=?, password_hash=? WHERE id=?";
                $params = [$_POST['business_name'], $_POST['plan'], $_POST['is_active'], $hash, $id];
                ActivityLog::record($_SESSION['user_id'], 'password_reset', "Reset password for user ID $id");
            }
            $db->query($sql, $params);
            ActivityLog::record($_SESSION['user_id'], 'user_updated', "Updated user ID $id. Plan: {$_POST['plan']}, Active: {$_POST['is_active']}");
            $success = "User updated successfully.";
        }
        $user = $db->query("SELECT * FROM users WHERE id=?",[$id])->fetch();
        require __DIR__.'/../views/admin/edit_user.php';
    }

    public function subscriptions(){
        $this->requireAdmin();
        $db=Database::getInstance();
        $subs=$db->query("SELECT s.*, u.business_name FROM subscriptions s JOIN users u ON s.user_id=u.id ORDER BY s.id DESC")->fetchAll();
        require __DIR__.'/../views/admin/subscriptions.php';
    }

    public function activities(){
        $this->requireAdmin();
        $db=Database::getInstance();
        $logs=$db->query("SELECT l.*, u.business_name FROM activity_logs l LEFT JOIN users u ON l.user_id=u.id ORDER BY l.id DESC LIMIT 100")->fetchAll();
        require __DIR__.'/../views/admin/activities.php';
    }

    public function globalSettings(){
        $this->requireAdmin();
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $env = __DIR__ . '/../../.env';
            $c = file_get_contents($env);
            $c = preg_replace('/WHATSAPP_TOKEN=.*/', 'WHATSAPP_TOKEN=' . $_POST['meta_access_token'], $c);
            $c = preg_replace('/PHONE_NUMBER_ID=.*/', 'PHONE_NUMBER_ID=' . $_POST['meta_phone_id'], $c);
            file_put_contents($env, $c);
            ActivityLog::record($_SESSION['user_id'], 'global_settings', "Updated WhatsApp API keys");
            $success = "Global settings updated.";
        }
        require __DIR__.'/../views/admin/global_settings.php';
    }
}
