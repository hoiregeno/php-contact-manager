<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add contact</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="wrapper">
    <div class="heading-wrapper">
      <h1>Add contact</h1>
    </div>

    <div class="form-wrapper">
      <form id="addForm">
        <input type="hidden" name="action" value="add">

        <div class="input-box">
          <input
            type="text"
            name="first_name"
            id="first-name"
            placeholder=" "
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
            required
          >
          <label for="contact-email">Email</label>
        </div>
        <div class="action-wrapper">
          <button type="submit">Add</button>
          <a href="../index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <script src="../js/app.js"></script>
</body>
</html>