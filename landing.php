<?php

require 'insert.php';
require 'updated.php';
require 'delete.php';
require 'select.php';
require 'join.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PDO CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h2 class="mb-4">Simple PDO CRUD</h2>
<?php

// CHECK IF EDIT MODE

$editUser = null;



if (isset($_GET['edit'])) {
  $users_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
  $stmt->execute([$users_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!-- ADD / UPDATE FORM -->
<h3 class="mb-3"><?= $editUser ? 'Update User' : 'Add User' ?></h3>

<form method="POST" class="mb-4">
  <?php if (!empty($editUser)): ?>
    <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label">Name:</label>
    <input type="text" class="form-control" name="name" value="<?= !empty($editUser) ? $editUser['name'] : '' ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email:</label>
    <input type="email" class="form-control" name="email" value="<?= !empty($editUser) ? $editUser['email'] : '' ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Product:</label>
    <input type="text" class="form-control" name="product" placeholder="Product" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Amount:</label>
    <input type="number" class="form-control" step="0.01" name="amount" placeholder="Amount" required>
  </div>

  <!-- Submit buttons -->
  <?php if (!empty($editUser)): ?>
    <button type="submit" class="btn btn-warning" name="update">Update</button>
    <a href="landing.php" class="btn btn-secondary ms-2">Cancel</a>
  <?php else: ?>
    <button type="submit" class="btn btn-primary" name="add">Add</button>
  <?php endif; ?>
</form>



<hr>

<!-- USER TABLE -->
<h3 class="mb-3">User List</h3>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>users_id</th>
      <th>Name</th>
      <th>Email</th>
      <th>Product</th>
      <th>Amount</th>
      <th>Action</th>
    </tr>
  </thead>

  <tbody>
    <?php foreach ($join as $user): ?>
    <tr>
      <td><?= $user['users_id']?></td>
      <td><?= $user['name']?></td>
      <td><?= $user['email']?></td>
      <td><?= $user['product']?></td>
      <td><?= $user['amount']?></td>

      <td>
        <a href="?edit=<?= $user['users_id'] ?>" class="btn btn-sm btn-info me-2">Edit</a>
        <a href="?delete=<?= $user['users_id'] ?>" class="btn btn-sm btn-danger">Delete</a>
      </td>

    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
