<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Профиль'. ' ' . Yii::$app->user->identity->first_name . ' ' . Yii::$app->user->identity->last_name;
?>
<div class="w-full flex pt-20 items-center">
    <div class="mentor-img w-1/2 h-[500px]"
         <?php if ($model->image !== null): ?>
         style="background-image: url('<?= Url::to('@web/' . $model->image) ?>')" <?php endif; ?>></div>
    <div class="w-full p-10">
        <p class="f-24 "><span class="purple"><?= $model->specialization ?></span></p>
        <h2 class="f-30 pb-5"><?= $model->first_name ?> <?= $model->last_name ?></h2>
        <p class="pb-8"><?= $model->description ?></p>
        <?= Html::a(Yii::t('app', 'Редактировать профиль'), ['update', 'id' => $model->id], ['class' => 'btn-purple']) ?>
    </div>
</div>

