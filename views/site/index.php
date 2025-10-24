<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Главная';
?>
<div class="banner w-full flex flex-col lg:flex-row py-[50px] justify-between items-center h-auto lg:h-[600px] py-10 px-4 sm:px-6 md:px-8 lg:px-10">
    <div class="banner-text w-full lg:w-1/2 flex flex-col gap-3 sm:gap-4 md:gap-5 text-center lg:text-left order-2 lg:order-1 mt-8 lg:mt-0">
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold">
            <span class="purple">Учим</span> - и помогаем на каждом этапе
        </h1>
        <p class="text-lg sm:text-xl md:text-2xl lg:text-3xl mt-2 sm:mt-3 md:mt-4">
            Стань специалистом уже сегодня
        </p>
        <?php if (Yii::$app->user->isGuest): ?>
            <div class="banner-btns mt-4 sm:mt-6 md:mt-8">
                <a href="<?= Url::to(['site/register']) ?>" class="btn bg-black text-white px-6 py-3 sm:px-8 sm:py-3 rounded-full text-sm sm:text-base md:text-lg font-medium">
                    Зарегистрироваться
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?= Html::img('@web/images/teacher.png', [
        'class' => 'w-full lg:w-1/2 max-w-md lg:max-w-none order-1 lg:order-2',
        'alt' => 'Преподаватель'
    ]) ?>
</div>

<div class="blocks w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 grid-rows-auto gap-2 lg:gap-3">

    <div class="block1 col-span-1 md:col-span-2 bg-cover bg-left rounded-3xl p-4 lg:p-8 flex items-end min-h-[200px] md:min-h-[250px] lg:min-h-[300px]"
         >
        <span class="text-white text-xl md:text-2xl lg:text-3xl">Стать профессионалом в IT</span>
    </div>


    <div class="block2 bg-cover bg-left rounded-3xl p-4 lg:p-8 flex items-end min-h-[200px] md:min-h-[250px] lg:min-h-[300px]"
         >
        <span class="text-white text-xl md:text-2xl lg:text-3xl">Точные науки</span>
    </div>


    <div class="block3 row-span-1 md:row-span-2 bg-cover bg-left rounded-3xl p-4 lg:p-8 flex items-end min-h-[200px] md:min-h-[515px]"
         >
        <span class="text-white text-xl md:text-2xl lg:text-3xl">И многое другое</span>
    </div>


    <div class="block4 bg-cover bg-left rounded-3xl p-4 lg:p-8 flex items-end min-h-[200px] md:min-h-[250px] lg:min-h-[300px]"
         >
        <span class="text-white text-xl md:text-2xl lg:text-3xl">Выучить язык</span>
    </div>


    <div class="block5 col-span-1 md:col-span-2 bg-cover bg-left rounded-3xl p-4 lg:p-8 flex items-end min-h-[200px] md:min-h-[250px] lg:min-h-[300px]"
         >
        <span class="text-white text-xl md:text-2xl lg:text-3xl">Повысить квалификацию</span>
    </div>
</div>

<div class="be-mentor-block w-full flex flex-col-reverse lg:flex-row justify-between items-center gap-8 lg:gap-12 px-4 sm:px-6 md:px-8 lg:px-10 py-10 lg:py-16">
    <!-- Изображение (внизу на мобильных, слева на десктопе) -->
    <?= Html::img('@web/images/girl.png', [
        'class' => 'w-full lg:w-1/2 max-w-md lg:max-w-none object-contain',
        'alt' => 'Наставник'
    ]) ?>

    <!-- Текстовый блок -->
    <div class="be-mentor-text  w-full lg:w-1/2 flex flex-col gap-4 sm:gap-5 md:gap-6 items-center lg:items-end text-center ">
        <h1 class="f-30 sm:text-4xl md:text-5xl  font-bold text-right">
            Наставники - <span class="purple">профессионалы</span>
        </h1>

        <p class="text-base f-24 text-right sm:text-lg md:text-xl text-gray-700 leading-relaxed">
            Мы гордимся нашей командой опытных экспертов, каждый из которых глубоко погружён в свою область
            знания. Наши наставники имеют обширный практический опыт и регулярно повышают квалификацию,
            благодаря чему способны передать вам актуальные знания и лучшие практики своей сферы деятельности.
        </p>

        <?php if (Yii::$app->user->isGuest): ?>
            <div class="banner-btns mt-4 sm:mt-6">
                <a href="<?= Url::to(['site/register'])?>"
                   class="btn-empty  border-black px-6 py-2 sm:px-8 sm:py-3 rounded-full text-sm sm:text-base md:text-lg font-medium hover:bg-gray-100 transition-colors">
                    Стать наставником
                </a>
            </div>
        <?php endif;?>
    </div>
</div>

<div class="start-now-block w-full flex justify-between items-center py-[50px]">
    <div class="start-now-text text-white w-1/2">
        <h1 class="f-60">Начни сейчас</h1>
        <p class="f-24">Ты хочешь стать лучше, сильнее, успешнее? Тогда сделай первый шаг прямо сейчас! Зарегистрируйся на
            нашей платформе и открой двери к новым возможностям, карьерному росту и успеху.</p>
    </div>

    <?= Html::img('@web/images/books.png', ['alt' => 'Книги']) ?>
</div>