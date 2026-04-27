Generate Yii2 views using Bootstrap 5. The main layout (frontend/views/layouts/main.php) must have:
- Left sidebar (260px fixed): logo, navigation links (Inbox, Contacts, Labels, Accounts, Users), current user avatar + name + role badge, logout button
- Top bar: account selector dropdown (if user has multiple accounts), global search input, notification bell
- Main content area with breadcrumb

Views to generate:

site/login.php — clean centered card login form, username + password fields, remember me checkbox

inbox/index.php:
- Split view: left panel = conversation list (scrollable), right panel = conversation detail
- Conversation list item: contact avatar (initials fallback), name, phone, last message preview, time, unread badge, status badge, label chips
- Filter bar above list: tabs for All/Open/Pending/Resolved, label filter dropdown, agent filter dropdown, account filter
- Real-time: auto-refresh conversation list every 5s using fetch() + replaceWith()

inbox/view.php (conversation detail):
- Top bar: contact name, phone, assigned agent dropdown (admin/super_admin can reassign), status buttons (Open/Pending/Resolved), label manager button
- Message area (scrollable, flex-column): inbound messages left-aligned (gray bubble), outbound messages right-aligned (green bubble), timestamps, delivery status icons (✓ sent, ✓✓ delivered, blue ✓✓ read)
- Internal notes displayed differently (yellow background, 📝 icon, not sent to WA)
- Input area: textarea (Enter=newline, Ctrl+Enter=send), send button, attach file button (future), note toggle button (switches to note mode)
- Polling: fetch /inbox/poll?id={conversation_id}&last_id={last_message_id} every 3 seconds, append new messages

user/index.php — GridView with columns: name, email, role badge, status badge, created_by, last_login, actions (edit, toggle status, delete)
user/create.php & user/_form.php — form with username, email, full_name, role select, status select, password (required on create, optional on update)

label/index.php — card grid of labels with color swatch, name, conversation count, edit/delete buttons
label/_form.php — name input, color picker (input type=color), description

account/index.php — list with status badge, phone number, "Test Connection" button (AJAX)
account/_form.php — all Meta credentials fields with help tooltips

All views must check Yii::$app->user->can('permission') before showing action buttons.