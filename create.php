<?php 
$name="";
$email="";
$phone="";
$address="";

$errMsg="";
$successMsg="";

if($_SERVER['REQUEST_METHOD']=='POST'){
  $name=$_POST["name"];
  $email=$_POST["email"];
  $phone=$_POST["phone"];
  $address=$_POST["address"];


do {
  if (empty($name) || empty($email) || empty($phone) || empty($address)) {
    $errMsg = "All fields are required";
    break;
  }
  // add to database
  include "database/connection.php";
  $stmt = $connection->prepare("INSERT INTO clients (name, email, phone, address) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $phone, $address);

  $stmt->execute();

if ($stmt->errno == 1062) {
  $errMsg = "A client with this email already exists.";
} elseif ($stmt->errno != 0) {
  $errMsg = "Error: " . $stmt->error;
}

  // reset fields
  $name="";
  $email="";
  $phone="";
  $address="";

  $successMsg = "Client added successfully";
  
  header("location: /crud_prac/index.php");
  exit();

} while (false);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <title>Create</title>
</head>
<body>
  <div class="container my-5">
    <h2>New Client</h2>
    <?php
    if (!empty($errMsg)){
      echo "
      <div class='alert alert-warning alert-dismissible fade show' role='alert'>
        <strong>" . htmlspecialchars($errMsg) . "</strong>
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
      </div>
      ";
    }
    ?>
    <form action="create.php" method="post">
      <div class="mb-3">
        <label>Name</label>
        <input type="text" class="form-control" name="name" value="<?php echo $name; ?>">
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control" name="email" value="<?php echo $email; ?>">
      </div>
      <div class="mb-3">
        <label>Phone</label>
        <input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>">
      </div>
      <div class="mb-3">
        <label>Address</label>
        <input type="text" class="form-control" name="address" value="<?php echo $address; ?>">
      </div>
      <?php 
        if (!empty($successMsg)){
          echo "
          <div class='alert alert-success alert-dismissible fade show' role='alert'>
            <strong>$successMsg</strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>
          ";
        }
      ?>
      <button type="submit" class="btn btn-primary">Submit</button>
      <a class="btn btn-secondary" href="/crud_prac/index.php" role="button">Cancel</a>
    </form>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>