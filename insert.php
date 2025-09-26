<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">Add New Student</h4>
        </div>
        <div class="card-body p-4">
          <form action="" method="POST">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Course</label>
              <input type="text" name="course" class="form-control" placeholder="Enter course" required>
            </div>
            <div class="d-grid gap-2">
              <button type="submit" name="submit" class="btn btn-primary">💾 Save</button>
              <a href="select.php" class="btn btn-outline-secondary">📋 View Students</a>
            </div>
          </form>

          <?php
          if (isset($_POST['submit'])) {
              $name = $_POST['name'];
              $email = $_POST['email'];
              $course = $_POST['course'];

              $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";

              if ($conn->query($sql)) {
                  echo "<div class='alert alert-success mt-3 text-center'>✅ Student added successfully!</div>";
              } else {
                  echo "<div class='alert alert-danger mt-3 text-center'>❌ Error: " . $conn->error . "</div>";
              }
          }
          ?>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
