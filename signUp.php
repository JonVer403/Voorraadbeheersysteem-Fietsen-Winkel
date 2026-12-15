<?php
    session_start();
    include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aanmelden</title>
    <link rel="stylesheet" href="style/1vooralles.css">
</head>
<body>
    <main>
        <section class="inlogSect">
            <div>
                <h1>Aanmelden</h1>
                <form action="signUp.php" method="post" class="logInOutForm">
                    <label for="gebruikersnaam">Gebruikersnaam</label>
                    <input type="text" name="gebruikersnaam" id="gebruikersnaam" required>
                    <label for="wachtwoord">wachtwoord</label>
                    <input type="password" name="wachtwoord" id="wachtwoord" required>
                    <input type="submit" id="btn" value="Sign up" name="submit">
                </form>
                <?php
                    if(isset($_POST['submit'])){
                        $username = $_POST['gebruikersnaam'];
                        $password = password_hash($_POST['wachtwoord'], PASSWORD_DEFAULT);

                        $check_sql = $conn->prepare("SELECT * FROM gebruikers WHERE gebruikersnaam = ?");
                        $check_sql->bind_param("s", $username);
                        $check_sql->execute();
                        $check_result = $check_sql->get_result();

                        if($check_result->num_rows > 0){
                            echo "Username already exists";
                        } else {
                            $sql = $conn->prepare("INSERT INTO gebruikers (gebruikersnaam, wachtwoord) VALUES (?, ?)");
                            $sql->bind_param("ss", $username, $password);
                            if($sql->execute()){
                                $_SESSION['gebruikersnaam'] = $username;
                                header("Location: index.php");
                                exit();
                            } else {
                                    echo "Error: " . $sql->error;
                            }
                        }
                    }
                ?>
            </div>
        </section>
        <div>
            <p>Heb je al een account? <a href="login.php"><button>Log hier in</button></a></p>
        </div>
    </main>
</body>
</html>