<?php

declare(strict_types=1);

namespace backend\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $color цвет
 * @property int $appeared_at дата появления
 * @property int $fell_at дата падения
 * @property string $status статус
 * @property int $eating_stage сколько съели (%)
 */
final class Apple extends ActiveRecord
{

}
