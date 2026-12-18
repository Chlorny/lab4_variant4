<?php
$page = $_GET["page"] ?? "main";

if ($page != "main" && $page != "about") {
    $page = "main";
}

$file = __DIR__ . "/" . $page . ".txt";

if (isset($_POST["save"])) {
    file_put_contents($file, $_POST["text"]);
}

if (isset($_POST["add"])) {
    file_put_contents($file, "\n" . $_POST["newtext"], FILE_APPEND);
}

$text = file_get_contents($file);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <title>лабораторна робота 4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Редагування вмісту сайту</h1>

<a href="?page=main">Головна</a>
<a href="?page=about">Про сайт</a>

<p class="content"><?php echo htmlspecialchars($text); ?></p>

<h2>Редагування тексту</h2>

<form method="POST">
    <textarea name="text"><?php echo htmlspecialchars($text); ?></textarea>
    <button name="save">Зберегти зміни</button>
</form>

<h2>Додавання тексту</h2>

<form method="POST">
    <textarea name="newtext" required></textarea>
    <button name="add">Додати текст</button>
</form>

</body>
</html>