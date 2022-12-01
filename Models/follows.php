<?php
///////////////////////////////////////
// フォロー関連
///////////////////////////////////////

/**
 * フォローを作成
 * 
 * @param array $data
 * @return int | false
 */

 function createFollow(array $data)
 {
    // DB接続
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($mysqli->connect_errno) {
        echo 'MySQLの接続に失敗しました。　：' . $mysqli->conntect_error . "¥n";
        exit;
    }

    // SQLクエリ作成
    $query = 'INSERT INTO follows (follow_user_id, followed_user_id) VALUES (?,?)';
    $statement = $mysqli->prepare($query);

    // プレースホルダーに値をセット
    $statement->bind_param('ii', $data['follow_user_id'], $data['followed_user_id']);

    //クエリ実行、SQLエラーでない場合
    if($statement->execute()){
        $response = $mysqli->insert_id;
    } else {
        $response = false;
        echo 'エラーメッセージ：' . $mysqli->error . "\n";
    }

    $mysqli->close();
    $statement->close();

    return $response;
 }

/**
 * フォローを削除
 * 
 * @param array $data
 * @return bool
 */

function deleteFollow(array $data)
{
   // DB接続
   $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

   if ($mysqli->connect_errno) {
       echo 'MySQLの接続に失敗しました。　：' . $mysqli->conntect_error . "¥n";
       exit;
   }

   // 更新日時追加
   $query = 'UPDATE follows SET status = "deleted", updated_at = ? WHERE id = ? AND follow_user_id = ?';
   $statement = $mysqli->prepare($query);

   // プレースホルダーに値をセット
   $statement->bind_param('sii', $data['updated_at'], $data['follow_id'], $data['follow_user_id']);
   
   // 実行
   $response = $statement->execute();

   // SQLエラーの場合->エラー表示
   if ($response === false) {
        echo 'エラーメッセージ：' . $mysqli->error . "\n";
   }

   $mysqli->close();
   $statement->close();

   return $response;
}