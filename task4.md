Create a WhatsAppService class at common/services/WhatsAppService.php:

Constructor: accepts a WhatsappAccount model instance.

Methods:
- sendTextMessage($to, $body): POST to https://graph.facebook.com/{api_version}/{phone_number_id}/messages with JSON body {messaging_product:'whatsapp', to:$to, type:'text', text:{body:$body}}. Return ['success'=>bool, 'wa_message_id'=>string, 'error'=>string].
- sendTemplateMessage($to, $templateName, $langCode, $components): send template message.
- markAsRead($wa_message_id): send read receipt.
- getMediaUrl($media_id): GET media URL from Meta.
- downloadMedia($media_id): download and store media locally.
- verifyWebhookSignature($payload, $signature, $secret): HMAC-SHA256 verification.

Create a WebhookController at frontend/controllers/WebhookController.php:
- actionIndex(): GET request → verify webhook (hub.mode, hub.verify_token, hub.challenge)
- actionIndex(): POST request → parse incoming webhook payload, handle:
  - messages (text, image, audio, document, location)
  - message status updates (sent, delivered, read, failed)
  - For each incoming message: find or create Contact, find or create Conversation, save Message record, update conversation.last_message_at and unread_count
- Use $this->enableCsrfValidation = false
- Route: /webhook/whatsapp/{account_id}

Create a SendMessageJob at common/jobs/SendMessageJob.php implementing yii\queue\JobInterface:
- Properties: message_id (int)
- execute(): load Message, call WhatsAppService->sendTextMessage(), update message status