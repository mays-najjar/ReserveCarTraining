<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "reserve_car_training";

// Create connection without database
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db($dbname);

// Create student table
$sql_student = "CREATE TABLE IF NOT EXISTS student (
    sid INT PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    mname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    day INT NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    gender ENUM('M', 'F') NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if ($conn->query($sql_student) === TRUE) {
    echo "Student table created successfully<br>";
} else {
    echo "Error creating student table: " . $conn->error . "<br>";
}

// Create admin table
$sql_admin = "CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if ($conn->query($sql_admin) === TRUE) {
    echo "Admin table created successfully<br>";
} else {
    echo "Error creating admin table: " . $conn->error . "<br>";
}

// Create reservations table
$sql_reservations = "CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sid INT NOT NULL,
    trainer VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sid) REFERENCES student(sid) ON DELETE CASCADE
)";

if ($conn->query($sql_reservations) === TRUE) {
    echo "Reservations table created successfully<br>";
} else {
    echo "Error creating reservations table: " . $conn->error . "<br>";
}

// Insert default admin if not exists
$admin_username = "admin";
$admin_password = password_hash("admin123", PASSWORD_DEFAULT); // Hash the password

$check_admin = $conn->prepare("SELECT id FROM admin WHERE username = ?");
$check_admin->bind_param("s", $admin_username);
$check_admin->execute();
$check_admin->store_result();

if ($check_admin->num_rows == 0) {
    $insert_admin = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $insert_admin->bind_param("ss", $admin_username, $admin_password);
    if ($insert_admin->execute()) {
        echo "Default admin created: username=admin, password=admin123<br>";
    } else {
        echo "Error inserting admin: " . $insert_admin->error . "<br>";
    }
    $insert_admin->close();
} else {
    echo "Admin already exists<br>";
}

$check_admin->close();
$conn->close();

echo "Setup completed. You can now run the project.";
?>
