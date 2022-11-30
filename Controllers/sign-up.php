<?php
///////////////////////////////////////
// サインアップコントローラー
///////////////////////////////////////

//　設定読み込み
include_once '../config.php';

//　関数読み込み
include_once '../util.php';

// ユーザーデータ操作モデルを読み込み
include_once '../Models/users.php';

if(isset($_POST['nickname']) && isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password'])) {
    $data = [
        'nickname' => $_POST['nickname'],
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'password' => $_POST['password'],
    ];

    if (createUser($data)) {

        header('Location: ' . HOME_URL . 'Controllers/sign-in.php');
        exit;
    }
}

include_once '../Views/sign-up.php';