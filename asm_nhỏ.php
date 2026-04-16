<!DOCTYPE html>

<?php

  $is_login_request = $_SERVER["REQUEST_METHOD"] === "POST";

  $is_logged = false;

  $is_correct_username = false;
  $is_correct_password = false;

  if ($is_login_request) {
    $correct_username = "order";
    $correct_password = "123456";

    $username = $_POST["username"];
    $password = $_POST["password"];

    $is_correct_username = $correct_username === $username;
    $is_correct_password = $correct_password === $password;

    
    $is_logged = $is_correct_username && $is_correct_password;
  }
?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=1920, initial-scale=1.0">
  <title>Asm nhỏ</title>
</head>
<body>
    <?php if ($is_logged) { ?>
      <h1>Xin chào order</h1>
    <?php } else { ?>
      <?php if ($is_login_request) { ?>
        <?php if (!$is_correct_username) { ?>
          <p>Người dùng '<?= $username ?>' không tồn tại!</p>
        <?php } elseif (!$is_correct_password) { ?>
          <p>Mật khẩu không đúng!</p>
        <?php } ?>
      <?php } ?>
    
      <form action="" method="post">
        <input type="text" name="username" placeholder="Tên đăng nhập">
        <input type="password" name="password" placeholder="Mật khẩu">
        <button type="submit">Đăng nhập</button>
      </form>

    <?php } ?>
</body>
</html>