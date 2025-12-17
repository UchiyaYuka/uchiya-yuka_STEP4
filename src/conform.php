<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>フォーム入力</title>
        <link rel="stylesheet" href="style.css">
    </head>

<body>
    <h2>フォーム入力</h2>
    <?php
    if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST["name"] ?? '';
    $age = $_POST["age"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $email = $_POST["email"] ?? '';
    $address = $_POST["address"] ?? '';
    $question = $_POST["question"] ?? '';  
    $gender = $_POST["gender"] ?? '';
    $genderList = [
        'male' => '男性',
        'female' => '女性',
        'notanswer' => '回答しない',
    ];
    

    if(!preg_match('/^[a-zA-Zぁ-んァ-ヶー一-龠\s]+$/u',$name)){
        echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
    }elseif(!is_numeric($age) || $age < 0 || $age > 150){
        echo "<p>>年齢は0から150の間で入力してください。</p>";
    }elseif(!preg_match("/^[0-9-]+$/D",$phone)){
        echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "<p>メールアドレスの形式が正しくありません。</p>";
    }elseif(!preg_match ('/^[a-zA-Zぁ-んァ-ヶー一-龠\s]+$/u',$address)){
        echo "<p>>住所はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
    }else{
        //入力画面の表示
        echo"<p>名前:".htmlspecialchars($name,ENT_QUOTES,'UTF-8')."</p>";
        echo"<p>年齢:".htmlspecialchars($phone,ENT_QUOTES,'UTF-8')."</p>";
        echo"<p>電話番号:".htmlspecialchars($phone,ENT_QUOTES,'UTF-8')."</p>";
        echo"<p>メールアドレス:".htmlspecialchars($email,ENT_QUOTES,'UTF-8')."</p>";
        echo"<p>住所:".htmlspecialchars($address,ENT_QUOTES,'UTF-8')."</p>";
        echo"<p>質問:".nl2br(htmlspecialchars($question,ENT_QUOTES,'UTF-8'))."</p>";
        echo"<p>性別:".$genderList[$gender](htmlspecialchars($question,ENT_QUOTES,'UTF-8'))."</p>";
        }
    }
    ?>
</body>
</html>