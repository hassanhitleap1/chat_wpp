<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int    $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string $auth_key
 * @property string $access_token
 * @property string $role
 * @property int    $status
 * @property string $full_name
 * @property string $avatar
 * @property int    $last_login_at
 * @property int    $created_by
 * @property int    $created_at
 * @property int    $updated_at
 */
class User extends ActiveRecord implements IdentityInterface
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE   = 1;
    const STATUS_BANNED   = 2;

    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN       = 'admin';
    const ROLE_AGENT       = 'agent';
    const ROLE_VIEWER      = 'viewer';

    public ?string $password = null;

    public static function tableName(): string
    {
        return '{{%users}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['username', 'email', 'role'], 'required'],
            [['username'], 'string', 'min' => 3, 'max' => 50],
            [['email'], 'email'],
            [['email'], 'string', 'max' => 150],
            [['full_name'], 'string', 'max' => 150],
            [['avatar'], 'string', 'max' => 255],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['role'], 'in', 'range' => [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_AGENT, self::ROLE_VIEWER]],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE, self::STATUS_BANNED]],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['password'], 'string', 'min' => 8],
            [['last_login_at', 'created_by'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'            => 'ID',
            'username'      => 'Username',
            'email'         => 'Email',
            'password'      => 'Password',
            'role'          => 'Role',
            'status'        => 'Status',
            'full_name'     => 'Full Name',
            'avatar'        => 'Avatar',
            'last_login_at' => 'Last Login',
            'created_by'    => 'Created By',
            'created_at'    => 'Created At',
            'updated_at'    => 'Updated At',
        ];
    }

    // ── IdentityInterface ────────────────────────────────────────────────────

    public static function findIdentity($id): ?self
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?self
    {
        return static::findOne(['access_token' => $token, 'status' => self::STATUS_ACTIVE]);
    }

    public function getId(): int
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey(): string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    // ── Finders ──────────────────────────────────────────────────────────────

    public static function findByUsername(string $username): ?self
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    public static function active(): \yii\db\ActiveQuery
    {
        return static::find()->where(['status' => self::STATUS_ACTIVE]);
    }

    // ── Password ─────────────────────────────────────────────────────────────

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePasswordHash($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString(32);
    }

    public function generateAccessToken(): void
    {
        $this->access_token = Yii::$app->security->generateRandomString(40);
    }

    // ── Role helpers ─────────────────────────────────────────────────────────

    public function isSuperAdmin(): bool { return $this->role === self::ROLE_SUPER_ADMIN; }
    public function isAdmin(): bool      { return $this->role === self::ROLE_ADMIN; }
    public function isAgent(): bool      { return $this->role === self::ROLE_AGENT; }
    public function isViewer(): bool     { return $this->role === self::ROLE_VIEWER; }

    public function isAdminOrAbove(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN]);
    }

    public static function getRoleLabels(): array
    {
        return [
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN       => 'Admin',
            self::ROLE_AGENT       => 'Agent',
            self::ROLE_VIEWER      => 'Viewer',
        ];
    }

    public static function getStatusLabels(): array
    {
        return [
            self::STATUS_ACTIVE   => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_BANNED   => 'Banned',
        ];
    }

    public function getRoleLabel(): string
    {
        return self::getRoleLabels()[$this->role] ?? $this->role;
    }

    public function getStatusLabel(): string
    {
        return self::getStatusLabels()[$this->status] ?? $this->status;
    }

    public function getDisplayName(): string
    {
        return $this->full_name ?: $this->username;
    }

    public function getInitials(): string
    {
        $name = $this->getDisplayName();
        $parts = explode(' ', trim($name));
        $initials = strtoupper(substr($parts[0], 0, 1));
        if (count($parts) > 1) {
            $initials .= strtoupper(substr(end($parts), 0, 1));
        }
        return $initials;
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function getCreatedByUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getWhatsappAccounts(): \yii\db\ActiveQuery
    {
        return $this->hasMany(WhatsappAccount::class, ['id' => 'account_id'])
            ->viaTable('{{%user_whatsapp_accounts}}', ['user_id' => 'id']);
    }

    public function getUserWhatsappAccounts(): \yii\db\ActiveQuery
    {
        return $this->hasMany(UserWhatsappAccount::class, ['user_id' => 'id']);
    }

    // ── Lifecycle ────────────────────────────────────────────────────────────

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($insert) {
            $this->generateAuthKey();
        }
        if ($this->password) {
            $this->setPassword($this->password);
        }
        return true;
    }
}
