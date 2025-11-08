<?php
session_start(); // Start ng session, para magamit natin yung session data (user info)

require_once './../includes/db_connection.php';
// Kinokonekta natin yung database file (yung may PDO connection)

// Check kung naka-login at student ba talaga yung user
if ($_SESSION['role'] !== 'student') {
    header('Location: index.php'); // Kung hindi student, balik sa homepage
    exit; // Tigil agad script
}

// Kapag sinubmit yung form (gamit POST method)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Check muna kung nakaboto na si student
    $stmt = $pdo->prepare("SELECT * FROM votes WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $voted = $stmt->rowCount() > 0;

    if ($voted) {
        // Kung may boto na siya, bawal na ulit
        header('Location: student_dashboard.php'); // Balik sa dashboard
        exit;
    }

    try {
        $pdo->beginTransaction(); // Start ng transaction para safe yung multiple queries

        // Iikot sa lahat ng laman ng form (kada posisyon na may napiling kandidato)
        foreach ($_POST as $position => $candidate_id) {

            // I-skip kung di candidate input, like kung may CSRF token ka or hidden field
            if ($position === 'csrf_token') continue;

            // Kunin yung position name galing sa input name
            // Halimbawa: 'candidate_president' -> 'president'
            $position_name = str_replace('_', ' ', substr($position, 9)); 
            // substr($position, 9) tatanggalin yung 'candidate_'
            // str_replace para palitan '_' ng space (if ever meron)

            // I-save yung boto sa database
            $stmt = $pdo->prepare("INSERT INTO votes (user_id, candidate_id, position) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $candidate_id, $position_name]);
        }

        $pdo->commit(); // Kung walang error, isave lahat ng changes
        header('Location: student_dashboard.php'); // Balik sa dashboard
        exit;

    } catch (Exception $e) {
        $pdo->rollBack(); // Kung may error, ibalik sa dati — walang maboboto
        echo "Error processing vote: " . $e->getMessage(); // Error message para malaman kung anong mali
        exit;
    }
}
?>
