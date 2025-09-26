<?php include 'db_connect.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: select.php");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>❌ Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-warning text-dark text-center">
          <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Student</h4>
        </div>
        <div class="card-body p-4">
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($student['name']); ?>" placeholder="Enter full name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student['email']); ?>" placeholder="Enter email address" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Course</label>
              <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($student['course']); ?>" placeholder="Enter course" required>
            </div>
            <div class="d-grid gap-2">
              <button type="submit" name="update" class="btn btn-warning text-dark">
                <i class="bi bi-check-circle-fill"></i> Update
              </button>
              <a href="select.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left-circle"></i> Back to Records
              </a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
