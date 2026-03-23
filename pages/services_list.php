<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: /assessment_beginner/login.php"); exit(); }

include "../db.php";

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "UPDATE services SET is_active=0 WHERE service_id=$delete_id");
    header("Location: services_list.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id DESC");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Services</title></head>
<body>
<?php include "../nav.php"; ?>

<h2>Services</h2>
<p><a href="services_add.php">+ Add Service</a></p>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th><th>Name</th><th>Rate</th><th>Status</th><th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['service_id']; ?></td>
        <td><?php echo $row['service_name']; ?></td>
        <td>₱<?php echo number_format($row['hourly_rate'], 2); ?></td>
        <td><?php echo $row['is_active'] ? "Active" : "Inactive"; ?></td>
        <td>
            <a href="services_edit.php?id=<?php echo $row['service_id']; ?>">Edit</a>
            <?php if ($row['is_active'] == 1) { ?>
                |
                <a href="services_list.php?delete_id=<?php echo $row['service_id']; ?>"
                   onclick="return confirm('Deactivate this service?')">Deactivate</a>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
