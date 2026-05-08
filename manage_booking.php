<?php
include 'Database.php';
include 'header.php';
?>
<div class="container mt-4">

    <div class="d-flex justify-content-end mb-3 pe-3">

        <a href="Admin.php" class="btn btn-secondary fw-bold">
            Back
        </a>

    </div>

</div>

<div class="container mt-4">

<table class="table table-bordered table-striped text-center">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Full Name</th>
            <th>Phone</th>
            <th>Package ID</th>
            <th>Date</th>
            <th>People</th>
            <th>Message</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

<?php
$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");

while($row = $result->fetch_assoc()) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['package_id']; ?></td>
    <td><?php echo $row['date']; ?></td>
    <td><?php echo $row['people']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['created_at']; ?></td>

    <td>

        <a href="edit_booking.php?id=<?php echo $row['id']; ?>" 
           class="btn btn-primary btn-sm">
           Edit
        </a>

        <a href="delete_book.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirm('Are you sure you want to delete this booking?')"
           class="btn btn-danger btn-sm">
           Delete
        </a>

    </td>
</tr>

<?php } ?>

    </tbody>

</table>

</div>
<?php include 'footer.php' ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
