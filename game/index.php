<?php
    include("../database.php");
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Tic Tac Toe</title>
</head>
<body>
    <div class="container">
        <h1>Tic Tac Toe</h1>
        <div id="players">
            <?php
                $sql = "SELECT handle FROM leaderboard WHERE cur_state = 1";
                $result = $conn->query($sql);
                $cnt = 1;
                while ($row = $result->fetch_assoc()) {
                    if($cnt == 1) {
                        $player1 = htmlspecialchars($row['handle']);
                        echo "<div id='player1'>" . $player1 . " X</div>";
                    } else if($cnt == 2){
                        $player2 = htmlspecialchars($row['handle']);
                        echo "<div id='player2'>0 " . $player2 . "</div>";
                    }
                    $cnt++;
                }
             ?>
        </div>
        <div id="board">
            <div class="cell" data-index="0"></div>
            <div class="cell" data-index="1"></div>
            <div class="cell" data-index="2"></div>
            <div class="cell" data-index="3"></div>
            <div class="cell" data-index="4"></div>
            <div class="cell" data-index="5"></div>
            <div class="cell" data-index="6"></div>
            <div class="cell" data-index="7"></div>
            <div class="cell" data-index="8"></div>
        </div>
        <form id="form" method="post">
            <?php
                echo "<button id='player1-btn' class='btn' type='submit' name='player1'>{$player1} won</button>";
                echo "<button id='player2-btn' class='btn' type='submit' name='player2'>{$player2} won</button>";
                echo "<button id='draw-btn' class='btn' type='submit' name='draw'>Draw</button>";
             ?>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>
<?php
    if(isset($_POST["player1"])) {
        $sql = "UPDATE leaderboard SET rating = rating + 1, win = win + 1 WHERE handle = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $player1); 
        $stmt->execute();
        $stmt->close();
        $sql = "UPDATE leaderboard SET rating = rating - 1, loss = loss + 1 WHERE handle = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $player2); 
        $stmt->execute();
        $stmt->close();
        $conn->close();
        header("Location: ../");
        exit();
    } 
    if(isset($_POST["player2"])) {
        $sql = "UPDATE leaderboard SET rating = rating + 1, win = win + 1 WHERE handle = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $player2); 
        $stmt->execute();
        $stmt->close();
        $sql = "UPDATE leaderboard SET rating = rating - 1, loss = loss + 1 WHERE handle = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $player1); 
        $stmt->execute();
        $stmt->close();
        $conn->close();
        header("Location: ../");
        exit();
    }
    if(isset($_POST["draw"])) {
        $conn->close();
        header("Location: ../");
        exit();
    }
 ?>