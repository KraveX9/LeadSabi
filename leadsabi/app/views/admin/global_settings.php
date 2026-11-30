<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>QR Engine - LEADSABI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-gray-900 text-white p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">LEADSABI <span class="text-yellow-400">ADMIN</span></h1>
        <div class="space-x-4">
            <a href="<?=APP_URL?>/admin">Dashboard</a>
            <a href="<?=APP_URL?>/admin/users">Agents</a>
            <a href="<?=APP_URL?>/admin/subscriptions">Subscriptions</a>
            <a href="<?=APP_URL?>/admin/activities">Logs</a>
            <a href="<?=APP_URL?>/admin/settings">Settings</a>
            <a href="<?=APP_URL?>/logout">Logout</a>
        </div>
    </nav>
    <div class="p-6 max-w-2xl mx-auto">
        <div class="bg-white p-8 rounded-lg shadow text-center">
            <h2 class="text-2xl font-bold mb-2">WhatsApp QR Engine</h2>
            <p class="text-gray-600 mb-6">Scan this code with your spare phone's WhatsApp (Linked Devices).</p>
            
            <div id="status-box" class="mb-4 p-3 rounded bg-gray-200">Connecting to bridge...</div>
            <div id="qr-container" class="flex justify-center mb-4"></div>
            
            <button onclick="checkStatus()" class="bg-gray-900 text-white px-6 py-2 rounded">Refresh Status</button>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        async function checkStatus() {
            try {
                const res = await fetch('http://localhost:3000/status');
                const data = await res.json();
                const box = document.getElementById('status-box');
                const container = document.getElementById('qr-container');
                container.innerHTML = '';
                
                if (data.ready) {
                    box.className = 'mb-4 p-3 rounded bg-green-100 text-green-800';
                    box.innerText = '✅ WhatsApp is Connected! Bot is live.';
                } else if (data.qr) {
                    box.className = 'mb-4 p-3 rounded bg-yellow-100 text-yellow-800';
                    box.innerText = '⏳ Waiting for scan...';
                    new QRCode(container, { text: data.qr, width: 256, height: 256 });
                } else {
                    box.innerText = 'Bridge is starting... wait 10 seconds and refresh.';
                }
            } catch(e) {
                document.getElementById('status-box').innerText = '❌ Bridge not running. Start it via CMD.';
            }
        }
        checkStatus();
    </script>
</body>
</html>