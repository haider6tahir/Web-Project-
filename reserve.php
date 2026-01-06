<?php
// Database configuration
$host = 'localhost';
$dbname = 'cafe_premium';
$username = 'root';  
$password = '';      

// Create connection
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data and sanitize
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $guests = htmlspecialchars(trim($_POST['guests']));
    $date = htmlspecialchars(trim($_POST['date']));
    $time = htmlspecialchars(trim($_POST['time']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?error=invalid_email");
        exit();
    }
    
    // Prepare SQL statement
    $sql = "INSERT INTO reservations (name, email, phone, guests, date, time, message) 
            VALUES (:name, :email, :phone, :guests, :date, :time, :message)";
    
    try {
        $stmt = $conn->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':guests', $guests);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':time', $time);
        $stmt->bindParam(':message', $message);
        
        // Execute the statement
        $stmt->execute();
        
        // Redirect with success message
        header("Location: index.html?success=1");
        exit();
        
    } catch(PDOException $e) {
        // Redirect with error
        header("Location: index.html?error=database");
        exit();
    }
    
} else {
    // If accessed directly, redirect to home
    header("Location: index.html");
    exit();
}

$conn = null;
?>