<?php

namespace app\controllers;

use app\models\Meetings;
use app\models\Pair;
use app\models\Requests;
use Yii;
use yii\web\Controller;

class MeetingsController extends Controller
{
    public function actionIndex($month = null, $year = null)
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        // Определяем текущий месяц и год
        $currentDate = new \DateTime();
        if ($month && $year) {
            $currentDate->setDate($year, $month, 1);
        }

        $firstDay = (clone $currentDate)->setDate($currentDate->format('Y'), $currentDate->format('m'), 1);
        $lastDay = (clone $firstDay)->modify('last day of this month');

        // Получаем встречи для текущего пользователя
        $meetings = Meetings::find()
            ->where(['or',
                ['mentor_id' => Yii::$app->user->id],
                ['user_id' => Yii::$app->user->id]
            ])
            ->andWhere(['between', 'date', $firstDay->format('Y-m-d'), $lastDay->format('Y-m-d')])
            ->all();

        // Группируем встречи по дате для календаря
        $meetingsByDate = [];
        foreach ($meetings as $meeting) {
            $meetingsByDate[$meeting->date][] = $meeting;
        }

        $model = new Meetings();


        if ($model->load(Yii::$app->request->post())) {
            if (Yii::$app->user->identity->is_mentor) {
                $model->mentor_id = Yii::$app->user->id;
            } else {
                $model->user_id = Yii::$app->user->id;
            }

            if ($model->validate()) {
                if ($model->save()) {
                    $notification = new Requests();
                    $notification->message = Yii::$app->user->identity->first_name . ' ' . Yii::$app->user->identity->last_name . ' приглашает вас на встречу ' . $model->date . ' в ' . $model->time;
                    $notification->sender_id = Yii::$app->user->id;
                    $notification->adopted = 1;
                    if (Yii::$app->user->identity->is_mentor) {
                        $notification->receiver_id = $model->user_id;
                    } else {
                        $notification->receiver_id = $model->mentor_id;
                    }
                    if ($notification->save()) {
                        Yii::$app->session->setFlash('success', 'Встреча создана');
                        return $this->refresh();
                    } else {
                        Yii::$app->session->setFlash('error', 'Ошибка сохранения: ' . print_r($model->errors, true));
                    }
                } else {
                    Yii::$app->session->setFlash('error', 'Ошибка сохранения: ' . print_r($model->errors, true));
                }
            }
        }

        return $this->render('index', [
            'model' => $model,
            'meetings' => $meetings,
            'meetingsByDate' => $meetingsByDate,
            'currentDate' => $currentDate,
            'firstDay' => $firstDay,
            'lastDay' => $lastDay,
        ]);
    }

    public function actionGetByDate($date)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $meetings = Meetings::find()
            ->where(['or',
                ['mentor_id' => Yii::$app->user->id],
                ['user_id' => Yii::$app->user->id]
            ])
            ->andWhere(['date' => $date])
            ->all();

        return array_map(function($meeting) {
            return [
                'title' => $meeting->title,
                'description' => $meeting->description,
                'time' => $meeting->time,
            ];
        }, $meetings);
    }
}