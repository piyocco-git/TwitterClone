<?php
///////////////////////////////////////
// サインインコントローラー
///////////////////////////////////////

//　設定読み込み
include_once '../config.php';

//　関数読み込み
include_once '../util.php';

// ユーザーデータ操作モデルを読み込み
include_once '../Models/users.php';

// ログイン結果
$try_login_result = null;

if(isset($_POST['email']) && isset($_POST['password'])) {
    //　ログインチェック実行
    $user = findUserAndCheckPassword($_POST['email'], $_POST['password']);

    if($user) {
        // ユーザー情報をセッションに保存
        saveUserSession($user);
        
        // ホーム画面に遷移
        header('Location: '. HOME_URL . 'Controllers/home.php');
        exit;
        
    } else {
        // ログイン結果を失敗にする
        $try_login_result = false;
    }
}

$view_try_login_result = $try_login_result;

include_once '../Views/sign-in.php';