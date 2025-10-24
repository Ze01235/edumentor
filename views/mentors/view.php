<?php

use app\models\User;
use yii\helpers\Url; ?>
<div class="w-full flex pt-20 items-center">
    <div class="mentor-img w-1/2 h-[500px]" style="background-image: url('<?= Url::to('@web/' . $mentor->image) ?>')"></div>
    <div class="w-full p-10">
        <p class="f-24 "><span class="purple"><?= $mentor->specialization ?></span></p>
        <h2 class="f-30 pb-5"><?= $mentor->first_name ?> <?= $mentor->last_name ?></h2>
        <p class="pb-8"><?= $mentor->description ?></p>

        <?php
        $id = Yii::$app->user->id;
        $user = User::find()->where(['id' => $id, 'is_mentor' => 0])->one();
        if ($user && !$pair):
        ?>
        <a href="<?= \yii\helpers\Url::to(['requests/index', 'id' => $mentor->id]) ?>" class="btn-purple">Отправить заявку </a>
        <?php elseif ($pair): ?>
        <p class="purple">Ваш наставник</p>
        <?php endif;?>
    </div>
</div>