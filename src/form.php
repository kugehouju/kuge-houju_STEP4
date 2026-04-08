<?php
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <h1>フォーム入力</h1>

        <div class="card">
            <form action="confirm.php" method="post">
                <div class="field">
                    <label for="inp-user-name">名前:</label>
                    <div class="input-row">
                        <input type="text" id="inp-user-name" name="user_name">
                    </div>
                </div>
                <div class="field">
                    <label for="age">年齢:</label>
                    <div class="input-row">
                        <input type="text" id="age" name="age">
                    </div>
                </div>
                <div class="field">
                    <label for="phone">電話番号:</label>
                    <div class="input-row">
                        <input type="text" id="phone" name="phone">
                    </div>
                </div>
                <div class="field">
                    <label for="email">メールアドレス:</label>
                    <div class="input-row">
                        <input type="email" id="email" name="email">
                    </div>
                </div>
                <div class="field">
                    <label for="address">住所:</label>
                    <div class="input-row">
                        <input type="text" id="address" name="address">
                    </div>
                </div>
                <div class="field">
                    <label for="question">質問:</label>
                    <div class="input-row">
                        <input type="text" id="question" name="question">
                    </div>
                </div>
                <div class="field">
                    <label for="gender">性別:</label>
                    <div class="input-row">
                        <select id="gender" name="gender"">
                            <option value="男性">男性</option>
                            <option value="女性">女性</option>
                            <option value="その他">その他</option>
                        </select>
                    </div>
                </div>
                <div class="actions">
                    <button type="submit">送信</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
