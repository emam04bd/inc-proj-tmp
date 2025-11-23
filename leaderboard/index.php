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
    <title>Leaderboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <ul id="nav">
        <li><a href="../">Home</a></li>
        <li><a href="../enter">Play</a></li>
        <li><a href="../register">Register</a></li>
    </ul>
    <h1>Leaderboard</h1>
    
</body>
</html>

<?php
    $sql = "SELECT handle, win, loss, rating FROM leaderboard ORDER BY rating DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr><th>Rank</th><th>Handle</th><th>Wins</th><th>Losses</th><th>Rating</th></tr>";

        $rank = 1; 

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $rank . "</td>"; 
            echo "<td>" . htmlspecialchars($row['handle']) . "</td>";
            echo "<td>" . $row['win'] . "</td>";
            echo "<td>" . $row['loss'] . "</td>";
            echo "<td>" . $row['rating'] . "</td>"; 
            echo "</tr>";
            $rank++;
        }

        echo "</table>";
    } 

    $conn->close();
 ?>