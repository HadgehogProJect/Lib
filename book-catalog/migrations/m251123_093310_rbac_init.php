<?php

use yii\db\Migration;

class m251123_093310_rbac_init extends Migration
{
    public function up()
    {
        $auth = Yii::$app->authManager;

        $auth->removeAll();

        $viewBook = $auth->createPermission('viewBook');
        $viewBook->description = 'Просмотр книг';
        $auth->add($viewBook);

        $createBook = $auth->createPermission('createBook');
        $createBook->description = 'Создание книг';
        $auth->add($createBook);

        $updateBook = $auth->createPermission('updateBook');
        $updateBook->description = 'Редактирование книг';
        $auth->add($updateBook);

        $deleteBook = $auth->createPermission('deleteBook');
        $deleteBook->description = 'Удаление книг';
        $auth->add($deleteBook);

        $viewAuthor = $auth->createPermission('viewAuthor');
        $viewAuthor->description = 'Просмотр авторов';
        $auth->add($viewAuthor);

        $createAuthor = $auth->createPermission('createAuthor');
        $createAuthor->description = 'Создание авторов';
        $auth->add($createAuthor);

        $updateAuthor = $auth->createPermission('updateAuthor');
        $updateAuthor->description = 'Редактирование авторов';
        $auth->add($updateAuthor);

        $deleteAuthor = $auth->createPermission('deleteAuthor');
        $deleteAuthor->description = 'Удаление авторов';
        $auth->add($deleteAuthor);

        $viewTopAuthorsReport = $auth->createPermission('viewTopAuthorsReport');
        $viewTopAuthorsReport->description = 'Просмотр отчета ТОП авторов';
        $auth->add($viewTopAuthorsReport);

        $subscribeToAuthor = $auth->createPermission('subscribeToAuthor');
        $subscribeToAuthor->description = 'Подписка на автора';
        $auth->add($subscribeToAuthor);


        $guest = $auth->createRole('guest');
        $guest->description = 'Гость';
        $auth->add($guest);

        $user = $auth->createRole('user');
        $user->description = 'Пользователь';
        $auth->add($user);


        $auth->addChild($guest, $viewBook);
        $auth->addChild($guest, $viewAuthor);
        $auth->addChild($guest, $viewTopAuthorsReport); 
        $auth->addChild($guest, $subscribeToAuthor);

        $auth->addChild($user, $viewBook);
        $auth->addChild($user, $createBook);
        $auth->addChild($user, $updateBook);
        $auth->addChild($user, $deleteBook);
        $auth->addChild($user, $viewAuthor);
        $auth->addChild($user, $createAuthor);
        $auth->addChild($user, $updateAuthor);
        $auth->addChild($user, $deleteAuthor);
        $auth->addChild($user, $viewTopAuthorsReport);

        $auth->assign($user, 1);
    }

    public function down()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    }
}