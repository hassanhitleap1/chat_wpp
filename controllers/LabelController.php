<?php

namespace app\controllers;

use app\models\ActivityLog;
use app\models\Label;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LabelController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['labels.manage']],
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
        $labels = Label::find()->orderBy(['name' => SORT_ASC])->all();
        return $this->render('index', ['labels' => $labels]);
    }

    public function actionCreate()
    {
        $model = new Label();

        if ($model->load(Yii::$app->request->post())) {
            $model->created_by = Yii::$app->user->id;
            if ($model->save()) {
                ActivityLog::log('label.create', "Created label: {$model->name}");
                Yii::$app->session->setFlash('success', "Label '{$model->name}' created.");
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            ActivityLog::log('label.update', "Updated label: {$model->name}");
            Yii::$app->session->setFlash('success', 'Label updated.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $name  = $model->name;
        $model->delete();

        ActivityLog::log('label.delete', "Deleted label: {$name}");
        Yii::$app->session->setFlash('success', "Label '{$name}' deleted.");

        return $this->redirect(['index']);
    }

    private function findModel(int $id): Label
    {
        $model = Label::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Label not found.');
        }
        return $model;
    }
}
