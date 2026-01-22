<?php
// ----------------------------------------------
// DATABASE CONNECTION
// ----------------------------------------------
$connect = new mysqli("localhost", "root", "", "crop_disease_db");

if ($connect->connect_error) {
    die("DB Connection Failed: " . $connect->connect_error);
}

// ----------------------------------------------
// DELETE CROP
// ----------------------------------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $connect->query("DELETE FROM crops WHERE id=$id");
    header("Location: crop_manager.php?msg=Deleted Successfully");
    exit;
}

// ----------------------------------------------
// INSERT NEW CROP
// ----------------------------------------------
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $scientific_name = $_POST['scientific_name'];
    $description = $_POST['description'];

    $query = "INSERT INTO crops (name, scientific_name, description)
              VALUES ('$name', '$scientific_name', '$description')";
    $connect->query($query);
    header("Location: crop_manager.php?msg=Crop Added Successfully");
    exit;
}

// ----------------------------------------------
// UPDATE CROP
// ----------------------------------------------
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $scientific_name = $_POST['scientific_name'];
    $description = $_POST['description'];

    $query = "UPDATE crops SET 
        name='$name',
        scientific_name='$scientific_name',
        description='$description'
        WHERE id=$id";
    $connect->query($query);
    header("Location: crop_manager.php?msg=Updated Successfully");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crop Manager</title>
</head>
<body style="font-family: Arial, sans-serif; background: url('images/rice.jpg') no-repeat center center fixed; background-size: cover; padding:20px;">

<div style="width:900px; margin:auto; background:white; padding:20px; border-radius:10px; opacity:0.95;">

<?php if (isset($_GET['msg'])): ?>
    <div style="padding:10px; background:lightgreen; margin:10px 0; border-left:5px solid green;"><?= $_GET['msg']; ?></div>
<?php endif; ?>

<h2 style="text-align:center;">Crop Disease System</h2>

<?php
// ----------------------------------------------
// SHOW EDIT FORM
// ----------------------------------------------
if (isset($_GET['edit'])):
    $id = $_GET['edit'];
    $result = $connect->query("SELECT * FROM crops WHERE id=$id");
    $row = $result->fetch_assoc();
?>

<h3>Edit Crop</h3>
<form method="POST">
    <input type="hidden" name="id" value="<?= $row['id']; ?>">
    <label>Name</label><br>
    <input type="text" name="name" value="<?= $row['name']; ?>" required style="width:100%; padding:8px; margin-bottom:10px;"><br>
    <label>Scientific Name</label><br>
    <input type="text" name="scientific_name" value="<?= $row['scientific_name']; ?>" required style="width:100%; padding:8px; margin-bottom:10px;"><br>
    <label>Description</label><br>
    <textarea name="description" style="width:100%; padding:8px; margin-bottom:10px;"><?= $row['description']; ?></textarea><br>
    <button type="submit" name="update" style="padding:8px 15px; border:none; cursor:pointer; background:orange; color:white;">Update Crop</button>
</form>

<?php else: ?>

<h3>Add New Crop</h3>
<form method="POST">
    <label>Name</label><br>
    <input type="text" name="name" required style="width:100%; padding:8px; margin-bottom:10px;"><br>
    <label>Scientific Name</label><br>
    <input type="text" name="scientific_name" required style="width:100%; padding:8px; margin-bottom:10px;"><br>
    <label>Description</label><br>
    <textarea name="description" style="width:100%; padding:8px; margin-bottom:10px;"></textarea><br>
    <button type="submit" name="save" style="padding:8px 15px; border:none; cursor:pointer; background:green; color:white;">Save Crop</button>
</form>

<?php endif; ?>

<h3>Crop List</h3>
<table style="width:100%; border-collapse:collapse; margin-top:20px; border:1px solid #aaa;">
    <tr>
        <th style="background:#eee; padding:10px;">ID</th>
        <th style="background:#eee; padding:10px;">Name</th>
        <th style="background:#eee; padding:10px;">Scientific Name</th>
        <th style="background:#eee; padding:10px;">Description</th>
        <th style="background:#eee; padding:10px;">Action</th>
    </tr>

    <?php
    $result = $connect->query("SELECT * FROM crops ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td style="padding:10px; border:1px solid #aaa;"><?= $row['id']; ?></td>
        <td style="padding:10px; border:1px solid #aaa;"><?= $row['name']; ?></td>
        <td style="padding:10px; border:1px solid #aaa;"><?= $row['scientific_name']; ?></td>
        <td style="padding:10px; border:1px solid #aaa;"><?= $row['description']; ?></td>
        <td style="padding:10px; border:1px solid #aaa;">
            <a href="crop_manager.php?edit=<?= $row['id']; ?>" style="color:green; text-decoration:none;">Edit</a> | 
            <a href="crop_manager.php?delete=<?= $row['id']; ?>" style="color:red; text-decoration:none;" onclick="return confirm('Delete this crop?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>
</body>
</html>
