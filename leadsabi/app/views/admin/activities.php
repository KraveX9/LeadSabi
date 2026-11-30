<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Activity Logs - LEADSABI</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100">
<nav class="bg-gray-900 text-white p-4 flex justify-between items-center"><h1 class="text-xl font-bold">LEADSABI ADMIN</h1><div class="space-x-4"><a href="<?=APP_URL?>/admin">Dashboard</a><a href="<?=APP_URL?>/admin/users">Agents</a><a href="<?=APP_URL?>/admin/subscriptions">Subscriptions</a><a href="<?=APP_URL?>/admin/activities">Logs</a><a href="<?=APP_URL?>/admin/settings">Settings</a><a href="<?=APP_URL?>/logout">Logout</a></div></nav>
<div class="p-6 max-w-7xl mx-auto"><h2 class="text-2xl font-bold mb-4">Platform Activity Logs (Last 100)</h2>
<div class="bg-white rounded shadow overflow-hidden"><table class="w-full text-left"><thead class="bg-gray-200"><tr><th class="p-3">Time</th><th class="p-3">Agent</th><th class="p-3">Action</th><th class="p-3">Details</th><th class="p-3">IP</th></tr></thead><tbody>
<?php foreach($logs as $l): ?><tr class="border-t">
<td class="p-3 text-sm text-gray-600"><?=$l['created_at']?></td><td class="p-3"><?=htmlspecialchars($l['business_name'] ?? 'System')?></td><td class="p-3 font-bold"><?=$l['action']?></td><td class="p-3 text-sm"><?=$l['details']?></td><td class="p-3 text-xs"><?=$l['ip_address']?></td>
</tr><?php endforeach; ?></tbody></table></div></div></body></html>
