<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Admin Dashboard - LEADSABI</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100">
<nav class="bg-gray-900 text-white p-4 flex justify-between items-center"><h1 class="text-xl font-bold">LEADSABI <span class="text-yellow-400">ADMIN PANEL</span></h1><div class="space-x-4"><a href="<?=APP_URL?>/admin">Dashboard</a><a href="<?=APP_URL?>/admin/users">Agents</a><a href="<?=APP_URL?>/admin/subscriptions">Subscriptions</a><a href="<?=APP_URL?>/admin/activities">Logs</a><a href="<?=APP_URL?>/admin/settings">Settings</a><a href="<?=APP_URL?>/logout">Logout</a></div></nav>
<div class="p-6 max-w-7xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Platform Overview</h2>
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500"><h3 class="text-gray-500 text-sm">Total Agents</h3><p class="text-2xl font-bold"><?=$stats['total_agents']?></p></div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-green-500"><h3 class="text-gray-500 text-sm">Pro Agents (MRR)</h3><p class="text-2xl font-bold"><?=$stats['pro_agents']?></p></div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-purple-500"><h3 class="text-gray-500 text-sm">Total Leads</h3><p class="text-2xl font-bold"><?=$stats['total_leads']?></p></div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-yellow-500"><h3 class="text-gray-500 text-sm">Leads Today</h3><p class="text-2xl font-bold"><?=$stats['leads_today']?></p></div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-red-500"><h3 class="text-gray-500 text-sm">🔥 Hot Leads Today</h3><p class="text-2xl font-bold"><?=$stats['hot_today']?></p></div>
    </div>
</div></body></html>
