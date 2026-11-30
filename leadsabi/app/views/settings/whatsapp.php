<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Settings - LEADSABI</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50"><nav class="bg-green-700 text-white p-4 flex justify-between items-center"><h1 class="text-xl font-bold">LEADSABI</h1><div class="space-x-4"><a href="<?=APP_URL?>/dashboard">Dashboard</a><a href="<?=APP_URL?>/leads">Leads</a><a href="<?=APP_URL?>/settings">Settings</a><a href="<?=APP_URL?>/logout">Logout</a></div></nav>
<div class="p-6 max-w-2xl mx-auto"><div class="bg-white p-8 rounded-lg shadow"><h2 class="text-2xl font-bold mb-6">Connect WhatsApp Cloud API</h2>
<?php if(isset($success)) echo "<div class='bg-green-100 text-green-700 p-3 rounded mb-4'>$success</div>"; ?>
<form method="POST" action="<?=APP_URL?>/settings/save">
<label class="block mb-2 font-bold">Meta Access Token</label><input type="text" name="meta_access_token" value="<?=htmlspecialchars($user['meta_access_token']??'')?>" class="w-full p-2 border rounded mb-4" required>
<label class="block mb-2 font-bold">Phone Number ID</label><input type="text" name="meta_phone_id" value="<?=htmlspecialchars($user['meta_phone_id']??'')?>" class="w-full p-2 border rounded mb-4" required>
<label class="block mb-2 font-bold">Verify Token</label><input type="text" name="verify_token" value="<?=htmlspecialchars(VERIFY_TOKEN)?>" class="w-full p-2 border rounded mb-4" required>
<button type="submit" class="w-full bg-green-600 text-white p-3 rounded font-bold">Save & Connect</button></form>
<div class="mt-8 p-4 bg-blue-50 rounded border border-blue-200"><h3 class="font-bold text-blue-800">Your Webhook URL (for Meta):</h3><p class="text-sm text-blue-700 break-all mt-1">http://localhost/leadsabi/webhooks/whatsapp.php</p><p class="text-xs text-gray-500 mt-2">For live testing you must expose this with Ngrok.</p></div></div></div></body></html>
