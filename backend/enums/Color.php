<?php

declare(strict_types=1);

namespace backend\enums;

/**
 * @author Karpov Konstantin <k-karpov@inbox.ru>
 */
enum Color: string
{
    case GREEN = 'green';
    case RED = 'red';
    case YELLOW = 'yellow';
    case ORANGE = 'orange';
    case BURGUNDY = 'burgundy';

    /**
     * @return strin
     */
    public static function getRandomColor(): string
    {
        $colorNumber = random_int(0, 4);

        return self::cases()[$colorNumber]->value;
    }
}
