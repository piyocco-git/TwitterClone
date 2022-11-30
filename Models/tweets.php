<?php
///////////////////////////////////////
// ツイート関連処理
///////////////////////////////////////

/**
 * ツイート作成
 * 
 * @param array $data
 * @return bool
 */

 function createTweet(array $data)
 {
    // DB接続
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($mysqli->connect_errno) {
        echo 'MySQLの接続に失敗しました。　：' . $mysqli->conntect_error . "¥n";
        exit;
    }

    // SQLクエリを作成
    $query = 'INSERT INTO tweets (user_id, body, image_name) VALUES (?, ?, ?)';

    $statement = $mysqli->prepare($query);

    $statement->bind_param('iss',$data['user_id'], $data['body'], $data['image_name']);
    
    $response = $statement->execute();
    // クエリに失敗した場合->return
    if ($response === false) {
        echo 'エラーメッセージ：' . $mysqli->error . "¥n";
    }

    // DB接続を解放
    $statement->close();
    $mysqli->close();

    return $response;

 }