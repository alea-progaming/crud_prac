<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <title>CRUD operations</title>
</head>
<body>
  <div class="container" my-5>
    <h2>List of clients</h2>
    <a class="btn btn-primary" href="/crud_prac/create.php" role="button">New Client</a>
    <br>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Created at</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        include "database/connection.php";

        $query = "SELECT * FROM clients";
        $stmt = $connection->prepare($query);
        $stmt->execute();

        $result = $stmt->get_result();

        if (!$result){
          die("Invalid query: " . $stmt->error);
        }

        while($row = $result->fetch_assoc()){
          echo "
          <tr>
            <td>$row[id]</td>
            <td>$row[name]</td>
            <td>$row[email]</td>
            <td>$row[phone]</td>
            <td>$row[address]</td>
            <td>$row[created_at]</td>
            <td>
              <a class='btn btn-primary btn-sm' href='/crud_prac/edit.php?id=$row[id]'>Edit</a>
              <a class='btn btn-danger btn-sm' href='/crud_prac/delete.php?id=$row[id]'>Delete</a>
            </td>
          </tr>
          ";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>