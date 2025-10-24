<?php

namespace app\controllers;

use app\models\Pair;
use app\models\Requests;
use Yii;
use yii\web\Controller;

class NotificationsController extends Controller
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        if (Yii::$app->user->identity->is_mentor == 1) {
            $notifications = Requests::find()
                ->where(['receiver_id' => Yii::$app->user->id])
                ->andWhere(['read' => 0])
                ->all();
        } else {
            $notifications = Requests::find()
                ->where(['sender_id' => Yii::$app->user->id])
                ->orWhere(['receiver_id' => Yii::$app->user->id])
                ->andWhere(['adopted' => 1])
                ->all();
        }


        return $this->render('index', [
            'notifications' => $notifications,
        ]);
    }

    public function actionProcess()
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        if (Yii::$app->user->identity->is_mentor == 1) {
            $request = Yii::$app->request;
            $id = $request->post('id');
            $value = $request->post('value');

            $notification = Requests::findOne($id);

            if ($notification && $notification->receiver_id == Yii::$app->user->id) {
                $notification->read = 1;
                $notification->adopted = (bool)$value;
                $notification->save();
                if ($notification->adopted == 1 && $notification->read = 1) {
                    $notification->message = Yii::$app->user->identity->first_name . ' ' . Yii::$app->user->identity->last_name . ' принял ваш запрос';
                    if ($notification->save()) {
                        $pair = new Pair();
                        $pair->mentor_id = Yii::$app->user->identity->id;
                        $pair->user_id = $notification->sender_id;
                        if ($pair->save()){
                            Yii::$app->session->setFlash('success', 'Вы приняли запрос');
                        }
                    }
                } elseif ($notification->adopted == 0 && $notification->read = 1) {
                    $notification->message = Yii::$app->user->identity->first_name . ' ' . Yii::$app->user->identity->last_name . ' отклонил ваш запрос';
                    if ($notification->save()) {
                        Yii::$app->session->setFlash('error', 'Вы отклонили запрос');
                    }
                } else {
                    Yii::$app->session->setFlash('error', 'Ошибка сохранения');
                }
            } else {
                Yii::$app->session->setFlash('error', 'Уведомление не найдено');
            }
        }

        return $this->redirect(['index']);
    }
}