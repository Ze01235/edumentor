<?php

namespace app\controllers;

use app\models\Requests;
use app\models\User;
use Yii;
use yii\web\Controller;

/**
 * RequestsController implements the CRUD actions for Requests model.
 */
class RequestsController extends Controller
{
    public function actionIndex($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
        if ($id) {
            $user = User::find()->where(['id' => Yii::$app->user->identity->id])->one();
            $request = new Requests();
            $request->receiver_id = $id;
            $request->sender_id = Yii::$app->user->identity->id;
            $request->message = $user->first_name . ' ' . $user->last_name . ' отправил заявку на обучение у вас';
            if ($request->save()) {
                $this->redirect(['mentors/view', 'id' => $id]);
                Yii::$app->session->setFlash('success', "Заявка отправлена");
            }
        } else {
            $this->redirect(['mentors/index']);
            Yii::$app->session->setFlash('error', "Заявка не отправлена");

        }
        return false;
    }
}
