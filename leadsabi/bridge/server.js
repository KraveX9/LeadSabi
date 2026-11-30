const { default: makeWASocket, useMultiFileAuthState } = require("@whiskeysockets/baileys");
const qrcode = require('qrcode-terminal');

async function main() {
    const { state, saveCreds } = await useMultiFileAuthState("./auth_info_baileys");
    const sock = makeWASocket({ auth: state });

    sock.ev.on('connection.update', ({ qr, connection }) => {
        if (qr) {
            console.log('\n=== SCAN QR CODE ===');
            qrcode.generate(qr, { small: true });
            console.log('====================\n');
        }
        if (connection === 'open') console.log('✅ Connected!');
        if (connection === 'close') console.log('❌ Disconnected');
    });

    sock.ev.on('creds.update', saveCreds);

    sock.ev.on('messages.upsert', async ({ messages }) => {
        const msg = messages[0];
        if (!msg.message || msg.key.fromMe) return;
        console.log('📩 Message:', msg.message.conversation || msg.message.extendedTextMessage?.text);
    });
}

main().catch(console.error);
