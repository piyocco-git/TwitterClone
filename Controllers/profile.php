<?php
///////////////////////////////////////
// ホームコントローラー
///////////////////////////////////////

//　設定読み込み
include_once '../config.php';
//　関数読み込み
include_once '../util.php';


// ツイートデータ操作モデルを読み込む
include_once '../Models/tweets.php';
// ユーザーデータ操作モデルを読み込む
include_once '../Models/users.php';

// ログインチェック
$user = getUserSession();

if (!$user) {
    // ログイン画面へ遷移
    header('Location: ' . HOME_URL . 'Controllers/sign-in.php');
    exit;
}

// ニックネーム
if(isset($_POST['nickname']) && isset($_POST['name']) && isset($_POST['email'])) {
    $data = [
        'id' => $user['id'],
        'nickname' => $_POST['nickname'],
        'name' => $_POST['name'],
        'email' => $_POST['email'],
    ];

    if (isset($_POST['password']) && $_POST['password'] !== '' ) {
        $data['password'] = $_POST['password'];
    }

    if (isset($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
        $date['image_name'] = uploadImage($user, $_FILES['image'], 'user');
    }

    if (updateUser($data)) {
        $user = findUser($user['id']);
        saveUserSession($user);
        header('Location: ' . HOME_URL . 'Controllers/profile.php');
        exit;
    }
}

// 表示するユーザーIDを取得
// URLにuser_idがある場合->それを対象ユーザーとする
$requested_user_id = $user['id'];
if (isset($_GET['user_id'])) {
    $requested_user_id = $_GET['user_id'];
}


// 表示用の変数
$view_user = $user;
// プロフィール詳細
$view_requested_user = findUser($requested_user_id, $user['id']);
// ツイート一覧
$view_tweets = findTweets($user, null, [$requested_user_id]);


// 画面表示
include_once '../Views/profile.php';
