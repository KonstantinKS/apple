<?php

declare(strict_types=1);

namespace backend\assets;

use yii\web\AssetBundle;
use yii\web\JqueryAsset;

/**
 * @author Konstantin Karpov <k-karpov@inbox.ru>
 */
final class AppleAsset extends AssetBundle
{
    /**
     * @inheritDoc
     */
    public $basePath = '@webroot/js';

    /**
     * @inheritDoc
     */
    public $baseUrl = '@web/js';

    /**
     * @inheritDoc
     */
    public $js = [
        'apple.js',
    ];

    /**
     * @inheritDoc
     */
    public $depends = [
        JqueryAsset::class,
    ];
}
