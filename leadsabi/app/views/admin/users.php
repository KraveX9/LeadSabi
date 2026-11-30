<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Manage Agents - LEADSABI</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100">
<nav class="bg-gray-900 text-white p-4 flex justify-between items-center"><h1 class="text-xl font-bold">LEADSABI ADMIN</h1><div class="space-x-4"><a href="<?=APP_URL?>/admin">Dashboard</a><a href="<?=APP_URL?>/admin/users">Agents</a><a href="<?=APP_URL?>/admin/subscriptions">Subscriptions</a><a href="<?=APP_URL?>/admin/activities">Logs</a><a href="<?=APP_URL?>/admin/settings">Settings</a><a href="<?=APP_URL?>/logout">Logout</a></div></nav>
<div class="p-6 max-w-7xl mx-auto"><h2 class="text-2xl font-bold mb-4">All Agents</h2>
<div class="bg-white rounded shadow overflow-hidden"><table class="w-full text-left"><thead class="bg-gray-200"><tr><th class="p-3">ID</th><th class="p-3">Business</th><th class="p-3">Phone</th><th class="p-3">Plan</th><th class="p-3">Status</th><th class="p-3">Leads</th><th class="p-3">Actions</th></tr></thead><tbody>
<?php foreach($users as $u): ?><tr class="border-t">
<td class="p-3"><?=$u['id']?></td><td class="p-3"><?=htmlspecialchars($u['business_name'])?></td><td class="p-3"><?=htmlspecialchars($u['phone'])?></td>
<td class="p-3"><span class="px-2 py-1 rounded text-xs bg-gray-200"><?=$u['subscription_status']?></span></td>
<td class="p-3"><?=$u['is_active']?'<span class="text-green-600">Active</span>':'<span class="text-red-600">Banned</span>'?></td>
<td class="p-3 font-bold"><?=$u['lead_count']?></td>
<td class="p-3"><a href="<?=APP_URL?>/admin/editUser?id=<?=$u['id']?>" class="text-blue-600 hover:underline">Manage</a></td>
</tr><?php endforeach; ?></tbody></table></div></div></body></html>
