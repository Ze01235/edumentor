<?php

use app\models\User;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>
<div class="flex justify-center">
    <div class="user-form w-1/4">

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'first_name')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'last_name')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

        <?php
        $id = Yii::$app->user->id;
        $mentor = User::find()->where(['id' => $id, 'is_mentor' => 1])->one();
        if ($mentor):
            ?>
            <?= $form->field($model, 'specialization')->textInput(['maxlength' => true]) ?>
        <?php endif; ?>

        <?= $form->field($model, 'description')->textarea(['maxlength' => true]) ?>

        <?= $form->field($model, 'imageFile')->fileInput() ?>

        <div class="form-group flex justify-center mt-2">
            <?= Html::submitButton(Yii::t('app', 'Сохранить'), ['class' => 'btn']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>