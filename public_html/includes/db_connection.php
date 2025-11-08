<?php
$servername = "localhost";///// Pangalan ng server (localhost lang kasi naka-local tayo, XAMPP)
$username = "u845132559_svs";///// DB username, usually 'root' lang sa XAMPP
$password = "OveeIQ1#1osBXC4Z";///// Walang password by default sa XAMPP
$dbname = "u845132559_svs";///// Pangalan ng database na iko-connect natin

try {
    // Gumagawa tayo ng PDO object para kumonekta sa MySQL database
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

    // Siniset natin yung error mode para mag-throw ng exception kapag may error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Pwede mong i-uncomment ‘to para macheck kung successful yung connection
    // echo "Connected successfully"; 
} catch (PDOException $e) {
    // Kapag may error sa connection, ito lalabas
    echo "Connection failed: " . $e->getMessage();
}
?>
