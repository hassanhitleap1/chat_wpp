<?php

namespace app\controllers;

use app\models\ActivityLog;
use app\models\WhatsappAccount;
use app\services\WhatsAppService;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class AccountController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['accounts.view']],
                ],
            ],
            'verbs' => [
                'class'   => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $accounts = WhatsappAccount::find()->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('index', ['accounts' => $accounts]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can('accounts.create')) {
            throw new ForbiddenHttpException();
        }

        $model = new WhatsappAccount();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->created_by = Yii::$app->user->id;
            if ($model->save()) {
                ActivityLog::log('account.create', "Created WA account: {$model->name}", null, $model->id);
                Yii::$app->session->setFlash('success', "Account '{$model->name}' created.");
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        if (!Yii::$app->user->can('accounts.update')) {
            throw new ForbiddenHttpException();
        }

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            ActivityLog::log('account.update', "Updated WA account: {$model->name}", null, $model->id);
            Yii::$app->session->setFlash('success', 'Account updated.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionTestConnection(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = $this->findModel($id);

        $url = "https://graph.facebook.com/{$model->api_version}/{$model->phone_number_id}?fields=display_phone_number,verified_name";
        $ch  = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ["Authorization: Bearer {$model->access_token}"],
            CURLOPT_TIMEOUT        => 10,
        ]);
        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (isset($response['display_phone_number'])) {
            $model->is_verified = 1;
            $model->save(false, ['is_verified']);
            return [
                'success'            => true,
                'phone_display_name' => $response['verified_name'] ?? '',
                'phone_number'       => $response['display_phone_number'],
            ];
        }

        return [
            'success' => false,
            'error'   => $response['error']['message'] ?? 'Connection failed.',
        ];
    }

    public function actionDelete(int $id): Response
    {
        if (!Yii::$app->user->can('accounts.delete')) {
            throw new ForbiddenHttpException();
        }

        $model = $this->findModel($id);
        $name  = $model->name;
        $model->delete();

        ActivityLog::log('account.delete', "Deleted WA account: {$name}");
        Yii::$app->session->setFlash('success', "Account '{$name}' deleted.");

        return $this->redirect(['index']);
    }

    private function findModel(int $id): WhatsappAccount
    {
        $model = WhatsappAccount::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Account not found.');
        }
        return $model;
    }
}
