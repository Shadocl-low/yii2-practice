<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use frontend\models\SuggestionForm;

class SuggestionController extends Controller
{
    public function actionIndex()
    {
        $model = new SuggestionForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            Yii::$app->session->setFlash('success', 'Ваша пропозиція прийнята!');

            return $this->refresh();
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }
}