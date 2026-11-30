<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 LEADSABI BOT DIAGNOSTIC</h1>";
echo "<pre>";
echo "Time: " . date('Y-m-d H:i:s') . "\n";
echo str_repeat("=", 60) . "\n\n";

$allPassed = true;

// TEST 1: Node Bridge is running
echo "TEST 1: Node Bridge (port 3000)\n";
echo str_repeat("-", 40) . "\n";
$bridgeUrl = "http://localhost:3000/status";
$ch = curl_init($bridgeUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($httpCode === 200) {
    echo "✅ Bridge is RUNNING (HTTP $httpCode)\n";
    $data = json_decode($response, true);
    echo "   Ready: " . ($data['ready'] ? 'YES' : 'NO') . "\n";
    if (!$data['ready']) {
        echo "   ⚠️  Bridge says NOT READY - WhatsApp may be disconnected\n";
    }
} else {
    echo "❌ Bridge NOT reachable (HTTP $httpCode)\n";
    echo "   Error: $curlError\n";
    echo "   FIX: Run 'node server.js' in CMD at C:\\xampp\\htdocs\\leadsabi-bridge\n";
    $allPassed = false;
}
echo "\n";

// TEST 2: Database Connection
echo "TEST 2: Database Connection\n";
echo str_repeat("-", 40) . "\n";
try {
    require_once __DIR__ . '/app/config/config.php';
    require_once __DIR__ . '/app/config/database.php';
    $db = Database::getInstance();
    $test = $db->query("SELECT 1 as test")->fetch();
    echo "✅ Database connected\n";
    echo "   Test query result: " . ($test['test'] ?? 'N/A') . "\n";
} catch (Exception $e) {
    echo "❌ Database FAILED: " . $e->getMessage() . "\n";
    $allPassed = false;
}
echo "\n";

// TEST 3: Check webhook_debug.log for recent errors
echo "TEST 3: Webhook Debug Log (last 20 lines)\n";
echo str_repeat("-", 40) . "\n";
$logFile = __DIR__ . '/webhooks/webhook_debug.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $recentLines = array_slice($lines, -20);
    echo implode("", $recentLines);
    
    // Check for errors
    $fullLog = implode("", $lines);
    if (stripos($fullLog, 'ERROR') !== false || stripos($fullLog, 'Exception') !== false) {
        echo "\n⚠️  ERRORS FOUND IN LOG - see above\n";
    } else {
        echo "\n✅ No errors in recent log entries\n";
    }
} else {
    echo "⚠️  Log file not found at: $logFile\n";
    echo "   This means the webhook hasn't been called yet, or path is wrong\n";
}
echo "\n";

// TEST 4: Check if leads table has data
echo "TEST 4: Database - Leads Table\n";
echo str_repeat("-", 40) . "\n";
try {
    $leads = $db->query("SELECT COUNT(*) as count FROM leads")->fetch();
    echo "Total leads: " . $leads['count'] . "\n";
    
    if ($leads['count'] > 0) {
        $latest = $db->query("SELECT * FROM leads ORDER BY id DESC LIMIT 1")->fetch();
        echo "Latest lead:\n";
        echo "  ID: " . $latest['id'] . "\n";
        echo "  Phone: " . $latest['client_phone'] . "\n";
        echo "  Score: " . $latest['score'] . "\n";
        echo "  Status: " . $latest['status'] . "\n";
        echo "  Step: " . ($latest['qualification_step'] ?? 'N/A') . "\n";
    }
} catch (Exception $e) {
    echo "❌ Failed to query leads: " . $e->getMessage() . "\n";
}
echo "\n";

// TEST 5: Check if messages table has data
echo "TEST 5: Database - Messages Table\n";
echo str_repeat("-", 40) . "\n";
try {
    $msgs = $db->query("SELECT COUNT(*) as count FROM messages")->fetch();
    echo "Total messages: " . $msgs['count'] . "\n";
    
    if ($msgs['count'] > 0) {
        $latest = $db->query("SELECT * FROM messages ORDER BY id DESC LIMIT 3")->fetchAll();
        foreach ($latest as $msg) {
            echo "  [" . $msg['sender'] . "] " . substr($msg['message_text'], 0, 50) . "\n";
        }
    }
} catch (Exception $e) {
    echo "❌ Failed to query messages: " . $e->getMessage() . "\n";
}
echo "\n";

// TEST 6: Test sendMessage directly
echo "TEST 6: Test sendMessage (send test message to bridge)\n";
echo str_repeat("-", 40) . "\n";
$testNumber = "2347078064133"; // Your spare number - change if needed
$testMessage = "DIAGNOSTIC TEST - " . date('H:i:s');

require_once __DIR__ . '/app/services/WhatsAppService.php';
$wa = new WhatsAppService();

echo "Sending: '$testMessage' to $testNumber\n";
try {
    $wa->sendMessage($testNumber, $testMessage);
    echo "✅ sendMessage() called without exception\n";
    echo "   Check webhook_debug.log for 'SEND ATTEMPT' result\n";
} catch (Exception $e) {
    echo "❌ sendMessage() threw exception: " . $e->getMessage() . "\n";
    $allPassed = false;
}
echo "\n";

// TEST 7: Test QualificationService directly
echo "TEST 7: Test QualificationService\n";
echo str_repeat("-", 40) . "\n";
try {
    require_once __DIR__ . '/app/services/QualificationService.php';
    $qs = new QualificationService();
    
    // Create a test lead if none exists
    $testLead = $db->query("SELECT id FROM leads WHERE client_phone='DIAGNOSTIC_TEST'")->fetch();
    if (!$testLead) {
        $db->query("INSERT INTO leads (user_id, client_phone, client_name) VALUES (1, 'DIAGNOSTIC_TEST', 'Test')");
        $testLeadId = $db->query("SELECT LAST_INSERT_ID() as id")->fetch()['id'];
        $db->query("INSERT INTO conversations (lead_id, user_id) VALUES (?, 1)", [$testLeadId]);
    } else {
        $testLeadId = $testLead['id'];
    }
    
    echo "Testing with lead ID: $testLeadId\n";
    $result = $qs->processMessage($testLeadId, "Hello");
    echo "AI Response: " . ($result['reply'] ?? 'NO REPLY') . "\n";
    echo "Score: " . ($result['score'] ?? 'N/A') . "\n";
    echo "Status: " . ($result['status'] ?? 'N/A') . "\n";
    
    if (empty($result['reply'])) {
        echo "⚠️  No reply generated - QualificationService may be broken\n";
    } else {
        echo "✅ QualificationService working\n";
    }
} catch (Exception $e) {
    echo "❌ QualificationService FAILED: " . $e->getMessage() . "\n";
    echo "   Stack: " . $e->getTraceAsString() . "\n";
    $allPassed = false;
}
echo "\n";

// TEST 8: Check PHP files exist
echo "TEST 8: Required Files Check\n";
echo str_repeat("-", 40) . "\n";
$requiredFiles = [
    'app/config/config.php',
    'app/config/database.php',
    'app/services/WhatsAppService.php',
    'app/services/QualificationService.php',
    'app/services/ScoringService.php',
    'webhooks/whatsapp.php',
];

foreach ($requiredFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        echo "✅ $file\n";
    } else {
        echo "❌ MISSING: $file\n";
        $allPassed = false;
    }
}
echo "\n";

// FINAL SUMMARY
echo str_repeat("=", 60) . "\n";
echo "SUMMARY\n";
echo str_repeat("=", 60) . "\n";
if ($allPassed) {
    echo "✅ All tests passed - bot should be working\n";
    echo "   If still not responding, check:\n";
    echo "   1. webhook_debug.log for SEND ATTEMPT results\n";
    echo "   2. That you're messaging the CORRECT number\n";
    echo "   3. That the number format matches (234... not 080...)\n";
} else {
    echo "❌ Some tests failed - fix the issues above first\n";
}

echo "\n";
echo "NEXT STEP: Send 'Hello' to your WhatsApp bot, then refresh this page\n";
echo "to see updated logs and message counts.\n";