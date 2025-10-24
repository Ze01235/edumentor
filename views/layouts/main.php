<?php

/** @var yii\web\View $this */

/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<header class="fixed flex justify-between items-center w-full bg-white/50 backdrop-blur-md px-[10vw] sm:px-6 lg:px-[10vw] py-2 z-50 h-16">
    <!-- Логотип -->
    <div class="logo">
        <a href="<?= Url::to(['site/index']) ?>" class="logo font-bold">EduMentor</a>
    </div>

    <!-- Мобильное меню (бургер) -->
    <button class="md:hidden focus:outline-none" id="mobile-menu-button">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <!-- Основное меню -->
    <div class="hidden md:flex items-center gap-6 lg:gap-10">
        <div class="nav flex gap-6 lg:gap-10">
            <?php if (!Yii::$app->user->isGuest): ?>
                <a href="<?= Url::to(['meetings/index']) ?>" class="no-underline text-base lg:text-lg hover:text-blue-600">Встречи</a>
            <?php endif; ?>
            <a href="<?= Url::to(['mentors/index']) ?>" class="no-underline text-base lg:text-lg hover:text-blue-600">Наставники</a>
        </div>

        <?php if (Yii::$app->user->isGuest): ?>
            <div class="nav-btns flex gap-2">
                <a href="<?= Url::to(['site/login']) ?>" class="btn-empty text-sm px-4 py-2">Войти</a>
                <a href="<?= Url::to(['site/register']) ?>" class="btn text-sm px-4 py-2">Зарегистрироваться</a>
            </div>
        <?php else: ?>
            <div class="nav-btns flex gap-4 items-center">
                <a href="<?= Url::to(['notifications/index']) ?>" class="relative">
                    <?= Html::img('@web/images/notifications.png', ['class' => 'w-6 h-6']) ?>
                    <?php $notifications = \app\models\Requests::find()->where(['receiver_id' => Yii::$app->user->id])->all();
                    if ($notifications): ?>
                        <?= Html::img('@web/images/n.png', ['class' => 'absolute -top-1 -right-1 w-3 h-3']) ?>
                    <?php endif; ?>
                </a>
                <a href="<?= Url::to(['site/user']) ?>" data-method="post"><?= Html::img('@web/images/user.png', ['class' => 'w-6 h-6']) ?></a>
                <a href="<?= Url::to(['site/logout']) ?>" data-method="post"><?= Html::img('@web/images/logout.png', ['class' => 'w-6 h-6']) ?></a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Мобильное меню (раскрывающееся) -->
    <div class="mobile-menu hidden absolute top-16 left-0 w-full bg-white shadow-md md:hidden" id="mobile-menu">
        <div class="flex flex-col px-4 py-2">
            <?php if (!Yii::$app->user->isGuest): ?>
                <a href="<?= Url::to(['meetings/index']) ?>" class="no-underline py-2 hover:text-blue-600">Встречи</a>
            <?php endif; ?>
            <a href="<?= Url::to(['mentors/index']) ?>" class="no-underline py-2 hover:text-blue-600">Наставники</a>

            <?php if (Yii::$app->user->isGuest): ?>
                <div class="nav-btns flex flex-col gap-2 mt-2">
                    <a href="<?= Url::to(['site/login']) ?>" class="btn-empty text-sm px-4 py-2 text-center">Войти</a>
                    <a href="<?= Url::to(['site/register']) ?>" class="btn text-sm px-4 py-2 text-center">Зарегистрироваться</a>
                </div>
            <?php else: ?>
                <div class="nav-btns flex items-center gap-4 mt-2 py-2">
                    <a href="<?= Url::to(['notifications/index']) ?>" class="relative">
                        <?= Html::img('@web/images/notifications.png', ['class' => 'w-6 h-6']) ?>
                        <?php if ($notifications): ?>
                            <?= Html::img('@web/images/n.png', ['class' => 'absolute -top-1 -right-1 w-3 h-3']) ?>
                        <?php endif; ?>
                    </a>
                    <a href="<?= Url::to(['site/user']) ?>" data-method="post"><?= Html::img('@web/images/user.png', ['class' => 'w-6 h-6']) ?></a>
                    <a href="<?= Url::to(['site/logout']) ?>" data-method="post"><?= Html::img('@web/images/logout.png', ['class' => 'w-6 h-6']) ?></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<main id="main" role="main">
    <?php if (!empty($this->params['breadcrumbs'])): ?>
        <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
    <?php endif ?>
    <?= Alert::widget() ?>
    <?= $content ?>
</main>

<footer class="flex flex-col px-[10vw] sm:flex-row justify-between items-center w-full  py-4 h-16 sm:h-20 gap-3 sm:gap-0">
    <!-- Логотип -->
    <div class="logo text-lg sm:text-xl font-bold">EduMentor</div>

    <!-- Копирайт -->
    <p class="text-xs sm:text-sm md:text-base text-center sm:text-left">
        ©2025 EduMentor Все права защищены
    </p>

    <!-- Социальные сети -->
    <div class="flex gap-2 sm:gap-3 md:gap-4">
        <?= Html::img('@web/images/vk.png', [
            'class' => 'w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8',
            'alt' => 'ВКонтакте'
        ]) ?>
        <?= Html::img('@web/images/telegram.png', [
            'class' => 'w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8',
            'alt' => 'Telegram'
        ]) ?>
    </div>
</footer>
<script>
    // Обработчик для мобильного меню
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>

