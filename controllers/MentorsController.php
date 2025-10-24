<?php

namespace app\controllers;

use app\models\Pair;
use app\models\User;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class MentorsController extends Controller
{
    public function actionIndex(){
        if (Yii::$app->request->get('search')){
            $search = Yii::$app->request->get('search');
            $mentors = User::find()->where(['is_mentor' => '1'])->andWhere(['like', 'first_name', $search])->orWhere(['like', 'last_name', $search])->orWhere(['like', 'specialization', $search])->orWhere(['like', 'description', $search])->all();
        }else{
            $mentors = User::find()->where(['is_mentor' => '1'])->all();
        }

        return $this->render('index', ['mentors' => $mentors]);
    }

    public function actionView($id)
    {
        $mentor = User::findOne($id);
        $pair = Pair::find()->where(['mentor_id' => $mentor->id])->andWhere(['user_id' => Yii::$app->user->id])->one();

        return $this->render('view', [
            'mentor' => $mentor,
            'pair' => $pair,
        ]);
    }

    public function actionUpdate($id){
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}