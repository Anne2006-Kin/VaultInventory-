<?php
session_start();
include("db.php");

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){
    $name = $_POST['product_name'];
    $category = $_POST['category_id'];
    $supplier = $_POST['supplier_id'];
    $qty = $_POST['quantity'];
    $price = $_POST['price'];

    // Prepared statement (SAFE)
    $stmt = $conn->prepare("INSERT INTO products 
        (product_name, category_id, supplier_id, quantity, price)
        VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("siiid", $name, $category, $supplier, $qty, $price);

    if($stmt->execute()){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Add Product</h2>

<form method="POST">
<input type="text" name="product_name" placeholder="Product Name" required><br><br>

<label>Category:</label><br>
<select name="category_id" required>
<?php
$result = $conn->query("SELECT * FROM categories");
while($row = $result->fetch_assoc()){
    echo "<option value='".$row['id']."'>".$row['category_name']."</option>";
}
?>
</select><br><br>

<label>Supplier:</label><br>
<select name="supplier_id" required>
<?php
$result = $conn->query("SELECT * FROM suppliers");
while($row = $result->fetch_assoc()){
    echo "<option value='".$row['id']."'>".$row['supplier_name']."</option>";
}
?>
</select><br><br>

<input type="number" name="quantity" placeholder="Quantity" required><br><br>
<input type="number" step="0.01" name="price" placeholder="Price" required><br><br>

<button name="add">Add Product</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>