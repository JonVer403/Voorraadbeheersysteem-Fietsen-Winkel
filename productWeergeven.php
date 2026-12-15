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
        <a href="index.php"><button class="button">Home</button></a>
    </header>
    <main>
        <h1>Producten weergeven</h1>
        <h3>Filters</h3>
        <form action="">
            <label for="fietstype">Fietstype</label>
            <input list="fietstypeSuggestions" type="text" name="fietstype" id="fietstype">
            <datalist id="fietstypeSuggestions">
                <?php
                    $sql = "SELECT fietstype FROM producten";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . htmlspecialchars($row['fietstype']) . "'>";
                        }
                    }
                ?>
            </datalist>
            <label for="productnaam">Productnaam</label>
            <input list="productnaamSuggestions" type="text" name="productnaam" id="productnaam">
            <datalist id="productnaamSuggestions">
                <?php
                    $sql = "SELECT productnaam FROM producten";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . htmlspecialchars($row['productnaam']) . "'>";
                        }
                    }
                ?>
            </datalist>
            <label for="minPrijs">Minimale prijs</label>
            <input type="number" name="minPrijs" id="minPrijs" step="0.01">
            <label for="maxPrijs">Maximale prijs</label>
            <input type="number" name="maxPrijs" id="maxPrijs" step="0.01">
            <input type="submit" value="Filteren">
        </form>
        <table>
            <thead>
                <tr>
                    <th>Productnaam</th>
                    <th>Fietstype</th>
                    <th>Prijs</th>
                    <th>Voorraad</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql = "SELECT * FROM producten";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['productnaam']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['fietstype']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['prijs']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['voorraad']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>Geen producten gevonden</td></tr>";
                    }
                ?>
            </tbody>
    </main>
</body>
</html>