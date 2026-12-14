<?php
require "./includes/db.php";

// Grab all contact details from database
$sql = "SELECT id, first_name, last_name, email
        FROM contact_details";
$result = mysqli_query($conn, $sql);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link rel="stylesheet" href="./css/style.css">
</head>
<body>
  <div class="wrapper">
    <div class="heading-wrapper">
      <h1>Contact Directory</h1>
      <div class="action-wrapper">
        <a href="./pages/add.php">Add contact</a>
      </div>
    </div>
    <div class="table-wrapper">
      <?php if(mysqli_num_rows($result) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $user): ?>
          <tr>
            <td><?= htmlspecialchars($user["id"]) ?></td>
            <td><?= htmlspecialchars($user["first_name"]) ?></td>
            <td><?= htmlspecialchars($user["last_name"]) ?></td>
            <td><?= htmlspecialchars($user["email"]) ?></td>
            <td>
              <div class="action-wrapper">
                <a href="./pages/edit.php?id=<?= (int)$user['id'] ?>">Edit</a>
                <form class="deleteForm">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                  <button type="submit">Delete</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>  
      <?php else: ?>
      <p>No contacts added yet. Please add a new contact.</p>
      <?php endif; ?>
    </div>
  </div>
  <script src="./js/app.js"></script>
</body>
</html>