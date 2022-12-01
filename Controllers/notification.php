<?php
///////////////////////////////////////
// ノーティフィケーションコントローラー
///////////////////////////////////////

//　設定読み込み
include_once '../config.php';
//　関数読み込み
include_once '../util.php';


// 通知データ操作モデルを読み込む
include_once '../Models/notifications.php';

// ログインチェック
$user = getUserSession();

if (!$user) {
    // ログイン画面へ遷移
    header('Location: ' . HOME_URL . 'Controllers/sign-in.php');
    exit;
}

// 表示用の変数
$view_user = $user;

// 通知一覧
// モデルから取得
$view_notifications = findNotification($user['id']);

// 画面表示
include_once '../Views/notification.php';
