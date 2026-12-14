<?php
require "../includes/db.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
$user = null;

if ($id !== false) {
  $sql = "SELECT id, first_name, last_name, email FROM contact_details WHERE id = ?";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (!$user) {
  header("Location: ../index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit contact</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="wrapper">
    <div class="heading-wrapper">
      <h1>Edit contact</h1>
    </div>

    <div class="form-wrapper">
      <form id="editForm">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?= (int)$user["id"] ?>">

        <div class="input-box">
          <input
            type="text"
            name="first_name"
            id="first-name"
            placeholder=" "
            value="<?= htmlspecialchars($user["first_name"]) ?>"
            required
          >
          <label for="first-name">First Name</label>
        </div>
        <div class="input-box">
          <input
            type="text"
            name="last_name"
            id="last-name"
            placeholder=" "
            value="<?= htmlspecialchars($user["last_name"]) ?>"
            required
          >
          <label for="last-name">Last Name</label>
        </div>
        <div class="input-box">
          <input
            type="email"
            name="contact_email"
            id="contact-email"
            placeholder=" "
            value="<?= htmlspecialchars($user["email"]) ?>"
            required
          >
          <label for="contact-email">Email</label>
        </div>
        <div class="action-wrapper">
          <button type="submit">Save</button>
          <a href="../index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <script src="../js/app.js"></script>
</body>
</html>