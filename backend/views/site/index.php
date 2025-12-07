<?php

declare(strict_types=1);

use backend\assets\AppleAsset;
use backend\models\Apple;
use yii\bootstrap5\Html;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\grid\ActionColumn;
use yii\helpers\Url;
use yii\web\View;

/** @var View $this */
/** @var ActiveDataProvider $appleProvider */

AppleAsset::register($this);

$this->title = 'My Yii Application';

?>

<div class="site-index">

    <div class="jumbotron text-center bg-transparent">

        <h1 class="display-4">Яблоки!</h1>

        <p class="lead">Создать новые яблоки вместо старых.</p>

        <p><a class="btn btn-lg btn-success ajax" href="<?= Url::to(['generate']) ?>">Сгенерировать яблоки</a></p>

    </div>

    <div class="body-content">

        <div class="row">

            <?php
                echo GridView::widget([
                    'dataProvider' => $appleProvider,
                    'columns' => [
                        'id',
                        'color',
                        [
                            'attribute' => 'appeared_at',
                            'value' => static fn (Apple $model): string => date('d.m.Y H:i:s', $model->appeared_at),
                        ],
                        [
                            'attribute' => 'fell_at',
                            'value' => static fn (Apple $model): ?string => $model->fell_at ? date('d.m.Y H:i:s', $model->fell_at) : null,
                        ],
                        'status',
                        [
                            'attribute' => 'eating_stage',
                            'value' => static fn (Apple $model): float => $model->eating_stage / 100,
                        ],
                        [
                            'class' => ActionColumn::class,
                            'template' => '{fell} {bite}',
                            'buttons' => [
                                'fell' => static function (string $url, Apple $model, int $key): string {
                                    if ($model->status === 'fell') {
                                        return '';
                                    }

                                    return Html::a('Упасть', $url, ['class' => 'btn btn-success ajax']);
                                },
                                'bite' => static function (string $url, Apple $model, int $key): string {
                                    if (
                                        $model->status === 'onTree'
                                        || $model->fell_at + (5 * 60 * 60) <= time()
                                    ) {
                                        return '';
                                    }

                                    return Html::a('Откусить', $url, ['class' => 'btn btn-success ajax']);
                                },
                            ],
                        ],
                    ],
                ]);
            ?>

        </div>

    </div>
</div>
