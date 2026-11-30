# LEADSABI - Real Estate Lead Qualification Bot

## LEVEL 9 PROPOSITION
Stop losing N200k commission because you replied late to a hot buyer while chatting with 30 broke time-wasters.

## WhatsApp Cloud API Setup
1. Go to developers.facebook.com > Create App > Business > Add WhatsApp product
2. Get Temporary Access Token, Phone Number ID
3. Set Webhook URL: `http://yourdomain.com/leadsabi/webhooks/whatsapp.php`
4. Verify Token: `leadsabi_verify_123`
5. Subscribe to `messages` field
6. Update `.env` with your credentials

## Test Webhook via CMD
curl -X POST "https://graph.facebook.com/v19.0/YOUR_PHONE_ID/messages" \
-H "Authorization: Bearer YOUR_TOKEN" \
-H "Content-Type: application/json" \
-d '{"messaging_product": "whatsapp", "to": "2348012345678", "type": "text", "text": {"body": "Hello, I need a house"}}'