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

include_once '../Models/follows.php';

// ログインチェック
$user = getUserSession();

if (!$user) {
    // ログイン画面へ遷移
    header('Location: ' . HOME_URL . 'Controllers/sign-in.php');
    exit;
}

 
// 自分がフォローしているユーザーID一覧を取得
$following_user_ids = findFollowingUserIds($user['id']);
// 自分のツイートも表示するために自分のIDも追加
$following_user_ids[] = $user['id'];
 
// 表示用の変数
$view_user = $user;
// ツイート一覧
$view_tweets = findTweets($user, null, $following_user_ids);
 
// 画面表示
include_once '../Views/home.php';
