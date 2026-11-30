<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Subscriptions - LEADSABI</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100">
<nav class="bg-gray-900 text-white p-4 flex justify-between items-center"><h1 class="text-xl font-bold">LEADSABI ADMIN</h1><div class="space-x-4"><a href="<?=APP_URL?>/admin">Dashboard</a><a href="<?=APP_URL?>/admin/users">Agents</a><a href="<?=APP_URL?>/admin/subscriptions">Subscriptions</a><a href="<?=APP_URL?>/admin/activities">Logs</a><a href="<?=APP_URL?>/admin/settings">Settings</a><a href="<?=APP_URL?>/logout">Logout</a></div></nav>
<div class="p-6 max-w-7xl mx-auto"><h2 class="text-2xl font-bold mb-4">Subscription History</h2>
<div class="bg-white rounded shadow overflow-hidden"><table class="w-full text-left"><thead class="bg-gray-200"><tr><th class="p-3">ID</th><th class="p-3">Agent</th><th class="p-3">Plan</th><th class="p-3">Amount</th><th class="p-3">Ref</th><th class="p-3">Date</th></tr></thead><tbody>
<?php if(empty($subs)): ?><tr><td colspan="6" class="p-4 text-center">No subscriptions yet.</td></tr><?php else: foreach($subs as $s): ?><tr class="border-t">
<td class="p-3"><?=$s['id']?></td><td class="p-3"><?=htmlspecialchars($s['business_name'])?></td><td class="p-3"><?=$s['plan']?></td><td class="p-3">N<?=$s['amount']?></td><td class="p-3 text-xs"><?=$s['paystack_reference']?></td><td class="p-3"><?=$s['created_at']?></td>
</tr><?php endforeach; endif; ?></tbody></table></div></div></body></html>
