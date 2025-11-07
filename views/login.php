<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DropzoneAZ</title>
    <link rel="stylesheet" href="views/style.css">
</head>
<body>
    <div id="form-login" class="container">
        <form action="index.php?page=post_login" method="post" id="login-form">
            <h3>ログイン</h3>
            <br>
            <input type="text" name="email" class="form-control" placeholder="ユーザ名">
            <br>
            <input type="password" name="password" class="form-control" placeholder="パスワード">
            <br>
            <button class="btn-primary">ログイン</button>
            <a href="index.php?page=register">登録する</a>
        </form>
    </div>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.9/jquery.validate.min.js" type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $("#login-form").validate({
                onfocusout: false,
                onkeyup: false,
                onclick: false,
                rules: {
                    "email": {
                        required: true,
                        maxlength: 255
                    },
                    "password": {
                        required: true,
                        maxlength: 255
                    }
                },
                messages: {
                    "email": {
                        required: "ユーザ名を入力してください。",
                        maxlength: "最大255文字"
                    },
                    "password": {
                        required: "パスワードを入力してください。",
                        maxlength: "最大255文字"
                    }
                }
            });
        });
    </script>
</body>
</html>