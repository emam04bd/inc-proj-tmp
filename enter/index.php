<?php
include("../database.php");

function getCurrentPlayerCount($conn) {
    $sql = "SELECT handle FROM leaderboard WHERE cur_state = 1";
    $result = $conn->query($sql);
    return $result->num_rows;
}

$num = getCurrentPlayerCount($conn);

if ($num == 2) {
    header("Location: ../game");
    exit();
}

if (isset($_POST["enter"])) {
    $handle = $_POST["handle"];
    $pass = $_POST["password"];
    $stmt = $conn->prepare("SELECT pass, cur_state FROM leaderboard WHERE handle = ?");
    $stmt->bind_param("s", $handle);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "<p class='error'>Handle doesn't exist</p>";
    } else {
        $row = $result->fetch_assoc();
        if ($row['pass'] != $pass) {
            echo "<p class='error'>Wrong password</p>";
        } else if ($row['cur_state'] == 1) {
            echo "<p class='error'>One player cannot play as both</p>";
        } else {
            $update_stmt = $conn->prepare("UPDATE leaderboard SET cur_state = 1 WHERE handle = ?");
            $update_stmt->bind_param("s", $handle);
            $update_stmt->execute();
            $update_stmt->close();
            $num = getCurrentPlayerCount($conn);

            if ($num == 2) {
                header("Location: ../game");
                exit();
            }
        }
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <ul id="nav">
        <li><a href="../">Home</a></li>
        <li><a href="../register">Register</a></li>
        <li><a href="../leaderboard">Leaderboard</a></li>
    </ul>
    <main> 
        <form method='post'>
            <?php
                echo "<h1>Player " . ($num + 1) . "</h1>";
            ?>  
            <label for="handle">Handle: </label>
            <input type="text" name="handle" required>
            <br><br>
            <label for="password">Password: </label>
            <input type="password" name="password" required>
            <br><br>
            <button type="submit" name="enter">Enter</button>
        </form>
    </main>
</body>
</html>
