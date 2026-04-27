<?php

namespace app\controllers;

use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only'  => ['logout'],
                'rules' => [
                    ['actions' => ['logout'], 'allow' => true, 'roles' => ['@']],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            'error' => ['class' => 'yii\web\ErrorAction'],
        ];
    }

    public function actionIndex(): Response
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
        return $this->redirect(['inbox/index']);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['inbox/index']);
        }

        $model = new \yii\base\DynamicModel(['username', 'password', 'rememberMe']);
        $model->addRule(['username', 'password'], 'required')
              ->addRule('rememberMe', 'boolean');
        $model->rememberMe = true;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $user = User::findByUsername($model->username);

            if (!$user || !$user->validatePassword($model->password)) {
                $model->addError('password', 'Incorrect username or password.');
            } elseif ($user->status === User::STATUS_BANNED) {
                $model->addError('username', 'Your account has been banned.');
            } elseif ($user->status === User::STATUS_INACTIVE) {
                $model->addError('username', 'Your account is inactive. Contact your administrator.');
            } else {
                $duration = $model->rememberMe ? 3600 * 24 * 30 : 0;
                Yii::$app->user->login($user, $duration);

                $user->last_login_at = time();
                $user->save(false, ['last_login_at']);

                return $this->redirect(['inbox/index']);
            }
        }

        $this->layout = 'blank';
        return $this->render('login', ['model' => $model]);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->redirect(['site/login']);
    }
}
