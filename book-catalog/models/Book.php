<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;

class Book extends ActiveRecord
{
    
    public static function tableName()
    {
        return '{{%book}}';
    }
     public $author_ids = [];

    public function rules()
    {
         return [
            [['title', 'year'], 'required'],
            [['year'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 500],
            [['isbn'], 'string', 'max' => 20],
            [['photo_path'], 'string', 'max' => 500],
            [['isbn'], 'unique'],
            [['author_ids'], 'safe'], 
        ];
    }
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'photo_path' => 'Фото обложки',
        ];
    }
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
                     ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) { 
            $this->notifySubscribers();
        }
    }

    private function notifySubscribers()
    {
        $authors = $this->getAuthors()->all();
        foreach ($authors as $author) {
            $subscriptions = $author->getSubscriptions()->all();
            foreach ($subscriptions as $subscription) {
                $phoneNumber = $subscription->phone_number;
                $authorName = $author->full_name;
                $bookTitle = $this->title;
                Yii::$app->smsService->sendNewBookNotification($phoneNumber, $authorName, $bookTitle);
            }
        }
    }
}