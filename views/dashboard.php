<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DropzoneAZ</title>
    <link rel="stylesheet" href="views/style.css">
</head>
<body>
    <div class="container" id="main">
        <h1>ユーザーのプロフィール画像を一括で取り込みます。</h1>
        <div class="list-file">
            <div class="head">
                <h3>ここで画像フォルダを選択してください。</h3>
            </div>
        </div>
        <div class="content">
            <?php foreach ($files as $file) { ?>
            <div class="file-item">
                <img class="free-icon" src="views/layouts/free-icon-1.png" alt="">
                <p>
                    <a href="index.php?page=download&file_id=1"  class="file-name">
                        <?php echo $file->getFileName(); ?>
                    </a>

                    <a href="index.php?page=file_delete&file_id= <?php echo $file->getId(); ?>">
                        <img class="icon-trash" src="views/layouts/trash-solid.svg" alt="">
                    </a>
                </p>
            </div>
            <?php } ?>
            <div class="file-item" id="icon-upload">
                <form action="index.php?page=upload" method="POST" enctype="multipart/form-data" id="form-upload">
                    <label for="select_file">
                        <img class="free-icon" src="views/layouts/plus-solid.svg" title="ファイルを選択">
                    </label>
                    <input type="file" id="select_file" accept=".zip" name="file" class="hidden" value="">
                </form>
            </div>
        </div>
    </div>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script>
        $('#select_file').on('change', function () {
            $('#form-upload').submit ();
        });
    </script>
</body>
</html>