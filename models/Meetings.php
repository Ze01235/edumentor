<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "meetings".
 *
 * @property int $id
 * @property string $date
 * @property string $time
 * @property int $mentor_id
 * @property int $user_id
 * @property int $status
 * @property string $title
 * @property string|null $description
 */
class Meetings extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'meetings';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        $rules = [
            [['date', 'time', 'title'], 'required'],
            [['date', 'time', 'mentor_id', 'user_id', 'title', 'description'], 'safe'],
            [['mentor_id', 'user_id', 'status'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
        ];
        if (Yii::$app->user->identity->is_mentor) {
            $rules[] = [['user_id'], 'required'];
        } else {
            $rules[] = [['mentor_id'], 'required'];
        }

        return $rules;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'date' => Yii::t('app', 'Дата'),
            'time' => Yii::t('app', 'Время'),
            'mentor_id' => Yii::t('app', 'Наставник'),
            'user_id' => Yii::t('app', 'Ученик'),
            'status' => Yii::t('app', 'Статус'),
            'title' => Yii::t('app', 'Название'),
            'description' => Yii::t('app', 'Описание'),
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getMentor()
    {
        return $this->hasOne(User::class, ['id' => 'mentor_id']);
    }
}
