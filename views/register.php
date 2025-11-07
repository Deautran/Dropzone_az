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
        <form action="index.php?page=post_register" method="post" id="register-form">
            <h3>登録する</h3>
            <br>
            <input type="text" name="email" class="form-control" placeholder="ユーザ名">
            <br>
            <input type="password" id="password" name="password" class="form-control" placeholder="パスワード">
            <br>
            <input type="password" name="re_password" class="form-control" placeholder="パスワード再設定">
            <br>
            <button class="btn-primary">登録する</button>
        </form>
    </div>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.9/jquery.validate.min.js" type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $("#register-form").validate({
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
                    },
                    "re_password": {
                        required: true,
                        maxlength: 255,
                        equalTo: "#password"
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
                    },
                    "re_password": {
                        required: "パスワードを入力してください。",
                        maxlength: "最大255文字",
                        equalTo: "パスワードをもう一度確認してください"
                    }
                }
            });
        });
    </script>
</body>
</html>