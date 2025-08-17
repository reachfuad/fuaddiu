<?php
$host = "localhost";
$dbname = "fuaddiu";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];

$imageName = $_FILES['image']['name'];
$imageTmp = $_FILES['image']['tmp_name'];
$imagePath = "uploads/" . basename($imageName);

if (!is_dir("uploads")) {
  mkdir("uploads", 0777, true);
}

if (move_uploaded_file($imageTmp, $imagePath)) {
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


