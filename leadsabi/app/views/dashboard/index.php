<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - LEADSABI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-green-700 text-white p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">LEADSABI</h1>
        <div class="space-x-4">
            <a href="<?= APP_URL ?>/dashboard" class="hover:underline">Dashboard</a>
            <a href="<?= APP_URL ?>/leads" class="hover:underline">Leads</a>
            <a href="<?= APP_URL ?>/settings" class="hover:underline">Settings</a>
            <a href="<?= APP_URL ?>/logout" class="underline">Logout</a>
        </div>
    </nav>
    <div class="p-6 max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                <h3 class="text-gray-500 text-sm">Total Leads</h3>
                <p class="text-3xl font-bold"><?= $stats['total'] ?? 0 ?></p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-red-500">
                <h3 class="text-gray-500 text-sm">🔥 Hot Leads</h3>
                <p class="text-3xl font-bold"><?= $stats['hot'] ?? 0 ?></p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                <h3 class="text-gray-500 text-sm">💰 Commission Saved</h3>
                <p class="text-3xl font-bold">₦<?= number_format($moneySaved) ?></p>
                <p class="text-xs text-gray-400">Based on ₦200k avg per hot lead</p>
            </div>
        </div>
        
        <h2 class="text-xl font-bold mb-4">Recent Leads</h2>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Budget</th>
                        <th class="p-4">Location</th>
                        <th class="p-4">Score</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($leads)): ?>
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">No leads yet. Connect WhatsApp to start receiving leads!</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach($leads as $lead): ?>
                    <tr class="border-t">
                        <td class="p-4"><?= htmlspecialchars($lead['client_phone']) ?></td>
                        <td class="p-4">₦<?= number_format($lead['budget_min']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($lead['location_interest'] ?? 'N/A') ?></td>
                        <td class="p-4 font-bold <?= $lead['score'] >= 80 ? 'text-red-600' : 'text-gray-600' ?>"><?= $lead['score'] ?></td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs text-white <?= $lead['status'] === 'hot' ? 'bg-red-500' : ($lead['status'] === 'warm' ? 'bg-yellow-500' : 'bg-gray-400') ?>">
                                <?= strtoupper($lead['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
