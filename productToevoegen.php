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
        <h1>Product toevoegen</h1>
        <form action="productToevoegen.php" method="POST">
            <label for="productnaam">Productnaam</label>
            <input type="text" name="productnaam" id="productnaam" required>
            <label for="fietstype">Fietstype</label>
            <input type="text" name="fietstype" id="fietstype" required>
            <label for="prijs">Prijs</label>
            <input type="number" name="prijs" id="prijs" step="0.01">
            <label for="voorraad">voorraad</label>
            <input type="number" name="voorraad" id="voorraad">
            <input type="submit" id="btn" value="Product toevoegen" name="productToevoegen">
        </form>
        <?php
            if(isset($_POST['productToevoegen'])){
                $productnaam = $_POST['productnaam'];
                $fietstype = $_POST['fietstype'];
                $prijs = $_POST['prijs'];
                $voorraad = $_POST['voorraad'];

                $check_sql = $conn->prepare("SELECT * FROM producten WHERE productnaam = ?");
                $check_sql->bind_param("s", $productnaam);
                $check_sql->execute();
                $check_result = $check_sql->get_result();

                if ($check_result->num_rows > 0) {
                    echo "Product already exists";
                } else {
                    $sql = $conn->prepare("INSERT INTO producten (productnaam, fietstype, prijs, voorraad) VALUES (?, ?, ?, ?)");
                    $sql->bind_param("ssdd", $productnaam, $fietstype, $prijs, $voorraad);
                    if($sql->execute()){
                        echo "Product toegevoegd";
                    } else {
                        echo "Error: " . $sql->error;
                    }
                }
            }
        ?>
        <h1>Product voorraad aanpassen</h1>
        <form action="productToevoegen.php" method="POST">
            <label for="product_id">Productnaam</label>
            <input list="suggestions" type="text" name="product_id" id="product_id" required>
            <datalist id="suggestions">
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
            <label for="voorraad">Voorraad</label>
            <input type="number" name="voorraad" id="voorraad" required>
            <input type="submit" id="btn" value="Voorraad aanpassen" name="voorraadAanpassen">
        </form>
        <?php
            if(isset($_POST['voorraadAanpassen'])){
                $product_id = $_POST['product_id'];
                $voorraad = $_POST['voorraad'];

                $check_sql = $conn->prepare("SELECT * FROM producten WHERE productnaam = ?");
                $check_sql->bind_param("s", $product_id);
                $check_sql->execute();
                $check_result = $check_sql->get_result();

                if ($check_result->num_rows > 0) {
                    $update_sql = $conn->prepare("UPDATE producten SET voorraad = ? WHERE productnaam = ?");
                    $update_sql->bind_param("is", $voorraad, $product_id);
                    if($update_sql->execute()){
                        echo "Voorraad aangepast";
                    } else {
                        echo "Error: " . $update_sql->error;
                    }
                } else {
                    echo "Product not found";
                }
            }
        ?>
        <h1>Product prijs aanpassen</h1>
        <form action="productToevoegen.php" method="POST">
            <label for="product_id">Productnaam</label>
            <input list="suggestions" type="text" name="product_id" id="product_id" required>
            <datalist id="suggestions">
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
            <label for="prijs">Prijs</label>
            <input type="number" name="prijs" id="prijs" step="0.01" required>
            <input type="submit" id="btn" value="Prijs aanpassen" name="prijsAanpassen">
        </form>
        <?php
            if(isset($_POST['prijsAanpassen'])){
                $product_id = $_POST['product_id'];
                $prijs = $_POST['prijs'];

                $check_sql = $conn->prepare("SELECT * FROM producten WHERE productnaam = ?");
                $check_sql->bind_param("s", $product_id);
                $check_sql->execute();
                $check_result = $check_sql->get_result();

                if ($check_result->num_rows > 0) {
                    $update_sql = $conn->prepare("UPDATE producten SET prijs = ? WHERE productnaam = ?");
                    $update_sql->bind_param("ds", $prijs, $product_id);
                    if($update_sql->execute()){
                        echo "Prijs aangepast";
                    } else {
                        echo "Error: " . $update_sql->error;
                    }
                } else {
                    echo "Product not found";
                }
            }
        ?>
    </main>
</body>
</html>