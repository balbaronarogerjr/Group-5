<?php
session_start(); ///// Start ng session, para magamit yung session data gaya ng user info

require_once './../includes/db_connection.php';  
///// Kinu-connect natin yung PHP file na may database connection

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}
///// Check kung naka-login ba talaga yung user at kung student siya
if ($_SESSION['role'] !== 'student') {
    header('Location: index.php'); // Kung hindi student, ibabalik sa homepage
    exit; // Tigil na agad yung script
}

///// listahan ng mga posisyon na pagbobotohan
$positions = ['President', 'Vice President', 'Secretary', 'Treasurer'];///// <--Pwede ka pa magdagdag ng ibang posisyon kung gusto mo 


$candidates_by_position = []; ///// ilalagyan natin dito mamaya ng candidates kada posisyon

///// Loop para kunin lahat ng candidates para sa bawat posisyon
foreach ($positions as $position) {
    $stmt = $pdo->prepare("SELECT * FROM candidates WHERE position = ? AND is_deleted = 0 ORDER BY name ASC"); // Query sa DB
    $stmt->execute([$position]); // Execute with current position
    $candidates_by_position[$position] = $stmt->fetchAll(); ///// I-save natin candidates sa array
}

///// Check natin kung bumoto na si student
$stmt = $pdo->prepare("SELECT * FROM votes WHERE user_id = ?"); ///// Query ulit, pero votes naman
$stmt->execute([$_SESSION['user_id']]); ///// Gamit yung user_id ng current user
$voted = $stmt->rowCount() > 0; ///// Kung may result, ibig sabihin nakaboto na
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        /* Design ng dropdown options */
        select option {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            color: white;
            background: rgba(40, 40, 40, 0.9); /* semi-transparent dark */
            backdrop-filter: blur(10px); /* parang glass effect */
            transition: background 0.3s, box-shadow 0.3s;
            outline: none;
            appearance: none;
            cursor: pointer;
        }

        select option {
            background: rgba(40, 40, 40, 0.9);
            color: white;
        }

        /* Design ng box kung saan lalabas yung description ng candidate */
        .candidate-description {
            border: 1px solid #000;
            padding: 10px;
            background-color: #f1f1f1;  
            color: #FFF;
            font-size: 14px;
            border-radius: 10px;
            max-width: 500px;
            background: rgba(255, 255, 255, 0.15); /* semi-transparent white */
            backdrop-filter: blur(10px); /* blur ulit, pang-glass effect */
        }
    </style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Voting System</title>
    <link rel="stylesheet" href="student.css"> <!-- External CSS mo, siguro para sa layout -->
</head>
<body>

    <header>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1> <!-- Welcome message para sa user -->
    <div>    
		<a href="edit_profile.php">Edit Profile</a>
		<a href="../logout/logout.php">Logout</a> <!-- Pang-logout -->
	</div>
    </header>
 <main>
	<main>
    <h2>Candidate List by Position</h2>

    <?php ///// Loop through each position
    foreach ($positions as $position): ?>
        <h3><?= $position ?></h3>
        <div style="display: flex; flex-wrap: wrap; gap: 20px;"> <!-- container para sa candidates ng bawat posisyon -->

            <?php ///// Loop through candidates for this position
            foreach ($candidates_by_position[$position] as $candidate): ?>
                <div class="candidate-card" style="position: relative; background: rgba(255,255,255,0.1); padding: 10px; border-radius: 10px; text-align:center; width:200px; cursor:pointer; overflow: hidden; display: flex; flex-direction:column; align-items: center;" 
                     data-name="<?= htmlspecialchars($candidate['name']); ?>" 
                     data-position="<?= htmlspecialchars($candidate['position']); ?>" 
                     data-description="<?= htmlspecialchars($candidate['description']); ?>"
					 data-personal-info="<?= htmlspecialchars($candidate['personal_info']); ?>"
                     data-image="<?= !empty($candidate['image']) ? './../uploads/' . htmlspecialchars($candidate['image']) : ''; ?>"> <!-- candidate card with data attributes -->

                    <?php ///// Show candidate image
                    if (!empty($candidate['image'])): ?>
                        <img src="./../uploads/<?= htmlspecialchars($candidate['image']); ?>" 
                             alt="<?= htmlspecialchars($candidate['name']); ?>" 
                             style="width:100px; height:100px; border-radius:50%; object-fit:cover; margin-bottom:10px;">
                    <?php else: ?>
                        <div style="width:100px; height:100px; border-radius:50%; background: rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center; color:#ccc; margin-bottom:10px;">No Image</div>
                    <?php endif; ?>

                    <strong><?= htmlspecialchars($candidate['name']); ?></strong><br> <!-- show candidate name -->

                </div> <!-- end candidate card -->
            <?php endforeach; ///// end foreach candidate ?>
        </div>
        <br>
    <?php endforeach; ///// end foreach position ?>

    <!-- Candidate popup card (small, blurred background) -->
<div id="candidate-popup" style="
    position: fixed; 
    top:50%; 
    left:50%; 
    transform: translate(-50%, -50%); 
    background: rgba(0,0,0,0.6); 
    backdrop-filter: blur(10px); 
    border-radius: 15px; 
    padding: 20px; 
    width: 350px; 
    text-align:center; 
    display: none; 
    z-index:1000;
    color:white;
"> 
    <span id="popup-close" style="position:absolute; top:10px; right:15px; cursor:pointer; font-size:20px;">&times;</span>  <!-- Close button -->
    <img id="popup-image" src="" alt="" style="width:150px; height:150px; border-radius:50%; object-fit:cover; margin-bottom:10px;">
    <h3 id="popup-name" style="margin:5px 0;"></h3>
    <p id="popup-position" style="font-weight:bold; margin:5px 0;"></p>
    <p id="popup-description" style="font-size:0.9rem; margin:5px 0;"></p>
    <p id="popup-personal-info" style="font-size:0.85rem; margin-top:10px;"></p> <!-- Added personal info -->
</div>


    <script>
        ///// Get modal elements
        const popup = document.getElementById('candidate-popup'); ///// Popup div
const popupImage = document.getElementById('popup-image'); ///// Candidate image
const popupName = document.getElementById('popup-name'); ///// Candidate name
const popupPosition = document.getElementById('popup-position'); ///// Candidate position
const popupDescription = document.getElementById('popup-description'); ///// Candidate description
const popupPersonalInfo = document.getElementById('popup-personal-info'); ///// Candidate personal info
const popupClose = document.getElementById('popup-close'); ///// Close button

document.querySelectorAll('.candidate-card').forEach(card => {
    card.addEventListener('click', function() {
        ///// Populate popup card with candidate info
        popupImage.src = card.getAttribute('data-image') || '';
        popupName.textContent = card.getAttribute('data-name');
        popupPosition.textContent = card.getAttribute('data-position');

        ///// Convert newlines to <br> for description
        let desc = card.getAttribute('data-description') || '';
        popupDescription.innerHTML = desc.replace(/\n/g, '<br>');

        ///// Convert newlines to <br> for personal info
        let info = card.getAttribute('data-personal-info') || '';
        popupPersonalInfo.innerHTML = info.replace(/\n/g, '<br>');

        ///// Show popup card
        popup.style.display = 'block';
    });
});


popupClose.addEventListener('click', function() {
    popup.style.display = 'none'; ///// Close popup
});

popup.addEventListener('click', function(e) {
    if(e.target === popup) {
        popup.style.display = 'none'; ///// Close when clicking outside
    }
});

    </script>
</main>


        <h2>Choose a Candidate to Vote For</h2>

        <?php if ($voted): ?> 
            <!-- Kung nakaboto na, ito lang ang lalabas -->
            <p style="color: green;">You have already voted.</p>
        <?php else: ?>
            <!-- Kung hindi pa nakaboto, lalabas yung voting form -->
            <form action="./vote.php" method="POST">
                <?php foreach ($positions as $position): ?>
                    <!-- Label para sa bawat posisyon -->
                    <label for="candidate_<?= strtolower(str_replace(' ', '_', $position)) ?>">
                        <?= $position ?>:
                    </label>

                    <!-- Dropdown list ng mga candidates -->
                    <select 
                        name="candidate_<?= strtolower(str_replace(' ', '_', $position)) ?>" 
                        id="candidate_<?= strtolower(str_replace(' ', '_', $position)) ?>" 
                        required
                    >
                        <option value="">Select a candidate</option> <!-- Placeholder option -->
                        <?php foreach ($candidates_by_position[$position] as $candidate): ?>
                            <option 
                                value="<?= $candidate['id']; ?>" 
                                data-description="<?= htmlspecialchars($candidate['description']); ?>"
                            >
                                <?= htmlspecialchars($candidate['name']); ?> <!-- Pang-display ng name -->
                            </option>
                        <?php endforeach; ?>
                    </select><br><br>

                    <!-- Lalagyan ng description ng candidate -->
                    <div id="description_<?= strtolower(str_replace(' ', '_', $position)) ?>" 
                         class="candidate-description">
                         description
                    </div>
                <?php endforeach; ?><br><br>

                <button type="submit">Vote</button> <!-- Button para magsubmit ng boto -->
            </form>
		<?php endif; ?>
        <h2>Submit a Report</h2>

        <?php ///// Display feedback message if any
        if (isset($_GET['report_message'])): ?>
            <p style="color: blue;"><?php echo htmlspecialchars($_GET['report_message']); ?></p>
        <?php endif; ?>

        <form method="POST" action="submit_report.php" onsubmit="this.querySelector('button[type=submit]').disabled = true;">

            <label for="subject">Subject:</label><br>
            <input type="text" id="subject" name="subject" required style="width:300px;"><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="5" cols="50" required></textarea><br><br>

            <button type="submit">Send Report</button>
        </form>
        
</main>

    <footer>
        <p>&copy; 2025 School Voting System</p> <!-- Footer text -->
    </footer>

    <script>
        ///// Script para magpakita ng description ng candidate kapag pinili mo siya sa dropdown
        document.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', function () {
                ///// Hanapin yung tamang div kung saan ilalagay yung description
                const descriptionDiv = document.getElementById(
                    'description_' + this.id.replace('candidate_', '')
                );

                ///// Kunin yung napiling option
                const selectedOption = this.options[this.selectedIndex];

                ///// Kunin yung description na naka-attribute sa option
                const description = selectedOption.getAttribute('data-description');

                ///// Ipakita sa div yung description or message na walang description
                descriptionDiv.innerHTML = description ? description : "No description available.";
            });
        });
    </script>

</body>
</html>

