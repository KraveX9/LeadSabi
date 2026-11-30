<?php
class SettingsController {
    public function index(){ if(!isset($_SESSION['user_id'])){header("Location: ".APP_URL."/login");exit;}
        $db=Database::getInstance(); $user=$db->query("SELECT * FROM users WHERE id=?",[$_SESSION['user_id']])->fetch();
        require __DIR__.'/../views/settings/whatsapp.php'; }
    public function save(){ if(!isset($_SESSION['user_id'])){header("Location: ".APP_URL."/login");exit;}
        $db=Database::getInstance();
        $db->query("UPDATE users SET meta_access_token=?, meta_phone_id=?, whatsapp_number=? WHERE id=?",
            [$_POST['meta_access_token'],$_POST['meta_phone_id'],$_POST['agent_whatsapp']??'',$_SESSION['user_id']]);
        $success="Saved. Your bot now uses YOUR credentials only.";
        $user=$db->query("SELECT * FROM users WHERE id=?",[$_SESSION['user_id']])->fetch();
        require __DIR__.'/../views/settings/whatsapp.php'; }
}
