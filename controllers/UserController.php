<?php

namespace app\controllers;

use app\models\ActivityLog;
use app\models\User;
use app\models\search\UserSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class UserController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['users.view']],
                ],
            ],
            'verbs' => [
                'class'   => VerbFilter::class,
                'actions' => [
                    'delete'        => ['POST'],
                    'toggle-status' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel  = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can('users.create')) {
            throw new ForbiddenHttpException('You are not allowed to create users.');
        }

        $model = new User();
        $model->scenario = 'create';

        if ($model->load(Yii::$app->request->post())) {
            $model->created_by = Yii::$app->user->id;
            if ($model->save()) {
                // Assign RBAC role
                $auth = Yii::$app->authManager;
                $role = $auth->getRole($model->role);
                if ($role) {
                    $auth->assign($role, $model->id);
                }
                ActivityLog::log('user.create', "Created user: {$model->username}");
                Yii::$app->session->setFlash('success', "User {$model->username} created successfully.");
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        if (!Yii::$app->user->can('users.update')) {
            throw new ForbiddenHttpException('You are not allowed to edit users.');
        }

        $model = $this->findModel($id);

        // Super admin cannot downgrade their own role
        $currentUser = Yii::$app->user->identity;
        $lockRole = ($currentUser->id === $id && $currentUser->isSuperAdmin());

        if ($model->load(Yii::$app->request->post())) {
            if ($lockRole) {
                $model->role = User::ROLE_SUPER_ADMIN;
            }
            $oldRole = User::findOne($id)->role;

            if ($model->save()) {
                if ($oldRole !== $model->role) {
                    $auth = Yii::$app->authManager;
                    $auth->revokeAll($model->id);
                    $role = $auth->getRole($model->role);
                    if ($role) {
                        $auth->assign($role, $model->id);
                    }
                }
                ActivityLog::log('user.update', "Updated user: {$model->username}");
                Yii::$app->session->setFlash('success', 'User updated successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model, 'lockRole' => $lockRole]);
    }

    public function actionToggleStatus(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->user->can('users.update')) {
            return ['success' => false, 'message' => 'Forbidden'];
        }

        $model = $this->findModel($id);

        if ($model->id === Yii::$app->user->id) {
            return ['success' => false, 'message' => 'Cannot deactivate your own account.'];
        }

        $model->status = $model->status === User::STATUS_ACTIVE ? User::STATUS_INACTIVE : User::STATUS_ACTIVE;
        $model->save(false, ['status']);

        ActivityLog::log('user.toggle_status', "Set user #{$id} status to {$model->status}");

        return ['success' => true, 'status' => $model->status, 'label' => $model->getStatusLabel()];
    }

    public function actionDelete(int $id): Response
    {
        if (!Yii::$app->user->can('users.delete')) {
            throw new ForbiddenHttpException('You are not allowed to delete users.');
        }

        $model = $this->findModel($id);

        if ($model->id === Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'You cannot delete your own account.');
            return $this->redirect(['index']);
        }

        $model->status = User::STATUS_BANNED;
        $model->save(false, ['status']);

        ActivityLog::log('user.delete', "Soft-deleted user: {$model->username}");
        Yii::$app->session->setFlash('success', "User {$model->username} has been deactivated.");

        return $this->redirect(['index']);
    }

    private function findModel(int $id): User
    {
        $model = User::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('User not found.');
        }
        return $model;
    }
}
