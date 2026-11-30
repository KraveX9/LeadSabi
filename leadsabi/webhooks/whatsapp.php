<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__.'/../app/config/config.php';
require_once __DIR__.'/../app/config/database.php';
require_once __DIR__.'/../app/services/WhatsAppService.php';
require_once __DIR__.'/../app/services/QualificationService.php';
require_once __DIR__.'/../app/services/ActivityLog.php';

$logFile = __DIR__ . '/../webhook_debug.log';
$rawInput = file_get_contents('php://input');
file_put_contents($logFile, "\n=== " . date('Y-m-d H:i:s') . " ===\nRAW: $rawInput\n", FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode($rawInput, true);
    
    if (!$payload) {
        file_put_contents($logFile, "ERROR: Invalid JSON\n", FILE_APPEND);
        http_response_code(400);
        echo 'Invalid JSON';
        exit;
    }
    
    $from = $payload['from'] ?? '';
    $text = $payload['body'] ?? '';
    
    file_put_contents($logFile, "FROM: $from | TEXT: $text\n", FILE_APPEND);
    
    if (empty($from) || empty($text)) {
        file_put_contents($logFile, "ERROR: Missing from or text\n", FILE_APPEND);
        http_response_code(200);
        echo 'OK';
        exit;
    }
    
    try {
        $db = Database::getInstance();
        $agentId = 1;
        
        // Check for AGENT_X tag
        if(preg_match('/^AGENT_(\d+)/i', trim($text), $matches)){ 
            $agentId = (int)$matches[1]; 
            $text = "Hello";
        }
        
        $agent = $db->query("SELECT * FROM users WHERE id=?", [$agentId])->fetch();
        if(!$agent){ 
            $agent = $db->query("SELECT * FROM users WHERE is_admin=1 LIMIT 1")->fetch(); 
            $agentId = $agent['id']; 
        }
        
        // Use the full JID (including @lid) as the unique key
        $lead = $db->query("SELECT id FROM leads WHERE client_phone=? AND user_id=?", [$from, $agentId])->fetch();
        if(!$lead){
            file_put_contents($logFile, "Creating new lead for $from\n", FILE_APPEND);
            $db->query("INSERT INTO leads (user_id, client_phone, client_name) VALUES (?, ?, ?)", [$agentId, $from, 'WhatsApp Client']);
            $leadId = $db->query("SELECT LAST_INSERT_ID() id")->fetch()['id'];
            $db->query("INSERT INTO conversations (lead_id, user_id) VALUES (?, ?)", [$leadId, $agentId]);
        } else {
            $leadId = $lead['id'];
            file_put_contents($logFile, "Found existing lead: $leadId\n", FILE_APPEND);
        }
        
        $conv = $db->query("SELECT id FROM conversations WHERE lead_id=? ORDER BY id DESC LIMIT 1", [$leadId])->fetch();
        if($conv) {
            $db->query("INSERT INTO messages (conversation_id, sender, message_text) VALUES (?, 'client', ?)", [$conv['id'], $text]);
        }
        
        file_put_contents($logFile, "Processing with qualification service...\n", FILE_APPEND);
        $res = (new QualificationService())->processMessage($leadId, $text);
        
        file_put_contents($logFile, "AI Response: " . ($res['reply'] ?? 'NO REPLY') . "\n", FILE_APPEND);
        
        $wa = new WhatsAppService();
        
        if ($res['reply']) {
            $success = $wa->sendMessage($from, $res['reply']);
            file_put_contents($logFile, "Send result: " . ($success ? 'SUCCESS' : 'FAILED') . "\n", FILE_APPEND);
        }
        
        http_response_code(200);
        echo 'OK';
    } catch (Exception $e) {
        file_put_contents($logFile, "EXCEPTION: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n", FILE_APPEND);
        http_response_code(500);
        echo 'Error: ' . $e->getMessage();
    }
    exit;
}

http_response_code(405);
echo 'Method not allowed';