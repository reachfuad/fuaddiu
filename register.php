<?php
// Database credentials
$host = "sql108.infinityfree.com";
$dbname = "if0_39656160_fuaddiu";
$username = "if0_39656160";
$password = "SlHKyQxqlyDaJQ";

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form values
$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];

// Handle image upload
$imageName = $_FILES['image']['name'];
$imageTmp = $_FILES['image']['tmp_name'];
$imagePath = "uploads/" . basename($imageName);

// Create uploads folder if not exists
if (!is_dir("uploads")) {
  mkdir("uploads", 0777, true);
}

if (move_uploaded_file($imageTmp, $imagePath)) {
  // Insert data into DB
  $stmt = $conn->prepare("INSERT INTO students (name, email, address, image) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $address, $imagePath);
  if ($stmt->execute()) {
    echo "<script>alert('Application submitted successfully!'); window.location.href='index.html';</script>";
  } else {
    echo "Error: " . $stmt->error;
  }
  $stmt->close();
} else {
  echo "Image upload failed.";
}

$conn->close();
?>
