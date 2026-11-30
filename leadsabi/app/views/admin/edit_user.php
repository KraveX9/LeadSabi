<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Edit Agent - LEADSABI</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100">
<nav class="bg-gray-900 text-white p-4 flex justify-between items-center"><h1 class="text-xl font-bold">LEADSABI ADMIN</h1><div class="space-x-4"><a href="<?=APP_URL?>/admin/users">Back to Agents</a><a href="<?=APP_URL?>/logout">Logout</a></div></nav>
<div class="p-6 max-w-2xl mx-auto"><div class="bg-white p-6 rounded shadow">
<h2 class="text-2xl font-bold mb-4">Manage Agent: <?=htmlspecialchars($user['business_name'])?></h2>
<?php if(isset($success)) echo "<div class='bg-green-100 text-green-700 p-3 rounded mb-4'>$success</div>"; ?>
<form method="POST">
<input type="hidden" name="user_id" value="<?=$user['id']?>">
<label class="block mb-2 font-bold">Business Name</label><input type="text" name="business_name" value="<?=htmlspecialchars($user['business_name'])?>" class="w-full p-2 border rounded mb-4" required>
<label class="block mb-2 font-bold">Subscription Plan</label><select name="plan" class="w-full p-2 border rounded mb-4"><option value="free" <?=$user['subscription_status']=='free'?'selected':''?>>Free</option><option value="trial" <?=$user['subscription_status']=='trial'?'selected':''?>>Trial</option><option value="pro" <?=$user['subscription_status']=='pro'?'selected':''?>>Pro (N5,000/mo)</option></select>
<label class="block mb-2 font-bold">Account Status</label><select name="is_active" class="w-full p-2 border rounded mb-4"><option value="1" <?=$user['is_active']==1?'selected':''?>>Active</option><option value="0" <?=$user['is_active']==0?'selected':''?>>Banned</option></select>
<label class="block mb-2 font-bold">Reset Password (Leave blank to keep current)</label><input type="password" name="new_password" class="w-full p-2 border rounded mb-4" placeholder="Enter new password...">
<button type="submit" class="w-full bg-gray-900 text-white p-3 rounded font-bold">Save Changes</button>
</form></div></div></body></html>
