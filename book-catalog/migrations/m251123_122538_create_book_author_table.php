<?php

use yii\db\Migration;

class m251123_122538_create_book_author_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%book_author}}', [
            'id' => $this->primaryKey(),
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-book_author-book_id',
            '{{%book_author}}',
            'book_id'
        );

        $this->createIndex(
            'idx-book_author-author_id',
            '{{%book_author}}',
            'author_id'
        );

        $this->addForeignKey(
            'fk-book_author-book_id',
            '{{%book_author}}',
            'book_id',
            '{{%book}}', 
            'id',
            'CASCADE' 
        );

        $this->addForeignKey(
            'fk-book_author-author_id',
            '{{%book_author}}',
            'author_id',
            '{{%author}}', 
            'id',
            'CASCADE' 
        );

        $this->createIndex(
            'idx-book-author-unique',
            '{{%book_author}}',
            ['book_id', 'author_id'],
            true 
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-book_author-book_id',
            '{{%book_author}}'
        );

        $this->dropForeignKey(
            'fk-book_author-author_id',
            '{{%book_author}}'
        );

        $this->dropIndex(
            'idx-book-author-unique',
            '{{%book_author}}'
        );

        $this->dropIndex(
            'idx-book_author-book_id',
            '{{%book_author}}'
        );

        $this->dropIndex(
            'idx-book_author-author_id',
            '{{%book_author}}'
        );

        $this->dropTable('{{%book_author}}');
    }
}