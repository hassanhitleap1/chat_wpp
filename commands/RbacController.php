<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\rbac\DbManager;

class RbacController extends Controller
{
    public string $defaultAction = 'init';

    public function actionInit(): int
    {
        /** @var DbManager $auth */
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        // ── Permissions ───────────────────────────────────────────────────────

        $permissions = [
            'users.view'           => 'View users list',
            'users.create'         => 'Create new users',
            'users.update'         => 'Edit users',
            'users.delete'         => 'Delete users',
            'accounts.view'        => 'View WhatsApp accounts',
            'accounts.create'      => 'Create WhatsApp accounts',
            'accounts.update'      => 'Edit WhatsApp accounts',
            'accounts.delete'      => 'Delete WhatsApp accounts',
            'conversations.view'   => 'View conversations',
            'conversations.assign' => 'Assign conversations to agents',
            'conversations.resolve'=> 'Resolve conversations',
            'messages.view'        => 'View messages',
            'messages.send'        => 'Send messages',
            'labels.manage'        => 'Create, edit and delete labels',
            'notes.create'         => 'Create internal notes',
            'notes.delete'         => 'Delete internal notes',
            'reports.view'         => 'View reports',
        ];

        $permObjects = [];
        foreach ($permissions as $name => $description) {
            $p = $auth->createPermission($name);
            $p->description = $description;
            $auth->add($p);
            $permObjects[$name] = $p;
            $this->stdout("  + permission: {$name}\n");
        }

        // ── Roles ─────────────────────────────────────────────────────────────

        // viewer — read-only
        $viewer = $auth->createRole('viewer');
        $viewer->description = 'Read-only access';
        $auth->add($viewer);
        $auth->addChild($viewer, $permObjects['conversations.view']);
        $auth->addChild($viewer, $permObjects['messages.view']);
        $this->stdout("  + role: viewer\n");

        // agent — can send messages and add notes
        $agent = $auth->createRole('agent');
        $agent->description = 'Customer support agent';
        $auth->add($agent);
        $auth->addChild($agent, $viewer);
        $auth->addChild($agent, $permObjects['messages.send']);
        $auth->addChild($agent, $permObjects['conversations.resolve']);
        $auth->addChild($agent, $permObjects['notes.create']);
        $auth->addChild($agent, $permObjects['notes.delete']);
        $this->stdout("  + role: agent\n");

        // admin — manages accounts, labels, users (except create/delete)
        $admin = $auth->createRole('admin');
        $admin->description = 'Team administrator';
        $auth->add($admin);
        $auth->addChild($admin, $agent);
        $auth->addChild($admin, $permObjects['users.view']);
        $auth->addChild($admin, $permObjects['users.update']);
        $auth->addChild($admin, $permObjects['accounts.view']);
        $auth->addChild($admin, $permObjects['accounts.create']);
        $auth->addChild($admin, $permObjects['accounts.update']);
        $auth->addChild($admin, $permObjects['conversations.assign']);
        $auth->addChild($admin, $permObjects['labels.manage']);
        $auth->addChild($admin, $permObjects['reports.view']);
        $this->stdout("  + role: admin\n");

        // super_admin — full access
        $superAdmin = $auth->createRole('super_admin');
        $superAdmin->description = 'Super administrator — full access';
        $auth->add($superAdmin);
        $auth->addChild($superAdmin, $admin);
        $auth->addChild($superAdmin, $permObjects['users.create']);
        $auth->addChild($superAdmin, $permObjects['users.delete']);
        $auth->addChild($superAdmin, $permObjects['accounts.delete']);
        $this->stdout("  + role: super_admin\n");

        // ── Assign superadmin user ────────────────────────────────────────────

        $auth->assign($superAdmin, 1);
        $this->stdout("  ✓ Assigned super_admin role to user #1 (superadmin)\n");

        $this->stdout("\n[OK] RBAC initialized successfully.\n");
        return ExitCode::OK;
    }
}
