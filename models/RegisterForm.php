<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class RegisterForm extends Model
{
    public $email;
    public $first_name;
    public $last_name;
    public $description;
    public $password;
    public $is_mentor;
    public $password_repeat;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['email', 'password', 'first_name', 'last_name', 'password', 'password_repeat', 'is_mentor'], 'required', 'message' => 'Поле не может быть пустым'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают'],
            ['is_mentor', 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => 'Email',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'description' => 'Описание',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
            'is_mentor' => 'Я буду наставником',
        ];
    }

    public function register(){
        if (!$this->validate()) {
            return false;
        }
        $user = new User();
        $user->first_name = $this->first_name;
        $user->last_name = $this->last_name;
        $user->email = $this->email;
        $user->password = Yii::$app->getSecurity()->generatePasswordHash($this->password);
        $user->is_mentor = $this->is_mentor;
        if ($user->save()) {
            return $user;
        }
        return false;
    }
}
