<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <h1>入力内容</h1>

        <div class="card">
            <?php
            function h($value)
            {
                return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
            }

            $name = "";
            $age = "";
            $phone = "";
            $email = "";
            $address = "";
            $question = "";
            $gender = "";

            if (isset($_POST["user_name"])) {
                $name = $_POST["user_name"];
            }
            if (isset($_POST["age"])) {
                $age = $_POST["age"];
            }
            if (isset($_POST["phone"])) {
                $phone = $_POST["phone"];
            }
            if (isset($_POST["email"])) {
                $email = $_POST["email"];
            }
            if (isset($_POST["address"])) {
                $address = $_POST["address"];
            }
            if (isset($_POST["question"])) {
                $question = $_POST["question"];
            }
            if (isset($_POST["gender"])) {
                $gender = $_POST["gender"];
            }

            $errors = [];

            $nameTrim = trim($name);
            if ($nameTrim === "" || !preg_match('/^[\p{Hiragana}\p{Katakana}\p{Han}a-zA-Z\x{3000}\s]+$/u', $nameTrim)) {
                $errors[] = "名前はひらがな、カタカナ、漢字、英字のみ使用できます";
            }

            $ageTrim = trim($age);
            if ($ageTrim === "" || !ctype_digit($ageTrim)) {
                $errors[] = "年齢は0から150の間で入力してください";
            } else {
                $ageNum = (int) $ageTrim;
                if ($ageNum < 0 || $ageNum > 150) {
                    $errors[] = "年齢は0から150の間で入力してください";
                }
            }

            if ($phone === "" || !preg_match('/^[0-9\-]+$/', $phone)) {
                $errors[] = "電話番号は半角数字とハイフンのみ使用できます";
            }

            if ($email === "" || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $errors[] = "メールアドレスの形式が正しくありません";
            }

            $addressTrim = trim($address);
            if ($addressTrim === "" || !preg_match('/^[\p{Hiragana}\p{Katakana}\p{Han}a-zA-Z0-9\x{3000}\s\-]+$/u', $addressTrim)) {
                $errors[] = "住所はひらがな、カタカナ、漢字、英字、数字、ハイフンのみ使用できます。";
            }
            ?>

            <?php if (!empty($errors)): ?>
                <div class="errors">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo h($error); ?></p>
                    <?php endforeach; ?>
                </div>
                <a class="back-link" href="form.php">入力画面に戻る</a>
            <?php else: ?>
                <p>名前: <?php echo h($name); ?></p>
                <p>年齢: <?php echo h($ageTrim); ?></p>
                <p>電話番号: <?php echo h($phone); ?></p>
                <p>メールアドレス: <?php echo h($email); ?></p>
                <p>住所: <?php echo h($address); ?></p>
                <p>質問: <?php echo h($question); ?></p>
                <p>性別: <?php echo h($gender); ?></p>
                <a class="back-link" href="form.php">フォームに戻る</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
