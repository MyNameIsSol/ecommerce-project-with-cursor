<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "e-com";

// Create connection
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS `$database`";
if (!$conn->query($sql)) {
    error_log("Error creating database: " . $conn->error);
    die("Error creating database: " . $conn->error);
}

// Select the database
if (!$conn->select_db($database)) {
    error_log("Failed to select database: " . $conn->error);
    die("Failed to select database: " . $conn->error);
}


// Create users table if not exists
$sql = "CREATE TABLE IF NOT EXISTS users (
    userid INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status VARCHAR(50) NOT NULL,
    last_login TIMESTAMP NULL,
    profile_image VARCHAR(255),
    terms VARCHAR(50) NOT NULL,
    remember_token VARCHAR(64) DEFAULT NULL
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// Create admin table if not exists
$sql = "CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin',
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    profile_image VARCHAR(255),
    remember_token VARCHAR(64) DEFAULT NULL
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating admin table: " . $conn->error);
}

// Create default admin if not exists
$hashedPassword = password_hash('manager', PASSWORD_DEFAULT);
$checkAdmin = "SELECT * FROM admins WHERE email = 'manager@gmail.com'";
$result = $conn->query($checkAdmin);

if ($result->num_rows == 0) {
    $sql = "INSERT INTO admins (firstname, lastname, username, email, password, role, status) 
            VALUES ('James', 'Williams', 'manager', 'manager@gmail.com', '$hashedPassword', 'admin', 'active')";
    
    if ($conn->query($sql) === FALSE) {
        die("Error creating default admin: " . $conn->error);
    }
}

// Create products table if not exists
$sql = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES admins(admin_id),
    INDEX idx_product_search (name, category),
    FULLTEXT INDEX idx_product_description (description)
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating products table: " . $conn->error);
}

// Add indexes if they don't exist
$add_indexes = [
    "ALTER TABLE products ADD INDEX IF NOT EXISTS idx_product_search (name, category)",
    "ALTER TABLE products ADD FULLTEXT INDEX IF NOT EXISTS idx_product_description (description)"
];

foreach ($add_indexes as $index_sql) {
    if ($conn->query($index_sql) === FALSE) {
        // Log the error but don't die, as the index might already exist
        error_log("Error adding index: " . $conn->error);
    }
}

// Create categories table if not exists
$sql = "CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES admins(admin_id)
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating categories table: " . $conn->error);
}

// Create product_images table if not exists
$sql = "CREATE TABLE IF NOT EXISTS product_images (
    image_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    INDEX idx_product_images (product_id)
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating product_images table: " . $conn->error);
}

// Create cart table if not exists
$sql = "CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(userid),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating cart table: " . $conn->error);
}

// Create orders table if it doesn't exist
$orders_table = "CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address_1 VARCHAR(255) NOT NULL,
    address_2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    postcode VARCHAR(20) NOT NULL,
    order_note TEXT,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_proof VARCHAR(255),
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(userid)
)";

// Create order items table if it doesn't exist
$order_items_table = "CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
)";

// Execute the table creation queries
$conn->query($orders_table);
$conn->query($order_items_table);

// Create uploads/payments directory if it doesn't exist
$payment_upload_dir = __DIR__ . '/../uploads/payments';
if (!file_exists($payment_upload_dir)) {
    mkdir($payment_upload_dir, 0777, true);
}

// Return the connection
return $conn;
?>
