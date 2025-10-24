<?php
use yii\helpers\Html;
$this->title = 'Уведомления';
if ($notifications): ?>
    <h1 class="f-60 pb-4 purple">Уведомления</h1>
    <?php foreach ($notifications as $notification): ?>
        <div class="notification-item">
            <h2 class="f-24 purple"><?= $notification->message ?></h2>
            <p class="f-14"><?= Yii::$app->formatter->asDatetime($notification->created_at) ?></p>

            <?php if ($notification->adopted == 0): ?>
            <?= Html::beginForm(['/notifications/process'], 'post', ['class' => 'd-inline']) ?>
            <?= Html::hiddenInput('id', $notification->id) ?>
            <?= Html::hiddenInput('value', 1) ?>
            <?= Html::submitButton('Принять', ['class' => 'btn btn-success']) ?>
            <?= Html::endForm() ?>

            <?= Html::beginForm(['/notifications/process'], 'post', ['class' => 'd-inline']) ?>
            <?= Html::hiddenInput('id', $notification->id) ?>
            <?= Html::hiddenInput('value', 0) ?>
            <?= Html::submitButton('Отклонить', ['class' => 'btn btn-danger']) ?>
            <?= Html::endForm() ?>
            <?php endif;?>
        </div>
        <hr class="w-1/3 my-3">
    <?php endforeach; ?>
<?php else: ?>
    <p>Нет уведомлений</p>
<?php endif; ?>
