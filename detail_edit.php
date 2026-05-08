<?php
include 'Database.php';
include 'header.php';

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = (int) $_GET['id'];

$result = $conn->query("SELECT * FROM details WHERE id=$id");

if (!$result || $result->num_rows == 0) {
    die("Data not found");
}

$row = $result->fetch_assoc();
?>

<div class="container mt-5">

    <h2>Edit Detail Image</h2>

    <!-- current image preview -->
    <img src="uploads/<?php echo $row['image']; ?>" width="200" class="mb-3">

   <form action="detail_update.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <textarea name="description" class="form-control mb-3"><?php echo htmlspecialchars($row['description']); ?></textarea>

        <input type="file" name="image" class="form-control mb-3">

        <button name="detail_update.php" class="btn btn-success">
            Update Detail
        </button>

    </form>

</div>