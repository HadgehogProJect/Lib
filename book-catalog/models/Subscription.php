<?php

namespace app\models;

use yii\db\ActiveRecord;

class Subscription extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%subscription}}';
    }
    public function rules()
    {
        return [
            [['author_id', 'phone_number'], 'required'],
            [['author_id'], 'integer'],
            [['phone_number'], 'string', 'max' => 20],
            [['author_id', 'phone_number'], 'unique', 'targetAttribute' => ['author_id', 'phone_number']],
            ['author_id', 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
        ];
    }
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'author_id' => 'Автор',
            'phone_number' => 'Номер телефона',
        ];
    }
    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }
}