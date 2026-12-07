<!DOCTYPE html>
<html>
<head>
    <title>My Learning Resources</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php

$resources = [
    [
        "title" => "HTML Reference",
        "description" => "Learn HTML step by step.",
        "image" => "images/html.png",
        "alt" => "HTML code on a screen",
        "category" => "Documentation"
    ],
    [
        "title" => "CSS Layout Guide",
        "description" => "Learn CSS Flexbox and Grid.",
        "image" => "images/css.png",
        "alt" => "CSS layout diagram",
        "category" => "Guide"
    ],
    [
        "title" => "PHP Basics",
        "description" => "Learn PHP programming basics.",
        "image" => "images/php.png",
        "alt" => "PHP programming code",
        "category" => "Practice"
    ]
];

?>

<?php foreach ($resources as $resource): ?>

    <article class="resource">
        <h3><?= $resource["title"] ?></h3>

        <p><?= $resource["description"] ?></p>

        <img src="<?= $resource["image"] ?>"
             alt="<?= $resource["alt"] ?>">

        <span><?= $resource["category"] ?></span>
    </article>

<?php endforeach; ?>
