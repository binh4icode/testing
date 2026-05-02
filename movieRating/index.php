<?php
include "db.php";

// Reset all votes
if (isset($_GET['reset'])) {
    $conn->query("UPDATE movieTB SET votes = 0");
    header("Location: index.php");
    exit();
}

// Handle vote
if (isset($_GET['vote'])) {
    $id = (int) $_GET['vote'];
    $conn->query("UPDATE movieTB SET votes = votes + 1 WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Get all movies
$result = $conn->query("SELECT * FROM movieTB ORDER BY votes DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: linear-gradient(to right, #eef2ff, #f8fafc);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #1e3a8a;
        }

        .movie-grid {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            gap: 25px;
            max-width: 1100px;
            margin: auto;
        }

        .movie-card {
            width: 400px;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
            
        }

        .movie-card:hover {
            transform: translateY(-6px);
        }

        .movie-card img {
            width: 100%;
            height: 330px;
            object-fit: cover;
        }

        .movie-info {
            padding: 18px;
            text-align: center;
        }

        .movie-info h2 {
            margin: 0 0 10px;
            font-size: 22px;
        }

        .votes {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .vote-btn {
            display: inline-block;
            text-decoration: none;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 16px;
            transition: 0.3s;
        }

        .vote-btn:hover {
            background: #1d4ed8;
        }

        .top-movie {
            text-align: center;
            margin-bottom: 30px;
            font-size: 20px;
            color: #111827;
        }
    </style>
</head>
<body>
    <h1>Movie Voting</h1>
    <div style="text-align:center; margin-bottom:20px;">
        <a class="vote-btn" href="index.php?reset=1">Reset Votes</a>
    </div>
    <?php
// Find top movie
$top = $conn->query("SELECT * FROM movieTB ORDER BY votes DESC LIMIT 1");
$topMovie = $top->fetch_assoc();

if ($topMovie && $topMovie['votes'] > 0) {
    echo "<div class='top-movie'>🏆 Top Movie: <strong>" . htmlspecialchars($topMovie['title']) . "</strong> (" . $topMovie['votes'] . " votes)</div>";
}
?>
    <div class="movie-grid">
    <?php $rank = 1; ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="movie-card">
            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">

            <div class="movie-info">
                <h3>Rank #<?php echo $rank; ?></h3>
                <h2><?php echo htmlspecialchars($row['title']); ?></h2>

                <div class="votes">
                    Votes: <?php echo $row['votes']; ?>
                </div>

                <a class="vote-btn" href="index.php?vote=<?php echo $row['id']; ?>">
                    👍 Vote
                </a>
            </div>
        </div>
            <?php $rank++; ?>
    <?php } ?>
</div>
</body>
</html>