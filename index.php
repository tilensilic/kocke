<?php
session_start();
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
$stanje = $_GET['stanje'] ?? 'vnos';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['igraj'])) {
    $_SESSION['igralci'] = [
        [
            'ime' => $_POST['ime1'],
            'priimek' => $_POST['priimek1'],
            'naslov' => $_POST['naslov1']
        ],
        [
            'ime' => $_POST['ime2'],
            'priimek' => $_POST['priimek2'],
            'naslov' => $_POST['naslov2']
        ],
        [
            'ime' => $_POST['ime3'],
            'priimek' => $_POST['priimek3'],
            'naslov' => $_POST['naslov3']
        ]
    ];
    header("Location: index.php?stanje=metanje");
    exit();
}

if ($stanje == 'metanje' || $stanje == 'rezultati') {

    if (!isset($_SESSION['igralci'])) {
        header("Location: index.php");
        exit();
    }

    $uporabniki = [];
    $max_vsota = 0;
    $zmagovalci = [];

    foreach ($_SESSION['igralci'] as $u) {

        $kocke = [rand(1,6), rand(1,6), rand(1,6)];
        $vsota = array_sum($kocke);

        $podatki = [
            'ime' => htmlspecialchars($u['ime']),
            'priimek' => htmlspecialchars($u['priimek']),
            'naslov' => htmlspecialchars($u['naslov']),
            'kocke' => $kocke,
            'vsota' => $vsota
        ];

        $uporabniki[] = $podatki;

        if ($vsota > $max_vsota) {
            $max_vsota = $vsota;
            $zmagovalci = [$podatki['ime']." ".$podatki['priimek']];
        }
        elseif ($vsota == $max_vsota) {
            $zmagovalci[] = $podatki['ime']." ".$podatki['priimek'];
        }
    }

    $_SESSION['rezultati'] = [
        'uporabniki' => $uporabniki,
        'zmagovalci' => $zmagovalci,
        'max' => $max_vsota
    ];
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Igra s kockami</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<?php if ($stanje == 'vnos'): ?>
    <h1>Igra s kockami</h1>
    <p class="subtitle">
        Vnesi igralce in preveri kdo bo zmagovalec
    </p>
    <form method="POST">

        <?php for ($i = 1; $i <= 3; $i++): ?>
            <div class="player-box">
                <div class="player-number">
                    Igralec <?php echo $i; ?>
                </div>
                <div class="inputs">
                    <input type="text"
                           name="ime<?php echo $i; ?>"
                           placeholder="Ime"
                           required>

                    <input type="text"
                           name="priimek<?php echo $i; ?>"
                           placeholder="Priimek"
                           required>

                    <input type="text"
                           name="naslov<?php echo $i; ?>"
                           placeholder="Naslov"
                           required>
                </div>
            </div>
        <?php endfor; ?>

        <button type="submit" name="igraj" class="btn">
            Vrzi kocke
        </button>
    </form>
<?php endif; ?>

<?php if ($stanje == 'metanje'): ?>
    <div class="loading">
        <img src="dice/dice-anim.gif" alt="Metanje kock">
        <h2>Metanje kock...</h2>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "index.php?stanje=rezultati";
        }, 2000);
    </script>

<?php endif; ?>

<?php if ($stanje == 'rezultati'):

    $r = $_SESSION['rezultati'];

    $razvrsceni_igralci = $r['uporabniki'];
    usort($razvrsceni_igralci, function($a, $b) {
        return $b['vsota'] - $a['vsota'];
    });

?>
    <h1>Rezultati igre</h1>

    <div class="results">

        <?php foreach ($r['uporabniki'] as $u): ?>
            <div class="card">
                <div class="card-header">
                    <div class="avatar">
                        <?php echo strtoupper(substr($u['ime'],0,1)); ?>
                    </div>
                    <div>
                        <h2>
                            <?php echo $u['ime']." ".$u['priimek']; ?>
                        </h2>
                        <p>
                            <?php echo $u['naslov']; ?>
                        </p>
                    </div>
                </div>

                <div class="dice-box">

                    <?php foreach ($u['kocke'] as $k): ?>
                        <img src="dice/dice<?php echo $k; ?>.gif" alt="Kocka">
                    <?php endforeach; ?>

                </div>
                <div class="score">
                    <?php echo $u['vsota']; ?> točk
                </div>
            </div>

        <?php endforeach; ?>
    </div>

    <div class="podium-wrapper">
        <h2>🏆 Zmagovalni oder 🏆</h2>
        <div class="podium">
            
            <div class="podium-place">
                <div class="podium-avatar silver-border"><?php echo strtoupper(substr($razvrsceni_igralci[1]['ime'],0,1)); ?></div>
                <div class="podium-name"><?php echo $razvrsceni_igralci[1]['ime']; ?></div>
                <div class="podium-score"><?php echo $razvrsceni_igralci[1]['vsota']; ?> točk</div>
                <div class="step silver">2</div>
            </div>

            <div class="podium-place">
                <div class="podium-avatar gold-border"><?php echo strtoupper(substr($razvrsceni_igralci[0]['ime'],0,1)); ?></div>
                <div class="podium-name"><?php echo $razvrsceni_igralci[0]['ime']; ?></div>
                <div class="podium-score"><?php echo $razvrsceni_igralci[0]['vsota']; ?> točk</div>
                <div class="step gold">1</div>
            </div>

            <div class="podium-place">
                <div class="podium-avatar bronze-border"><?php echo strtoupper(substr($razvrsceni_igralci[2]['ime'],0,1)); ?></div>
                <div class="podium-name"><?php echo $razvrsceni_igralci[2]['ime']; ?></div>
                <div class="podium-score"><?php echo $razvrsceni_igralci[2]['vsota']; ?> točk</div>
                <div class="step bronze">3</div>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <a href="index.php?reset=1" class="btn-reset">Nova igra</a>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "index.php?reset=1";
        }, 15000); 
    </script>

<?php endif; ?>

</div>
</body>
</html>