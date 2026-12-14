<?php
require "./db.php";

header("Content-Type: application/json");

function respond(array $data): void {
  echo json_encode($data);
  exit;
}

function valid_id() {
  return filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  respond(["success" => false, "message" => "Invalid request method."]);
}

$action = $_POST["action"] ?? "add";

// Delete a contact
if ($action === "delete") {
  $id = valid_id();

  if ($id === false) {
    respond(["success" => false, "message" => "Invalid contact."]);
  }

  try {
    $stmt = mysqli_prepare($conn, "DELETE FROM contact_details WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $deleted = mysqli_stmt_affected_rows($stmt) > 0;
    respond([
      "success" => $deleted,
      "message" => $deleted ? "Contact deleted." : "Contact not found."
    ]);
  } catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    respond(["success" => false, "message" => "Could not delete contact."]);
  }
}

// Add or edit a contact
$first_name = trim(ucwords($_POST["first_name"] ?? ""));
$last_name = trim(ucwords($_POST["last_name"] ?? ""));
$email = trim($_POST["contact_email"] ?? "");

if ($first_name === "" || $last_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(["success" => false, "message" => "Please fill in all fields with a valid email."]);
}

try {
  if ($action === "edit") {
    $id = valid_id();

    if ($id === false) {
      respond(["success" => false, "message" => "Invalid contact."]);
    }

    $stmt = mysqli_prepare($conn, "UPDATE contact_details
            SET first_name = ?, last_name = ?, email = ?
            WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sssi", $first_name, $last_name, $email, $id);
    $message = "Contact updated successfully.";
  } else {
    $stmt = mysqli_prepare($conn, "INSERT INTO contact_details (first_name, last_name, email)
            VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $first_name, $last_name, $email);
    $message = "Contact added successfully.";
  }

  mysqli_stmt_execute($stmt);
  respond(["success" => true, "message" => $message]);

} catch (mysqli_sql_exception $e) {
  error_log($e->getMessage());

  if ($e->getCode() === 1062) {
    http_response_code(409);
    $message = "Contact details already exist. Please try again.";
  } else {
    http_response_code(500);
    $message = "Could not save contact.";
  }

  respond(["success" => false, "message" => $message]);
}