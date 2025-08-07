<?php
session_start();

// Inisialisasi kartu
$colors = ['red', 'blue', 'green', 'yellow'];
$shapes = ['square', 'triangle', 'oval', 'circle'];

if (!isset($_SESSION['deck'])) {
    $deck = [];
    foreach ($colors as $color) {
        foreach ($shapes as $shape) {
            $deck[] = ['color' => $color, 'shape' => $shape];
            $deck[] = ['color' => $color, 'shape' => $shape];
        }
    }
    shuffle($deck);
    $_SESSION['deck'] = $deck;
    $_SESSION['revealed'] = array_fill(0, 32, false);
    $_SESSION['player'] = 1;
    $_SESSION['p1_score'] = 0;
    $_SESSION['p2_score'] = 0;
    $_SESSION['last_pick'] = [];
    $_SESSION['lock'] = false;
}

// Ambil data dari session
$deck = $_SESSION['deck'];
$revealed = &$_SESSION['revealed'];
$player = &$_SESSION['player'];
$p1_score = &$_SESSION['p1_score'];
$p2_score = &$_SESSION['p2_score'];
$last_pick = &$_SESSION['last_pick'];
$lock = &$_SESSION['lock'];

// Proses logic setelah dua kartu dipilih
if ($lock === true) {
    $a = $deck[$last_pick[0]];
    $b = $deck[$last_pick[1]];

    if ($a['color'] === $b['color'] && $a['shape'] === $b['shape']) {
        $revealed[$last_pick[0]] = true;
        $revealed[$last_pick[1]] = true;
        if ($player == 1) {
            $p1_score++;
        } else {
            $p2_score++;
        }
        // Tidak ganti giliran
    } else {
        // Ganti giliran
        $player = $player == 1 ? 2 : 1;
    }

    $last_pick = [];
    $lock = false;
} elseif (isset($_POST['pick'])) {
    $pick = (int)$_POST['pick'];

    if (!$revealed[$pick] && count($last_pick) < 2 && !in_array($pick, $last_pick)) {
        $last_pick[] = $pick;
    }

    if (count($last_pick) == 2) {
        $lock = true;
    }
}

// Tombol reset game
if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Tampilkan board
echo "<h2>Memory Game - 2 Pemain</h2>";
echo "<p>Pemain saat ini: <strong>Player $player</strong></p>";
echo "<p>Skor: Player 1 = $p1_score, Player 2 = $p2_score</p>";

echo "<form method='post'><table border='1' cellpadding='10'>";

for ($i = 0; $i < 32; $i++) {
    if ($i % 8 == 0) echo "<tr>";

    echo "<td>";
    if ($revealed[$i] || in_array($i, $last_pick)) {
        echo $deck[$i]['color'] . " " . $deck[$i]['shape'];
    } else {
        echo "<button name='pick' value='$i'>Pilih</button>";
    }
    echo "</td>";

    if ($i % 8 == 7) echo "</tr>";
}

echo "</table><br>";
echo "<button name='reset'>Reset Game</button>";
echo "</form>";

// Cek apakah permainan selesai
if (array_sum($revealed) == 32) {
    echo "<h3>Permainan Selesai!</h3>";
    if ($p1_score > $p2_score) {
        echo "<p><strong>Pemain 1 menang!</strong></p>";
    } elseif ($p2_score > $p1_score) {
        echo "<p><strong>Pemain 2 menang!</strong></p>";
    } else {
        echo "<p><strong>Seri!</strong></p>";
    }
}
?>
