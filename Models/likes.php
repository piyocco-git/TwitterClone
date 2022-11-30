<?php
///////////////////////////////////////
// いいね！データを処理
///////////////////////////////////////

/**
 * 
 * 
 * @param array $data
 * @return int | false
 */

function createLike(array $data)
{
    // DB接続
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($mysqli->connect_errno) {
        echo 'MySQLの接続に失敗しました。：' . $mysqli->conntect_error . "¥n";
        exit;
    }

    // クエリを作成
    $query = 'INSERT INTO likes (user_id, tweet_id) VALUES (?, ?)';
    $statement = $mysqli->prepare($query);

    //  プレースホルダーに値をセットする
    $statement->bind_param('ii', $data['user_id'], $data['tweet_id']);

    if($statement->execute()){
        $response = $mysqli->insert_id;
    } else {
        $response = false;
        echo 'エラーメッセージ：' . $mysqli->error . "\n";
    }

    // DB接続を解放
    $statement->close();
    $mysqli->close();

    return $response;
}

/**
 * いいね！を取り消す
 * 
 * @param array $data
 * @return bool
 */

 function deleteLike(array $data)
 {
    // DB接続
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($mysqli->connect_errno) {
        echo 'MySQLの接続に失敗しました。：' . $mysqli->conntect_error . "¥n";
        exit;
    }

    // クエリを作成
    $query = 'UPDATE likes SET status = "deleted" WHERE id = ? AND user_id = ?';
    $statement = $mysqli->prepare($query);

    //  プレースホルダーに値をセットする
    $statement->bind_param('ii', $data['like_id'], $data['user_id']);

    $response = $statement->execute();

    if($response = false) {
        echo 'エラーメッセージ：' . $mysqli->error . "\n";
    }

    // DB接続を解放
    $statement->close();
    $mysqli->close();

    return $response;
 }