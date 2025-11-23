<?php

use yii\db\Migration;

class m251123_111822_create_users_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%users}}', [ 
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull()->unique(), 
            'email' => $this->string(255)->notNull()->unique(),     
            'password_hash' => $this->string(255)->notNull(),     
            'auth_key' => $this->string(32)->notNull(),         
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);
        $this->createIndex(
            'idx-users-username',
            '{{%users}}',
            'username'
        );
        $this->createIndex(
            'idx-users-email',
            '{{%users}}',
            'email'
        );
    }
    public function down()
    {
        $this->dropTable('{{%users}}');
    }
}