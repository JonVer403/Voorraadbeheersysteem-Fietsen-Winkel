<?php
    require 'auth.php';
    include 'connection.php';

    $username = $_SESSION['gebruikersnaam'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/1vooralles.css">
</head>
<body>
    <header>
        <a href="logout.php"><button class="button">uitloggen</button></a>
    </header>
    <main>
        <h1>success</h1>

            <a href="productToevoegen.php"><button class="button">producten toevoegen en aanpassen</button></a>
            <a href="productWeergeven.php"><button class="button">producten weergeven</button></a>

    </main>
</body>
</html>