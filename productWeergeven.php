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
        <form action="productWeergeven.php" method="POST" autocomplete="off">
            <label for="fietstype">Fietstype</label>
        <select name="fietstype" id="fietstype" onchange="document.getElementById('productnaam').value = ''; this.form.submit();">
            <option value="">Kies fietstype</option>
                <?php
                $sql = "SELECT DISTINCT fietstype FROM producten";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                        $selectedValue = isset($_POST['fietstype']) ? $_POST['fietstype'] : '';
                        $type = $row['fietstype'];
                        $selected = $selectedValue === $type ? ' selected' : '';
                        echo "<option value='" . htmlspecialchars($type) . "'" . $selected . ">"
                            . htmlspecialchars($type) . "</option>";
                        }
                    }
                ?>
            </select>
            <label for="productnaam">Productnaam</label>
            <input list="productnaamSuggestions" type="text" name="productnaam" id="productnaam"
                   value="<?php echo isset($_POST['productnaam']) ? htmlspecialchars($_POST['productnaam']) : ''; ?>">
            <datalist id="productnaamSuggestions">
                <?php
                    $selectedFietstype = isset($_POST['fietstype']) ? trim($_POST['fietstype']) : '';

                    if ($selectedFietstype !== '') {
                        $productSql = "SELECT DISTINCT productnaam FROM producten WHERE fietstype = ?";
                        $productStatement = $conn->prepare($productSql);
                        $productStatement->bind_param("s", $selectedFietstype);
                        $productStatement->execute();
                        $productResult = $productStatement->get_result();
                    } else {
                        $productResult = $conn->query("SELECT DISTINCT productnaam FROM producten");
                        $productStatement = null;
                    }

                    if ($productResult->num_rows > 0) {
                        while($row = $productResult->fetch_assoc()) {
                            echo "<option value='" . htmlspecialchars($row['productnaam']) . "'>";
                        }
                    }

                    if ($productStatement !== null) {
                        $productStatement->close();
                    }
                ?>
            </datalist>
            <label for="minPrijs">Minimale prijs</label>
            <input type="number" name="minPrijs" id="minPrijs" step="0.01"
                   value="<?php echo isset($_POST['minPrijs']) ? htmlspecialchars($_POST['minPrijs']) : ''; ?>">
            <label for="maxPrijs">Maximale prijs</label>
            <input type="number" name="maxPrijs" id="maxPrijs" step="0.01"
                   value="<?php echo isset($_POST['maxPrijs']) ? htmlspecialchars($_POST['maxPrijs']) : ''; ?>">
            <input type="submit">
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
                    $conditions = [];
                    $params = [];
                    $types = '';

                    $fietstype = isset($_POST['fietstype']) ? trim($_POST['fietstype']) : '';
                    $productnaam = isset($_POST['productnaam']) ? trim($_POST['productnaam']) : '';
                    $minPrijs = isset($_POST['minPrijs']) ? trim($_POST['minPrijs']) : '';
                    $maxPrijs = isset($_POST['maxPrijs']) ? trim($_POST['maxPrijs']) : '';

                    if ($fietstype !== '') {
                        $conditions[] = 'fietstype LIKE ?';
                        $params[] = '%' . $fietstype . '%';
                        $types .= 's';
                    }

                    if ($productnaam !== '') {
                        $conditions[] = 'productnaam LIKE ?';
                        $params[] = '%' . $productnaam . '%';
                        $types .= 's';
                    }

                    if ($minPrijs !== '' && is_numeric($minPrijs)) {
                        $conditions[] = 'prijs >= ?';
                        $params[] = (float) $minPrijs;
                        $types .= 'd';
                    }

                    if ($maxPrijs !== '' && is_numeric($maxPrijs)) {
                        $conditions[] = 'prijs <= ?';
                        $params[] = (float) $maxPrijs;
                        $types .= 'd';
                    }

                    $sql = 'SELECT * FROM producten';
                    if (!empty($conditions)) {
                        $sql .= ' WHERE ' . implode(' AND ', $conditions);
                    }

                    $statement = $conn->prepare($sql);
                    if (!empty($params)) {
                        $statement->bind_param($types, ...$params);
                    }
                    $statement->execute();
                    $result = $statement->get_result();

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
                    $statement->close();
                ?>
            </tbody>
        </table>
    </main>
</body>
</html>