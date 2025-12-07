<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Handles the creation of table `{{%apple}}`.
 * 
 * @author Konstantin Karpov <k-karpov@inbox.ru>
 */
final class m251207_065252_create_apple_table extends Migration
{
    /**
     * {@inheritDoc}
     */
    public function up()
    {
        $this->createTable('{{%apple}}', [
            'id' => $this->primaryKey(),
            'color' => "ENUM ('green', 'red', 'yellow', 'orange', 'burgundy') NOT NULL COMMENT 'Цвет'",
            'appeared_at' => $this->integer()->notNull()->comment('Дата появления'),
            'fell_at' => $this->integer()->comment('Дата падения'),
            'status' => "ENUM ('onTree', 'fell') NOT NULL DEFAULT 'onTree' COMMENT 'Статус'",
            'eating_stage' => $this->smallInteger()->notNull()->defaultValue(0)->comment('Сколько съели (%)'),
        ]);
    }

    /**
     * {@inheritDoc}
     */
    public function down()
    {
        $this->dropTable('{{%apple}}');
    }
}
