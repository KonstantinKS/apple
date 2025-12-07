<?php

declare(strict_types=1);

namespace backend\controllers;

use backend\enums\Color;
use backend\models\Apple;
use common\models\LoginForm;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\Response;

/**
 * Site controller
 */
final class SiteController extends Controller
{
    /**
     * @var int
     */
    private const int BITE_PERCENTAGE = 25;

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index', 'generate', 'fell', 'bite'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $appleProvider = new ActiveDataProvider([
            'query' => Apple::find(),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        return $this->render('index', [
            'appleProvider' => $appleProvider,
        ]);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionGenerate(): void
    {
        $appleRawSet = [];
        $appleCount = random_int(15, 42);

        for ($i = 1; $i <= $appleCount; $i++) {
            $appleRawSet[] = [
                'color' => Color::getRandomColor(),
                'appeared_at' => time() - random_int(0, 20 * 60 * 60),
            ];
        }

        Apple::deleteAll();

        Apple::getDb()
            ->createCommand()
            ->batchInsert(
                Apple::tableName(),
                ['color', 'appeared_at'],
                $appleRawSet,
            )
            ->execute();
    }

    public function actionFell(int $id): void {
        $apple = Apple::findOne($id);

        if ($apple->status === 'fell') {
            throw new BadRequestHttpException('Переданы не верные данные.');
        }

        $apple->status = 'fell';
        $apple->fell_at = time();
        $apple->save(false);
    }

    public function actionBite(int $id): void {
        $apple = Apple::findOne($id);

        if (
            $apple->status === 'onTree'
            || $apple->fell_at + (5 * 60 * 60) <= time()
        ) {
            throw new BadRequestHttpException('Переданы не верные данные.');
        }

        $apple->eating_stage += self::BITE_PERCENTAGE;

         if ($apple->eating_stage >= 100) {
            Apple::deleteAll(['id' => $id]);
        }

        $apple->save(false);
    }
}
