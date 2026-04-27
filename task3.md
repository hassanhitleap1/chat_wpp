Generate Yii2 ActiveRecord models for all tables above. Each model must include:
- rules() with full validation
- attributeLabels()
- relations() using hasOne/hasMany
- behaviors: TimestampBehavior for created_at/updated_at

For User model specifically:
- Implement yii\web\IdentityInterface
- Methods: findIdentity(), findIdentityByAccessToken(), getId(), getAuthKey(), validateAuthKey()
- validatePassword($password) using Yii::$app->security->validatePasswordHash()
- generatePasswordHash($password), generateAuthKey()
- Role helper methods: isSuperAdmin(), isAdmin(), isAgent(), isViewer()
- Scope: active() — returns only status=1 users

For RBAC use Yii2 DbManager (PhpManager is NOT acceptable). Create a migration for RBAC tables (auth_item, auth_item_child, auth_assignment, auth_rule). Define these roles and permissions:

Roles hierarchy:
- super_admin → inherits admin
- admin → inherits agent
- agent → inherits viewer
- viewer (base)

Permissions:
- users.create, users.update, users.delete, users.view (super_admin only for create/delete)
- accounts.create, accounts.update, accounts.delete, accounts.view
- conversations.view, conversations.assign, conversations.resolve
- messages.send, messages.view
- labels.manage (create/edit/delete labels)
- notes.create, notes.delete
- reports.view

Create a RbacController with an init command to seed all roles and permissions via ./yii rbac/init