<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Create Zone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Add New Zone</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Zone Image</label>
      <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
      <label>Size</label>
      <input type="text" name="sizes" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Rental Price</label>
      <input type="number" name="rental_price" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Zone Detail</label>
      <textarea name="zone_detail" class="form-control"></textarea>
    </div>
    <button type="submit" name="save" class="btn btn-primary">Save</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>

<?php
if (isset($_POST['save'])) {
  $sizes = $_POST['sizes'];
  $rental_price = $_POST['rental_price'];
  $zone_detail = $_POST['zone_detail'];
  $imageName = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  if ($imageName != "") {
    move_uploaded_file($tmp, "img/$imageName");
  }

  $sql = "INSERT INTO maket_zone (type_id, images, sizes, rental_price, zone_detail, statuss)
          VALUES (0, '$imageName', '$sizes', '$rental_price', '$zone_detail', 0)";
  if ($conn->query($sql)) {
    echo "<div class='alert alert-success mt-3'>Zone added successfully.</div>";
  } else {
    echo "<div class='alert alert-danger mt-3'>Error: {$conn->error}</div>";
  }
}
?>
</div>
</body>
</html>
