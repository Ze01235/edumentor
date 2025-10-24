<?php use app\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\MaskedInput;

$this->title = 'Встречи'
?>

<div class="w-full flex gap-5 pt-20">
    <div class="w-1/4 flex flex-col gap-5">
        <h2 class="f-30">Встречи</h2>
        <div class="flex flex-col gap-5">
            <?php
            foreach ($meetings as $meeting):
                $user = $meeting->user_id == Yii::$app->user->id ? $meeting->mentor : $meeting->user;
                ?>
                <div class="meet flex justify-between items-center w-full px-5 py-2">
                    <h2 class="f-24 purple"><?= Yii::$app->formatter->asDate($meeting->date) ?></h2>
                    <p><?= $user->first_name . ' ' . $user->last_name ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="w-1/4 flex flex-col gap-2">
        <div class="flex gap-2 items-center justify-center">
            <button class="purple f-30" onclick="changeMonth(-1)"> <</button>
            <?php
            $russianMonths = [
                1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
                5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
                9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь'
            ];
            ?>
            <h2 class="f-30"><?= $russianMonths[$currentDate->format('n')] ?> <?= $currentDate->format('Y') ?></h2>
            <button class="purple f-30" onclick="changeMonth(1)"> ></button>
        </div>

        <div class="w-full flex flex-col">
            <div class="grid grid-cols-7 gap-2 place-items-center">
                <?php foreach (['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'] as $day): ?>
                    <p class="f-14"><?= $day ?></p>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid grid-cols-7 gap-2 place-items-center">
            <?php
            // Начинаем с понедельника
            $firstDayOfWeek = (int)$firstDay->format('N') - 1; // 0-6 (пн-вс)
            $daysInMonth = (int)$lastDay->format('d');
            $today = (new \DateTime())->format('Y-m-d');

            // Пустые ячейки до первого дня месяца
            for ($i = 0; $i < $firstDayOfWeek; $i++) {
                echo '<div class="day empty"></div>';
            }

            // Дни месяца
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $currentDay = (clone $firstDay)->setDate($firstDay->format('Y'), $firstDay->format('m'), $day);
                $dateStr = $currentDay->format('Y-m-d');
                $hasMeetings = isset($meetingsByDate[$dateStr]);
                $isToday = $dateStr === $today;

                $class = 'day';
                if ($isToday) $class = 'today';
                if ($hasMeetings) $class = 'meet-day';

                echo Html::tag('div', $day, [
                    'class' => $class,
                    'onclick' => "showMeetings('{$dateStr}')",
                    'data-date' => $dateStr
                ]);
            }
            ?>
        </div>

        <div class="w-full flex flex-wrap gap-5 p-3">
            <div class="flex items-center gap-2">
                <div class="day-circle"></div>
                <p class="f-14">Нет встреч</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="today-circle"></div>
                <p class="f-14">Сегодня</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="meet-day-circle"></div>
                <p class="f-14">Встреча</p>
            </div>
        </div>
    </div>

    <div class="w-1/4 flex flex-col gap-2" id="meeting-details">
        <h2 class="f-30">Подробнее</h2>
        <div class="desc w-full flex flex-col justify-between p-10 gap-5" id="selected-meeting">
            <p>Выберите дату для просмотра встреч</p>
        </div>
    </div>

    <div class="user-form w-1/4">
        <?php $form = ActiveForm::begin(); ?>
        <h1 class="f-30 my-2">Создать встречу</h1>
        <?php if (Yii::$app->user->identity->is_mentor): ?>
            <?= $form->field($model, 'user_id')->dropDownList(
                ArrayHelper::map(
                    User::find()
                        ->joinWith('pairsAsMentor')
                        ->where(['pair.mentor_id' => Yii::$app->user->id])
                        ->all(),
                    'id',
                    function ($user) {
                        return $user->first_name . ' ' . $user->last_name;
                    }
                ), ['prompt' => 'Выберите ученика']
            ) ?>
        <?php else: ?>
            <?= $form->field($model, 'mentor_id')->dropDownList(
                ArrayHelper::map(
                    User::find()
                        ->joinWith('pairsAsUser')
                        ->where(['pair.user_id' => Yii::$app->user->id])
                        ->all(),
                    'id',
                    function ($mentor) {
                        return $mentor->first_name . ' ' . $mentor->last_name;
                    }
                ), ['prompt' => 'Выберите преподавателя']
            ) ?>
        <?php endif; ?>
        <?= $form->field($model, 'title')->textInput() ?>
        <?= $form->field($model, 'description')->textarea() ?>
        <?= $form->field($model, 'date')->widget(MaskedInput::class, [
            'mask' => '9999-99-99',
            'options' => ['placeholder' => 'ГГГГ-ММ-ДД', 'id' => 'meeting-date'],
        ]) ?>
        <?= $form->field($model, 'time')->widget(MaskedInput::class, [
            'mask' => '99:99',
            'options' => ['placeholder' => 'ЧЧ:ММ']
        ]) ?>
        <div class="form-group flex justify-center mt-2">
            <?= Html::submitButton('Создать встречу', ['class' => 'btn-purple']) ?>
        </div>
        <?php ActiveForm::end() ?>
    </div>
</div>

<script>
    function changeMonth(offset) {
        const currentDate = new Date('<?= $currentDate->format('Y-m-d') ?>');
        currentDate.setMonth(currentDate.getMonth() + offset);

        window.location.href = '<?= Url::to(['index']) ?>?month=' + (currentDate.getMonth() + 1) + '&year=' + currentDate.getFullYear();
    }

    function showMeetings(date) {
        // Подсветка выбранного дня
        document.querySelectorAll('.day, .meet-day, .today').forEach(el => {
            el.classList.remove('select-day');
            if (el.dataset.date === date) {
                el.classList.add('select-day');
            }
        });

        // Установка даты в форме
        document.getElementById('meeting-date').value = date;

        // AJAX запрос для получения встреч на выбранную дату
        $.get('<?= Url::to(['meetings/get-by-date']) ?>', {date: date}, function (data) {
            const container = document.getElementById('selected-meeting');
            if (data.length > 0) {
                let html = '';
                data.forEach(meeting => {
                    html += `
                    <div class="meeting-item">
                        <div class="w-full flex justify-between">
                            <h2 class="purple f-24">${meeting.title}</h2>
                            <h2 class="purple f-24">${meeting.time}</h2>
                        </div>
                        <p>${meeting.description}</p>

                    </div>
                `;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = '<p>На эту дату встреч не запланировано</p>';
            }
        });
    }
</script>