<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - LEADSABI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h1 class="text-2xl font-bold mb-6 text-center text-green-700">Join LEADSABI</h1>
        <form method="POST" action="<?= APP_URL ?>/register">
            <input type="text" name="full_name" placeholder="Full Name" class="w-full p-2 border rounded mb-3" required>
            <input type="text" name="business_name" placeholder="Business Name" class="w-full p-2 border rounded mb-3" required>
            <input type="text" name="phone" placeholder="Phone (e.g 08012345678)" class="w-full p-2 border rounded mb-3" required>
            <input type="email" name="email" placeholder="Email" class="w-full p-2 border rounded mb-3" required>
            <input type="password" name="password" placeholder="Password" class="w-full p-2 border rounded mb-4" required>
            <button type="submit" class="w-full bg-green-600 text-white p-2 rounded hover:bg-green-700">Create Account</button>
        </form>
    </div>
</body>
</html>