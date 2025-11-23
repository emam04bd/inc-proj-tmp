<?php
    include("database.php");
    $sql = "UPDATE leaderboard SET cur_state=0 WHERE cur_state=1";
    $conn->query($sql);
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Tic Tac Toe</h1>
        <div id="link-container">
            <a href="enter">Play</a>
            <a href="register">Register</a>
            <a href="leaderboard">Leaderboard</a>
        </div>   
    </main>
</body>
</html>
<?php
    $conn->close();
 ?>