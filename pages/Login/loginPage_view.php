<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="../../src/output.css">
</head>
<body>
<?php include dirname(__DIR__, 2) . '/navigation.php'; ?>

<form action="loginPage_bewerk.php" method="post">
<label>email</label><input type="email" name="email">
<label>password</label><input type="password" name="password">

    <button type="submit">Login</button>
</form>

<script src="../../node_modules/flowbite/dist/flowbite.min.js" defer></script>
</body>
</html>