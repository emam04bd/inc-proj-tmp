<?php
    include("../database.php");
    $sql = "UPDATE leaderboard SET cur_state=0 WHERE cur_state=1";
    $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <ul id="nav">
        <li><a href="../">Home</a></li>
        <li><a href="../enter">Play</a></li>
        <li><a href="../leaderboard">Leaderboard</a></li>
    </ul>
    <main>
        <form method="post">
            <h1>Register</h1>
            <label for="handle">Handle: </label>
            <input type="text" name="handle" required>
            <br><br>
            <label for="password">Password: </label>
            <input type="password" name="password" required>
            <br><br>
            <label for="confirm">Confirm Password: </label>
            <input type="password" name="confirm" required>
            <br><br>
            <button type="submit" name="submit">Register</button>
        </form>
    </main>
</body>
</html>

<?php
if (isset($_POST["submit"])) {
    $handle = $_POST["handle"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];
    $win = 0;
    $loss = 0; 
    $rating = 0;
    $cur_state = 0;

    $handle_stmt = $conn->prepare("SELECT handle FROM leaderboard WHERE handle = ?");
    $handle_stmt->bind_param("s", $handle);
    $handle_stmt->execute();
    $result = $handle_stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<p class='error'>Handle already exists</p>";
    } else if ($password != $confirm) {
        echo "<p class='error'>Passwords did not match</p>";
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO leaderboard (handle, pass, win, loss, rating, cur_state) VALUES (?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("ssiiii", $handle, $password, $win, $loss, $rating, $cur_state);
        
        if ($insert_stmt->execute()) {
            echo "<p class='success'>Registration Successful</p>";
        } else {
            echo "Error: " . $insert_stmt->error; 
        }

        $insert_stmt->close();
    }

    $handle_stmt->close(); 
}

$conn->close();
?>