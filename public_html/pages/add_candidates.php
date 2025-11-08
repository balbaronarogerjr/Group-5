<?php
session_start(); // Start ng session, para magamit ang session data (like kung sino naka-login)

require_once './../includes/db_connection.php';
// Kinokonekta natin yung database file para magamit ang PDO

// Check kung admin yung naka-login
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php'); // Kung hindi admin, redirect sa homepage
    exit; // Tigil agad yung script
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Kukunin yung values na pinasa sa form
    $name = $_POST['name'];
    $position = $_POST['position'] ?? ''; /////In case walang position field sa form
    $description = $_POST['description'];

    ///// ✅ Added for candidate image upload
$imageName = null;
if (!empty($_FILES['image']['name'])) {
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $targetDir = __DIR__ . '/../uploads/'; // fixed path
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $targetFile = $targetDir . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
    $imagePath = $imageName; // just store filename
} else {
    $imagePath = '';
}

}
///// ✅ Check muna kung may existing candidate na same name pero naka-delete (is_deleted = 1)
$checkStmt = $pdo->prepare("SELECT id FROM candidates WHERE name = ? AND is_deleted = 1");
$checkStmt->execute([$name]);
$existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

$personal_info = $_POST['personal_info']; ///// Get personal info

if ($existing) {
    ///// ✅ Kung meron, i-restore lang instead of inserting new
    $restoreStmt = $pdo->prepare("UPDATE candidates SET is_deleted = 0, position = ?, description = ?, image = ?, personal_info = ? WHERE id = ?");
    $restoreStmt->execute([$position, $description, $imagePath, $personal_info, $existing['id']]);
} else {
    ///// ✅ I-insert natin yung bagong kandidato sa database (may image at personal_info)
    $stmt = $pdo->prepare("INSERT INTO candidates (name, position, description, image, personal_info, is_deleted) VALUES (?, ?, ?, ?, ?, 0)");
    $stmt->execute([$name, $position, $description, $imagePath, $personal_info]);
}


    // Balik agad sa admin dashboard after ma-save
    header('Location: ./admin_dashboard.php');
	exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Candidate</title> <!-- Title ng page -->
	<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f2f2f2, #e9ecef);
        color: #333;
        padding: 30px;
    }

    form {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 25px 35px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        width: 400px;
        margin: auto;
    }

    input[type="text"], textarea, input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background-color: rgba(255, 255, 255, 0.8);
    }

    input[type="text"]:focus, textarea:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.4);
    }

    .upload-box {
        position: relative;
        border: 2px dashed #aaa;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        background: rgba(255, 255, 255, 0.4);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-box:hover {
        border-color: #007bff;
        background: rgba(255, 255, 255, 0.7);
    }

    .upload-box input[type="file"] {
        opacity: 0;
        position: absolute;
        inset: 0;
        cursor: pointer;
    }

    .upload-box .file-label {
        color: #555;
        font-weight: 600;
        pointer-events: none;
    }

    button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    button:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
    <h1>Add a New Candidate</h1> <!-- Header -->

    <!-- Form para mag-add ng candidate -->
    <form method="POST" action="add_candidates.php" enctype="multipart/form-data"> <!-- ✅ enctype added for file upload -->
        <label for="name">Candidate Name:</label>
        <input type="text" id="name" name="name" required><br>

        <!--  Added position input so consistent sa database -->
        <label for="position">Position:</label>
        <input type="text" id="position" name="position" required><br>
		
		<label for="personal_info">Personal Info:</label>
		<textarea id="personal_info" name="personal_info" placeholder="Age: 19 yo&#10;Affiliation: Captain of the Straw Hat Pirates"></textarea>




        <label for="description">Description:</label>
        <textarea id="description" name="description"></textarea><br><br>

        <!-- ///// Upload Image Section ///// -->
        <label for="image">Upload Candidate Image:</label>
        <div class="upload-box">
            <input type="file" id="image" name="image" accept="image/*" required>
            <span class="file-label">Choose an image</span>
        </div><br><br>

        <button type="submit">Add Candidate</button>
    </form>
</body>
</html>
