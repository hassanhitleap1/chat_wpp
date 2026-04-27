# WhatsApp CRM — Project Task Board

> **Stack:** Yii2 Basic · PHP 8.1 · MySQL 8.0 · Bootstrap 5 · Meta Cloud API v19.0
> **Last updated:** 2026-04-27

---

## Phase 0 — Environment Setup

- [x] Create project directory & initialize Git
- [x] Write `composer.json` with all required packages
- [x] Run `composer install`
- [x] Copy `.env.example` → `.env` and fill in DB credentials
- [x] Configure `config/db.php` from environment variables
- [x] Configure `config/web.php` (RBAC, Queue, URL Manager)
- [x] Configure `config/console.php`
- [x] Point web server document root → `web/`
- [x] Set `web/index.php` cookie validation key
- [x] Create `runtime/` and `web/assets/` with write permissions

---

## Phase 1 — Database Migrations

- [x] `m231201_000001` — Create `users` table + seed superadmin
- [x] `m231201_000002` — Create `whatsapp_accounts` table
- [x] `m231201_000003` — Create `labels` table + seed 5 default labels
- [x] `m231201_000004` — Create `contacts` table
- [x] `m231201_000005` — Create `conversations` table
- [x] `m231201_000006` — Create `conversation_labels` pivot table
- [x] `m231201_000007` — Create `messages` table (indexes on conversation+time, wa_message_id)
- [x] `m231201_000008` — Create `conversation_notes` table
- [x] `m231201_000009` — Create `user_whatsapp_accounts` pivot table
- [x] `m231201_000010` — Create `activity_logs` table
- [x] `m231201_000011` — Create RBAC tables (auth_item, auth_item_child, auth_assignment, auth_rule)
- [x] Run `php yii migrate` and verify all tables

---

## Phase 2 — RBAC Setup

- [x] Create `commands/RbacController.php` with `actionInit`
- [x] Define permissions: users.*, accounts.*, conversations.*, messages.*, labels.manage, notes.*, reports.view
- [x] Define roles: viewer → agent → admin → super_admin (inheritance chain)
- [x] Run `php yii rbac/init`
- [x] Verify roles via `Yii::$app->authManager->getRoles()`

---

## Phase 3 — Models

- [x] `User` model (IdentityInterface, RBAC helpers, password methods)
- [x] `WhatsappAccount` model
- [x] `Label` model
- [x] `Contact` model
- [x] `Conversation` model
- [x] `ConversationLabel` pivot model
- [x] `Message` model
- [x] `ConversationNote` model
- [x] `UserWhatsappAccount` pivot model
- [x] `ActivityLog` model
- [x] `search/UserSearch` model
- [x] `search/ConversationSearch` model
- [x] `search/ContactSearch` model

---

## Phase 4 — WhatsApp Meta API Integration

- [x] `services/WhatsAppService.php`
  - [x] `sendTextMessage($to, $body)`
  - [x] `sendTemplateMessage($to, $templateName, $langCode, $components)`
  - [x] `markAsRead($wa_message_id)`
  - [x] `getMediaUrl($media_id)`
  - [x] `downloadMedia($media_id)`
  - [x] `verifyWebhookSignature($payload, $signature, $secret)`
- [x] `jobs/SendMessageJob.php` (queue job for async sending)
- [x] `controllers/WebhookController.php`
  - [x] GET: verify webhook token (hub.challenge)
  - [x] POST: parse inbound messages, status updates
  - [x] Auto-create Contact + Conversation on new inbound message
  - [x] Disable CSRF validation
- [x] Register webhook URL in Meta App dashboard:
      `https://yourdomain.com/webhook/whatsapp/{account_id}`
- [ ] Test webhook delivery with Meta Webhook Tester
- [ ] Verify HMAC-SHA256 signature on every POST

---

## Phase 5 — Controllers

- [x] `SiteController` (login, logout, error)
- [x] `UserController` (index, create, update, toggleStatus, delete)
- [x] `AccountController` (index, create, update, testConnection, delete)
- [x] `InboxController` (index, view, send, poll, assign, updateStatus, addLabel, removeLabel, addNote, deleteNote)
- [x] `LabelController` (index, create, update, delete)
- [x] `ContactController` (index, view)
- [x] All controllers: accessControl behavior, AJAX JSON responses, activity logging

---

## Phase 6 — Views & UI

- [x] `views/layouts/main.php` — dark sidebar + topbar layout
- [x] `views/site/login.php` — centered card login
- [x] `views/inbox/index.php` — split conversation list + detail panel
- [x] `views/inbox/view.php` — full chat view with polling
- [x] `views/inbox/_conversation_list.php` — partial for AJAX refresh
- [x] `views/user/index.php` — GridView with role/status badges
- [x] `views/user/create.php` + `update.php` + `_form.php`
- [x] `views/label/index.php` — card grid with color swatches
- [x] `views/label/create.php` + `update.php` + `_form.php`
- [x] `views/account/index.php` — list with "Test Connection" AJAX
- [x] `views/account/create.php` + `update.php` + `_form.php`
- [x] `views/contact/index.php` + `view.php`
- [x] `web/css/app.css` — custom styles (chat bubbles, sidebar, badges)
- [x] `web/js/app.js` — polling, AJAX send, label manager

---

## Phase 7 — Queue Worker

- [x] Configure `yii\queue\db\Queue` in `config/web.php`
- [x] Create queue table migration (bundled in `yii2-queue`)
- [x] Run `php yii queue/migrate`
- [x] Write `supervisor/queue-worker.conf`
- [ ] Install Supervisor on server: `sudo apt install supervisor`
- [ ] Copy conf to `/etc/supervisor/conf.d/` and reload
- [ ] Verify worker: `supervisorctl status whatsapp-crm-queue`

---

## Phase 8 — Security Hardening

- [ ] Enable HTTPS (Let's Encrypt / Nginx SSL)
- [ ] Set `YII_DEBUG=false` and `YII_ENV=prod` in production
- [ ] Rotate `cookieValidationKey` (never use default)
- [ ] Store `access_token` encrypted at rest (consider `defuse/php-encryption`)
- [ ] Rate-limit webhook endpoint (nginx `limit_req`)
- [ ] Add Content-Security-Policy headers
- [ ] Review RBAC: confirm viewer cannot call send/assign actions
- [ ] Input sanitization audit on all form fields

---

## Phase 9 — Testing

- [ ] Unit test: `WhatsAppService::verifyWebhookSignature`
- [ ] Unit test: `User::validatePassword`
- [ ] Functional test: login flow
- [ ] Functional test: send message → queue → status update
- [ ] Functional test: inbound webhook → contact + conversation created
- [ ] Functional test: RBAC — agent cannot access UserController
- [ ] Load test: 100 concurrent conversations with polling (3s interval)

---

## Phase 10 — Deployment

- [ ] Set up Nginx virtual host (see README)
- [ ] Configure PHP-FPM 8.1 pool
- [ ] Run `composer install --no-dev --optimize-autoloader`
- [ ] Run all migrations in production
- [ ] Run `php yii rbac/init` in production
- [ ] Start queue worker via Supervisor
- [ ] Configure Meta App webhooks (production URL)
- [ ] Set up cron for log rotation / cleanup old activity_logs
- [ ] Monitor error logs: `runtime/logs/app.log`

---

## Backlog / Future Features

- [ ] File/media upload support in conversations
- [ ] WhatsApp template message sender (broadcast)
- [ ] Reports & analytics dashboard (message volume, response time)
- [ ] Agent performance dashboard
- [ ] Email notifications when conversation assigned
- [ ] Mobile-responsive inbox view
- [ ] Dark mode toggle
- [ ] Bulk conversation actions (assign, archive, label)
- [ ] Contact import from CSV
- [ ] REST API for external integrations
- [ ] Two-factor authentication for admins
- [ ] Audit log viewer in UI

---

## Known Issues / Bugs

| # | Description | Priority | Status |
|---|-------------|----------|--------|
| 1 | Queue mutex may deadlock on high concurrency | High | Open |
| 2 | Media download needs chunked streaming for large files | Medium | Open |
| 3 | Polling creates N×3s requests per open tab | Low | Backlog |

---

## Quick Commands Reference

```bash
# Install dependencies
composer install

# Run migrations
php yii migrate

# Seed RBAC
php yii rbac/init

# Start queue worker (development)
php yii queue/listen --verbose

# Start queue worker (production — use supervisor instead)
php yii queue/run

# Clear cache
php yii cache/flush-all

# Check queue status
php yii queue/info
```
