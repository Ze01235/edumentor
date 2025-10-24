<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Наставники';
?>

<div class="flex flex-col lg:flex-row gap-5 pt-10 md:pt-16 lg:pt-20    ">
    <div class="filters w-full lg:w-1/4 mb-5 lg:mb-0">
        <form action="<?= Url::to(['mentors/index']) ?>" method="get" class="search flex items-center border border-gray-300 rounded-full px-4 py-2">
            <?= Html::img('@web/images/search.png', ['class' => 'w-5 h-5 mr-2']) ?>
            <label class="w-full">
                <input type="search" name="search" placeholder="Поиск"
                       value="<?= Html::encode(Yii::$app->request->get('search', '')) ?>"
                       class="w-full bg-transparent focus:outline-none">
            </label>
        </form>
    </div>

    <?php if (!empty(Yii::$app->request->get('search'))): ?>
        <div class="w-full flex flex-col gap-5 md:gap-6 lg:gap-8">
            <?php if (!empty($mentors)):
                foreach ($mentors as $mentor): ?>
                    <a href="<?= Url::to(['mentors/view', 'id' => $mentor->id]) ?>" class="block">
                        <div class="mentor-card w-full flex flex-col md:flex-row bg-white rounded-lg overflow-hidden">
                            <div class="mentor-img w-full md:w-1/3 lg:w-1/4 h-48 md:h-auto bg-cover bg-center"
                                 style="background-image: url('<?= Url::to('@web/' . $mentor->image) ?>')"></div>
                            <div class="w-full p-4 md:p-6 lg:p-8">
                                <p class="text-sm md:text-base text-purple-600 font-medium"><?= $mentor->specialization ?></p>
                                <h2 class="text-xl md:text-2xl lg:text-3xl font-bold pb-3 md:pb-4"><?= $mentor->first_name ?> <?= $mentor->last_name ?></h2>
                                <p class="text-gray-700 text-sm md:text-base"><?= $mentor->description ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach;
            else: ?>
                <h1 class="text-xl md:text-2xl lg:text-3xl font-bold text-center py-10">По вашему запросу ничего не найдено :(</h1>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="w-full flex flex-col gap-5 md:gap-6 lg:gap-8">
            <?php if ($mentors):
                foreach ($mentors as $mentor): ?>
                    <a href="<?= Url::to(['mentors/view', 'id' => $mentor->id]) ?>" class="block ">
                        <div class="mentor-card h-[200px] w-full flex flex-col md:flex-row bg-white rounded-[30px] overflow-hidden">
                            <div class="mentor-img w-full md:w-1/3 lg:w-1/4 h-48 md:h-auto bg-cover bg-center"
                                 style="background-image: url('<?= Url::to('@web/' . $mentor->image) ?>')"></div>
                            <div class="w-full p-4 md:p-6 lg:p-8">
                                <p class="text-sm md:text-base purple f-20"><?= $mentor->specialization ?></p>
                                <h2 class="text-xl md:text-2xl f-24 lg:text-3xl pb-3 md:pb-4"><?= $mentor->first_name ?> <?= $mentor->last_name ?></h2>
                                <p class="text-gray-700 text-sm md:text-base"><?= $mentor->description ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach;
            else: ?>
                <h1 class="text-xl md:text-2xl lg:text-3xl font-bold text-center py-10">Наставники не найдены :(</h1>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>