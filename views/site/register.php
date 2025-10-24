<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';
?>
<div class="flex justify-center ">
    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'errorOptions' => ['class' => 'error'],
        ],
        'options' => ['class' => 'register text-white flex flex-col gap-3 items-center w-1/3 py-5'],

    ]); ?>
    <p class="f-24">Регистрация</p>
    <?= $form->field($model, 'first_name')->textInput(['autofocus' => true]) ?>
    <?= $form->field($model, 'last_name')->textInput() ?>
    <?= $form->field($model, 'email')->textInput() ?>
    <?= $form->field($model, 'password')->passwordInput() ?>
    <?= $form->field($model, 'password_repeat')->passwordInput() ?>
    <?= $form->field($model, 'is_mentor')->checkbox() ?>
    <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn-empty']) ?>
    <a href="<?= Url::to(['site/login']) ?>" class="text-decoration-underline">Уже есть аккаунт?</a>
    <?php $form::end(); ?>
</div>