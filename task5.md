Generate these controllers in frontend/controllers/:

1. SiteController
   - actionLogin(): render login form, authenticate via Yii::$app->user->login(), redirect to inbox
   - actionLogout(): logout and redirect
   - No registration — users created by super_admin only

2. UserController (super_admin + admin only)
   - actionIndex(): list users with search/filter by role and status, DataProvider + GridView
   - actionCreate(): create new user (super_admin only), set created_by = current user id
   - actionUpdate($id): edit user (cannot change own role if super_admin)
   - actionToggleStatus($id): activate/deactivate user (AJAX, return JSON)
   - actionDelete($id): soft delete (set status=2), super_admin only

3. AccountController (super_admin + admin)
   - actionIndex(): list WA accounts
   - actionCreate(): create new account, save Meta credentials
   - actionUpdate($id): edit account
   - actionTestConnection($id): AJAX — call Meta API to verify token, return JSON {success, phone_display_name}
   - actionDelete($id)

4. InboxController (all authenticated users, filtered by role)
   - actionIndex(): list conversations for current user's accessible accounts. Filters: status, label, assigned_to, account_id, search (contact name/phone). Use ActiveDataProvider.
   - actionView($id): show conversation with all messages. Mark messages as read.
   - actionSend($id): POST — receive message body, create Message record (status=pending), push to queue, return JSON {success, message_id, created_at}
   - actionPoll($id): GET — return new messages since last_id param as JSON (for polling)
   - actionAssign($id): POST — assign conversation to agent, AJAX
   - actionUpdateStatus($id): POST — change status open/pending/resolved, AJAX
   - actionAddLabel($id): POST — attach label to conversation, AJAX
   - actionRemoveLabel($id): POST — detach label, AJAX
   - actionAddNote($id): POST — add internal note, AJAX
   - actionDeleteNote($noteId): POST — delete note, AJAX

5. LabelController (admin + super_admin)
   - actionIndex(), actionCreate(), actionUpdate($id), actionDelete($id)

6. ContactController
   - actionIndex(): list contacts with search
   - actionView($id): contact profile + conversation history

All controllers must:
- Use accessControl behavior with role-based rules
- Return JSON for AJAX actions with consistent format {success:bool, data:{}, message:string}
- Log important actions to activity_logs table