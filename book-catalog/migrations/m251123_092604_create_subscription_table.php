<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscription}}`.
 */
class m251123_092604_create_subscription_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone_number' => $this->string(20)->notNull(),
        ]);

        $this->createIndex(
            'idx-subscription-author_id',
            '{{%subscription}}',
            'author_id'
        );

        $this->addForeignKey(
            'fk-subscription-author_id',
            '{{%subscription}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            'idx-subscription-unique',
            '{{%subscription}}',
            ['author_id', 'phone_number'],
            true
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%subscription}}');
    }
}