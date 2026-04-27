<?php

namespace app\controllers;

use app\models\Contact;
use app\models\search\ContactSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ContactController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['conversations.view']],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel  = new ContactSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id): string
    {
        $contact = Contact::findOne($id);
        if (!$contact) {
            throw new NotFoundHttpException('Contact not found.');
        }

        $conversations = $contact->getConversations()
            ->with(['account', 'lastMessage'])
            ->orderBy(['last_message_at' => SORT_DESC])
            ->all();

        return $this->render('view', [
            'contact'       => $contact,
            'conversations' => $conversations,
        ]);
    }
}
