<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Авторизация';
?>
<div class="flex justify-center ">
    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'errorOptions' => ['class' => 'error'],
        ],
        'options' => ['class' => 'register text-white flex flex-col gap-3 items-center w-1/3 py-5'],

    ]); ?>
    <p class="f-24">Авторизация</p>
    <?= $form->field($model, 'email')->textInput() ?>
    <?= $form->field($model, 'password')->passwordInput() ?>
    <?= Html::submitButton('Войти', ['class' => 'btn-empty']) ?>
    <a href="<?= Url::to(['site/register']) ?>" class="text-decoration-underline">Зарегистрироваться</a>
    <?php $form::end(); ?>
</div>