<?php
session_start();
require_once './../includes/db_connection.php';
///// para lamang sa admin ang page 
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php'); ///// kapag hindi admin ang nag login automatic babalik sa index.php o sa main page/dashboard
    exit; ///// kumokontrol sa system at nagpapaptigl sa execution code
}

///// code (sql query) para kunin and lahat ng candidates
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE is_deleted= 0 ORDER BY Position");
$stmt->execute();
$candidates = $stmt->fetchAll();

// Code (sql query) para kunin ang lahat ng votes at posisyon ng kandidato
$stmt = $pdo->prepare("
    SELECT 
        candidates.id AS candidate_id,
        candidates.name AS candidate_name,
        candidates.position,
        COUNT(votes.id) AS vote_count
    FROM candidates
    LEFT JOIN votes ON candidates.id = votes.candidate_id AND votes.is_deleted = 0
    WHERE candidates.is_deleted = 0
    GROUP BY candidates.id
    ORDER BY
        FIELD(candidates.position, 'President', 'Vice President', 'Secretary', 'Treasurer'), 
        vote_count DESC
");
$stmt->execute();
$voteResults = $stmt->fetchAll();

///// code (sql query) para kunin lahat ng individual votes kasama ang username, candidate name, position, at is_deleted
$stmt = $pdo->prepare("SELECT 
                          votes.id AS vote_id, 
                          votes.is_deleted, 
                          users.username, 
                          candidates.name, 
                          candidates.position
                      FROM votes
                      JOIN users ON votes.user_id = users.id
                      JOIN candidates ON votes.candidate_id = candidates.id
					  WHERE votes.is_deleted = 0");

/////PDO (PHP DATA OBJECTS)sa php, nagkokonek at kumukuha ng data sa database
$stmt->execute();///// nagpapatakbo sa sql query na ginamit kagaya ng nasa itaas $stmt = $pdo->prepare("SELECT ...");
$votedUsers = $stmt->fetchAll();/////Pagkatapos i-execute ang query, kinukuha nito ang lahat ng resulta ng query at nilalagay sa variable na $votedUsers
?>
<!--Ito ang comment syntax sa html "<!--...--/>"-->
<!DOCTYPE html>
<html lang="en"> <!--ibig sabihin english ang primary language ng page kung gusto mong tagalog pwede mong ilagay ang "lang="tl"-->
<head>
	<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: url('admin.jpg') no-repeat center center fixed;
        background-size: cover;
        color: white;
        line-height: 1.6;
		
    }

    header {
        background: rgba(0, 0, 0, 0.6);
        padding: 20px;
        text-align: center;
        backdrop-filter: blur(2px);
    }

    header h1 {
        margin-bottom: 10px;
    }

    header a {
        color: #00ffff;
        text-decoration: none;
        font-weight: bold;
    }

    main {
    width: 95%;                 
    margin: 30px auto;
	margin-bottom: 80px;
    padding: 30px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
}

    h2, h3 {
        color: #00ffff;
        margin-bottom: 15px;
    }

    ul {
        list-style: none;
        margin-bottom: 30px;
    }

    li {
        background: rgba(255, 255, 255, 0.1);
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 10px;
        backdrop-filter: blur(6px);
    }

    a {
        color: #00ffff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    form {
        margin-top: 30px;
        display: flex;
        flex-direction: column;
    }

    label {
        margin-bottom: 5px;
		
    }

    input[type="text"],
    textarea,
    select {
    background-color: rgba(255, 255, 255, 0.15);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px 40px 12px 12px; /* Add right padding for arrow */
    font-size: 1rem;
    margin-bottom: 15px;
    backdrop-filter: blur(10px);
    transition: background 0.3s, box-shadow 0.3s;

    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;

 
    background-image: none;
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
}

	
    select:hover,
    input:hover,
    textarea:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    select:focus,
    input:focus,
    textarea:focus {
        background: rgba(255, 255, 255, 0.25);
        box-shadow: 0 0 0 2px rgba(255,255,255,0.4);
        outline: none;
    }

    select option {
        background: rgba(40, 40, 40, 0.9);
        color: white;
		
    }

    button {
        background-color: #00cc99;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-size: 1rem;
        font-weight: bold;
        color: white;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background-color: #009977;
    }

    footer {
        text-align: center;
        padding: 20px;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(2px);
        color: #ccc;
        margin-top: 40px;
    }
	.section-box {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(6px);
    padding: 20px;
    margin-bottom: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); /* Flexible columns */
    gap: 20px;
    margin-top: 20px;
}

.section-box {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.section-box:hover {
    transform: scale(1.03); /* Expand effect */
    box-shadow: 0 6px 16px rgba(0, 255, 255, 0.3);
}
/* Fixed Candidate List Expansion (no cutoff at bottom) */
.expand-on-hover {
    max-height: 160px; /* enough for ~2 candidates */
    overflow: hidden;
    transition: all 0.5s ease;
    position: relative;
    z-index: 1; 
}

.expand-on-hover:hover {
    max-height: 2000px; /* allow full expansion */
    overflow: auto; /* prevent content cutoff */
    z-index: 10; /* bring on top of other elements */
}

/*Make sure the box doesn’t clip expanded list */
.section-box {
    overflow: visible !important;
}


/*fade-out effect at bottom before hover */
.expand-on-hover::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 40px;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    pointer-events: none;
    transition: opacity 0.3s ease;
}

.expand-on-hover:hover::after {
    opacity: 0;
}
.dashboard-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    flex-wrap: wrap;
}

.left-panel, .right-panel {
    flex: 1;
    min-width: 350px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

@media (max-width: 900px) {
    .dashboard-container {
        flex-direction: column;
    }
}
.dashboard-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    padding: 20px;
    width: 100%;
    box-sizing: border-box;
}

/* Make each side column flexible and aligned */
.left-section, .right-section {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.card {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border-radius: 10px;
    padding: 15px;
}

/* Responsive: Stack vertically on smaller screens */
@media (max-width: 900px) {
    .dashboard-container {
        flex-direction: column;
    }
}
/* ✅ Fix for Individual Votes being hidden behind footer */
.expand-on-hover ul {
    padding-bottom: 60px; /* Adds space so footer won’t overlap */
}

footer {
    position: relative; /* Ensures footer stays below content */
    z-index: 0;
}

main {
    margin-bottom: 100px; /* Extra breathing room before footer */
}
/* ///// Ensure file input visible and styled to match theme ///// */
.upload-box-inline {
    position: relative;
    border: 2px dashed rgba(255,255,255,0.12);
    border-radius: 10px;
    padding: 10px;
    background: rgba(255,255,255,0.03);
    width: 100%;
    box-sizing: border-box;
}

.upload-box-inline input[type="file"] {
    opacity: 1; /* make visible inside dashboard (some earlier rules made file invisible) */
    position: relative;
    z-index: 5;
    width: 100%;
    cursor: pointer;
    background: transparent;
    color: white;
    padding: 8px;
    border-radius: 8px;
}

.upload-box-inline .file-label-inline {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255,255,255,0.7);
    pointer-events: none;
    font-size: 0.95rem;
}
.right-pstn {
  float: right;
}
.btn-view-list {
    background-color: #00cc99;
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

.btn-view-list:hover {
    background-color: #009977;
    text-decoration: underline;
}

</style>
    <meta charset="UTF-8"><!--pag babasa sa mga special characters example nyan tulad ng mga peso sign-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"><!-- pagpapkita sa ayon ng laki ng screen nang isang user-->
    <title>Admin Dashboard - Voting System</title>
    <link rel="stylesheet" href="admin.css"><!--nagsasama sa html file at css file-->
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
		<a href="./edit_profile.php">Edit Profile</a><br>
        <a href="../logout/logout.php">Logout</a>
    </header>

<main>
    <h2>Manage Candidates</h2> <a href="view_reports.php">View Submitted Reports</a><h3 class="right-pstn"><a href="voters_list.php" class="btn-view-list">View Voters List</a></h3>

    <!-- 🔹 Container for two-column layout -->
    <div class="dashboard-container">

        <!-- 🔹 LEFT SIDE -->
        <div class="left-panel">
            <!-- Candidate List -->
            <div class="section-box">
                <h3>Candidate List</h3>
                <div class="expand-on-hover">
                    <ul>
                        <?php foreach ($candidates as $candidate): ?>
                            <li>
								<!-- ///// Candidate image preview ///// -->
								<?php if (!empty($candidate['image'])): ?>
									<img src="./../uploads/<?= htmlspecialchars($candidate['image']); ?>" 
										alt="Candidate Image"
										style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid rgba(255,255,255,0.3); box-shadow:0 0 8px rgba(0,255,255,0.3); margin-bottom:8px;">
								<?php else: ?>
									<div style="width:80px; height:80px; border-radius:50%; background:rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center; color:#ccc; margin-bottom:8px;">No Image</div>
						<?php endif; ?>

									<strong><?= htmlspecialchars($candidate['name']); ?> (<?= htmlspecialchars($candidate['position']); ?>)</strong><br>
									Description: <?= htmlspecialchars($candidate['description']); ?><br>
									


                                <?php if ($candidate['is_deleted']): ?>
                                    <span style="color:red;">[Removed]</span>
                                    <a href="restore_candidate.php?id=<?= $candidate['id']; ?>" onclick="return confirm('Restore this candidate?')">Restore</a>
                                <?php else: ?>
                                    <a href="./remove_candidate.php?id=<?= $candidate['id']; ?>" onclick="return confirm('Remove this candidate?')">Remove</a>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- 🔷 Leading Candidate(s) -->
<div class="section-box">
    <?php 
    // Tinitingnan kung may laman ang $voteResults array (hindi empty)
    if (!empty($voteResults)) {
        // ✅ Bagong logic: paghahanap ng leading candidate kada posisyon
        // Gagawa tayo ng array ($leaders) na maglalaman ng pinaka-top na kandidato per position
        $leaders = [];

        // I-loop lahat ng kandidato sa $voteResults
        foreach ($voteResults as $candidate) {
            $position = $candidate['position']; // kunin ang position ng kandidato

            // Kung wala pang laman ang leaders para sa posisyong ito, ilagay agad
            if (!isset($leaders[$position])) {
                $leaders[$position] = $candidate;
            } 
            // Kung mas mataas ang boto kaysa sa naka-save na leader, palitan ito
            elseif ($candidate['vote_count'] > $leaders[$position]['vote_count']) {
                $leaders[$position] = $candidate;
            }
            // Kung pantay ang boto, pwede rin natin i-handle ito kung gusto mo (optional)
        }

        // Itakda ang $topCandidates bilang mga leader per position
        $topCandidates = $leaders;
    } else {
        // Kapag walang laman ang $voteResults (wala pang boto), gawing empty array ang $topCandidates
        $topCandidates = [];
    }
    ?>
                <h3>Leading Candidate(s)</h3>
                <div class="expand-on-hover">
                    <?php if (!empty($topCandidates)): ?><!-- Ipapakita ang listahan ng mga nangungunang kandidato -->
                        <ul>
                            <?php foreach ($topCandidates as $candidate): ?>
                                <li>
                                    <!-- Ipinapakita ang pangalan ng kandidato, posisyon, at bilang ng boto -->
                                    <strong><?= htmlspecialchars($candidate['candidate_name']); ?></strong>
                                    (<?= htmlspecialchars($candidate['position']); ?>) - 
                                    <strong><?= $candidate['vote_count']; ?> vote(s)</strong>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>Walang boto pa.</p><!-- Kapag walang kandidato na may boto, ipapakita ito -->
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 🔹 RIGHT SIDE -->
        <div class="right-panel">
            <div class="section-box">
                <h3>Voting Results (Top Candidates)</h3>
                <div class="expand-on-hover">
                    <ul>
                        <?php foreach ($voteResults as $result): ?>
                            <li>
                                <strong><?= htmlspecialchars($result['candidate_name']); ?></strong>
                                (<?= htmlspecialchars($result['position']); ?>) - 
                                <strong><?= $result['vote_count']; ?> vote(s)</strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="section-box">
    <h3>Individual Votes</h3>

    <!-- Button to remove all votes at once, instead of deleting 1 by 1 -->
    <form action="./delete_all_votes.php" method="POST" onsubmit="return confirm('Are you sure you want to remove ALL votes?');">
        <button type="submit" style="margin-bottom:5px; background-color:#ff4444;">Remove All Votes</button>
    </form>

    <div class="expand-on-hover">
        <ul>
            <?php foreach ($votedUsers as $vote): ?>
                <li>
                    <!-- pag papakita ng username ng taong bumoto at kung sino ang binoto niya kasama ang posisyon -->
                    <?= htmlspecialchars($vote['username']) . " voted for " . htmlspecialchars($vote['name']) . " (" . htmlspecialchars($vote['position']) . ")"; ?>
                    <?php if ($vote['is_deleted']): ?>
                        <!-- isang restore link kung ikaw ay may pabago bagong pag iisip -->
                        <a href="restore_vote.php?vote_id=<?= htmlspecialchars($vote['vote_id']); ?>">Restore Vote</a>
                    <?php else: ?>
                        <!-- link para sa pag delete at pagtanong kung sigurado ka na -->
                        <a href="delete_vote.php?vote_id=<?= $vote['vote_id']; ?>" onclick="return confirm('Are you sure you want to delete this vote?')">Delete Vote</a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

		</div>
		<div class="left-panel">
            <div class="section-box">
                <h3>Add New Candidate</h3>
                <form action="./add_candidates.php" method="POST" enctype="multipart/form-data"> <!-- ✅ Fixed filename and added enctype -->
    <label for="name">Candidate Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="position">Position:</label>
    <div style="position: relative; width: 100%;">
        <select id="position" name="position" required style=" 
            width: 100%;
            padding: 12px 40px 12px 12px;
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            appearance: none;
            backdrop-filter: blur(10px);">
            <option value="President">President</option>
            <option value="Vice President">Vice President</option>
            <option value="Secretary">Secretary</option>
            <option value="Treasurer">Treasurer</option>
        </select><br>
        <div style="
            position: absolute;
            top: 25%;
            right: 16px;
            transform: translateY(-50%);
            pointer-events: none;
            font-size: 30px;
            color: white;">▾</div>
    </div>

    <label for="description">Description:</label>
    <textarea id="description" name="description"></textarea><br>
	
	<label for="personal_info">Personal Info:</label>
	<textarea id="personal_info" name="personal_info"></textarea><br>


    <!-- ///// Added file upload field for candidate image ///// -->
    <label for="image">Upload Candidate Image:</label>
    <input type="file" id="image" name="image" accept="image/*"><br>

    <button type="submit">Add Candidate</button>
</form>

            </div>
        </div>
    </div>
</main>


    <footer>
        <p>&copy; 2025 School Voting System</p>
    </footer>
</body>
</html>
