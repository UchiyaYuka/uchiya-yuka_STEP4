<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>フォーム入力</title>
        <link rel="stylesheet" href="style.css">
    </head>

<body>
    <header>
        <h1>フォーム入力</h1>
    </header>
    <main>
       <form action="/conform.php" method="post">
        <label for="name">名前</label><br>
        <input type="text" id="name" name="name">
        <br>
        <label for="age">年齢</label><br>
        <input type="text" id="age" name="age" min="0" max="150">
        <br>
        <label for="phone">電話番号</label><br>
        <input type="text" id="phone" name="phone">
        <br>
        <label for="email">メールアドレス</label><br>
        <input type="text" id="email" name="email">
        <br>
        <label for="address">住所</label><br>
        <input type="text" id="address" name="address">
        <br>
        <label for="question">質問</label><br>
        <input type="text" id="question" name="question">
        <br>
        <label for="gender">性別</label><br>
        <select id="gender" name="gender">
            <option value="male">男性</option>
            <option value="female">女性</option>
            <option value="notanswer">回答しない</option>
        </select><br>
        <button type="submit">送信</button>
       </form>
    </main>
    <footer></footer>
</body>
