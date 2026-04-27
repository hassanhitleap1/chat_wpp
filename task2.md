Generate all Yii2 migrations in order. Each migration must extend yii\db\Migration and use safeUp()/safeDown(). Use $this->createTable(), $this->addForeignKey(), $this->createIndex(). All timestamps as integer (Unix). All tables use InnoDB engine and utf8mb4_unicode_ci charset.

Tables to create:

1. users
   - id (PK), username (unique), email (unique), password_hash, auth_key, access_token
   - role: ENUM('super_admin','admin','agent','viewer') NOT NULL DEFAULT 'agent'
   - status: tinyint (1=active, 0=inactive, 2=banned)
   - full_name, avatar (varchar 255, nullable)
   - last_login_at (int nullable), created_by (int FK→users.id nullable)
   - created_at, updated_at (int not null)
   - Seed: one super_admin user (username='superadmin', email='admin@example.com', password='Admin@123')

2. whatsapp_accounts
   - id (PK), name, phone_number (unique), phone_number_id (Meta), waba_id
   - app_id, app_secret, access_token (text), verify_token, webhook_secret
   - api_version varchar(10) DEFAULT 'v19.0'
   - status tinyint (1=active, 0=inactive), is_verified tinyint DEFAULT 0
   - created_by (FK→users), created_at, updated_at

3. labels
   - id (PK), name varchar(100), color varchar(7) DEFAULT '#25D366'
   - description varchar(255) nullable
   - account_id (FK→whatsapp_accounts nullable — null means global)
   - created_by (FK→users), created_at, updated_at
   - Seed: New(#3B82F6), VIP(#F59E0B), Support(#EF4444), Sales(#8B5CF6), Follow-up(#F97316)

4. contacts
   - id (PK), phone_number (varchar 30, unique), display_name, avatar
   - account_id (FK→whatsapp_accounts)
   - wa_id varchar(50) (WhatsApp contact ID)
   - is_blocked tinyint DEFAULT 0
   - last_seen_at int nullable
   - metadata json nullable (extra profile data)
   - created_at, updated_at

5. conversations
   - id (PK), account_id (FK→whatsapp_accounts), contact_id (FK→contacts)
   - assigned_to (FK→users nullable — agent assigned)
   - status ENUM('open','pending','resolved','snoozed') DEFAULT 'open'
   - last_message_at int nullable
   - unread_count int DEFAULT 0
   - is_archived tinyint DEFAULT 0
   - created_at, updated_at
   - UNIQUE KEY (account_id, contact_id)

6. conversation_labels (pivot)
   - id (PK), conversation_id (FK→conversations), label_id (FK→labels)
   - added_by (FK→users), created_at
   - UNIQUE KEY (conversation_id, label_id)

7. messages
   - id (PK), conversation_id (FK→conversations), account_id (FK→whatsapp_accounts)
   - wa_message_id varchar(100) unique nullable (Meta message ID)
   - direction ENUM('inbound','outbound') NOT NULL
   - type ENUM('text','image','audio','video','document','location','template','sticker','reaction','unknown') DEFAULT 'text'
   - body text nullable (message content)
   - media_url varchar(500) nullable
   - media_mime_type varchar(100) nullable
   - media_size int nullable
   - status ENUM('pending','sent','delivered','read','failed') DEFAULT 'pending'
   - error_message text nullable
   - sent_by (FK→users nullable — null if inbound)
   - metadata json nullable
   - created_at, updated_at
   - INDEX on (conversation_id, created_at), INDEX on wa_message_id

8. conversation_notes
   - id (PK), conversation_id (FK→conversations)
   - author_id (FK→users), body text NOT NULL
   - is_pinned tinyint DEFAULT 0
   - created_at, updated_at

9. user_whatsapp_accounts (pivot — which agents can access which accounts)
   - id (PK), user_id (FK→users), account_id (FK→whatsapp_accounts)
   - can_send tinyint DEFAULT 1
   - UNIQUE KEY (user_id, account_id)

10. activity_logs
    - id (PK), user_id (FK→users nullable), conversation_id (FK nullable)
    - account_id (FK nullable), action varchar(100), description text
    - ip_address varchar(45), user_agent varchar(500)
    - created_at int