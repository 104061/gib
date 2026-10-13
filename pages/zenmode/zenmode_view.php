<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Zenmode | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
</head>
<body>
<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<section class="bg-amber-100">
    <hero>
        <div
                class="hero min-h-screen"
                style="background-image: url(https://img.daisyui.com/images/stock/photo-1507358522600-9f71e620c44e.webp);"
        >
            <div class="hero-overlay"></div>
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                    <h1 class="mb-5 text-8xl text-green-200 font-bold">GIB-FIT</h1>
                    <p class="mb-5">
                        De ruimte voor jouw gezondheid!
                    </p>
                    <button class="btn no-underline shadow-none text-black capitalize transition-colors duration-300 transform border-amber-100 bg-amber-100 hover:bg-amber-300 focus:outline-none focus:ring-0 focus:shadow-none">FiTrack</button>
                    <button class="btn no-underline shadow-none text-white capitalize transition-colors duration-300 transform border-violet-950 bg-violet-950 hover:bg-violet-900 focus:outline-none focus:ring-0 focus:shadow-none">TracKcal</button>
                </div>
            </div>
        </div>
    </hero>
</section>
    <?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</body>
</html>