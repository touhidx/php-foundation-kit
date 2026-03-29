<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo</title>

    <style>

    </style>
</head>

<body>

    <!-- 24march associative arrays  -->

    <?php
    $infoBooks = [
        [
            'name' => 'chokher bali',
            'author' => 'robindhonath',
            'parcheseUrl' => 'https://example.com'
        ],
        [
            'name' => 'ognibina',
            'author' => 'kazi nuzrul islam',
            'parcheseUrl' => 'https://example.com'
        ],
        [
            'name' => 'happy ending ',
            'author' => "someone i don't know",
            'parcheseUrl' => 'https://example.com'
        ]
    ];
    ?>


    <ul>
        <?php
        foreach ($infoBooks as $bookinfo) : ?>

            <li>
                <?php echo $bookinfo['name']; ?>
            </li>

        <?php endforeach ?>

    </ul>





    <!-- //ramadan 3 laracast practice session -->



    <h1>Recommended books</h1>
    <?php
    $books = [
        "The dark matter",
        "Mohammad sa.",
        "the maine camph"
    ]
    ?>

    <ul>
        <?php
        foreach ($books as $book) {
            // echo "<li>" . $book . "™" . "</li>";
            echo "<li>{$book}™</li>";
        }
        ?>

        <?php foreach ($books as $book) : ?>
            <li><?php echo $book ?></li>
        <?php endforeach ?>

    </ul>



    <!-- old codes -->
    <?php
    $book = "dark matter";
    $read = false;

    if ($read) {
        $message = "You have read $book";
    } else {
        $message = "You don't read the $book";
    };

    ?>
    <h1>

        <?php echo $message; ?>
    </h1>
</body>

</html>