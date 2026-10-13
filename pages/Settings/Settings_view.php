<?php

//
//session_start();
//
//if($_SESSION['loggedIn'] == true){
//
//    $user = GetUser($_SESSION['id']);
//    echo "you are logged in as ";
//    echo $user['display_name'];
//
//
//}
//
//
//?>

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
<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>
<section class="bg-amber-100 h-screen flex flex-col">
    <main class="flex-8">

    </main>
    <?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</section>

<script src="../../node_modules/flowbite/dist/flowbite.min.js" defer></script>
</body>
</html>