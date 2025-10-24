<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $password
 * @property string|null $image
 * @property string|null $description
 * @property int $is_mentor
 * @property string|null $specialization
 */
class User extends ActiveRecord implements \yii\web\IdentityInterface
{
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name', 'last_name', 'email', 'password', 'is_mentor'], 'required'],
            [['description'], 'string'],
            [['is_mentor'], 'integer'],
            [['first_name', 'last_name', 'email', 'password', 'specialization', 'image'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 2],
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $filePath = 'images/users/' . uniqid() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($filePath , false);
            $this->image = $filePath;
            $this->save(false);
            return true;
        }
        return false;
    }
    public $authKey;
    public $accessToken;

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * Finds user by username
     *
     * @param string $email
     * @return static|null
     */
    public static function findByUsername($email)
    {
        return static::findOne(['email' => $email]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->authKey;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'first_name' => Yii::t('app', 'Имя'),
            'last_name' => Yii::t('app', 'Фамилия'),
            'email' => Yii::t('app', 'Email'),
            'password' => Yii::t('app', 'Пароль'),
            'description' => Yii::t('app', 'Описаниe'),
            'is_mentor' => Yii::t('app', 'Is Mentor'),
            'specialization' => Yii::t('app', 'Специализация'),
            'image' => Yii::t('app', 'Изображение'),
            'imageFile' => Yii::t('app', 'Изображение'),
        ];
    }

    public function getPairsAsMentor()
    {
        return $this->hasMany(Pair::class, ['mentor_id' => 'id']);
    }

    public function getPairsAsUser()
    {
        return $this->hasMany(Pair::class, ['user_id' => 'id']);
    }
}
