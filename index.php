<?php
// Include the database connection file.
include 'db.php';

// Check if the database connection object exists.
if (!isset($conn)) {
    die("Database connection failed. Please check 'db.php'.");
}

// ----------------------------------------------------
// ## Handle Delete Request
// ----------------------------------------------------
if (isset($_GET['delete_id'])) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete_id']);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php"); // redirect back to index.php
    exit();
}

// ----------------------------------------------------
// ## Handle Edit Request
// ----------------------------------------------------
if (isset($_POST['edit_student'])) {
    $id = $_POST['id'];
    $first_name = $_POST['first_name'];
    $other_name = $_POST['other_name'];
    $last_name = $_POST['last_name'];
    $student_contact = $_POST['student_contact'];
    $gender = $_POST['gender'];
    $class = $_POST['class'];
    $nationality = $_POST['nationality'];
    $address = $_POST['address'];
    $student_nin = $_POST['student_nin'];
    $age = $_POST['age'];
    $program = $_POST['program'];
    $duration = $_POST['duration'];
    $parent_name = $_POST['parent_name'];
    $parent_contact = $_POST['parent_contact'];
    $parent_nin = $_POST['parent_nin'];
    $profile_pic = $_POST['old_profile_pic'];

    if (!empty($_FILES['profile_pic']['name'])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $profile_pic = $upload_dir . basename($_FILES['profile_pic']['name']);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    }

    $stmt = $conn->prepare("UPDATE students SET 
        first_name=?, other_name=?, last_name=?, student_contact=?, gender=?, class=?, nationality=?, address=?, 
        student_nin=?, age=?, program=?, duration=?, parent_name=?, parent_contact=?, parent_nin=?, profile_pic=?
        WHERE id=?");

    $stmt->bind_param("sssssssssissssssi", 
        $first_name, $other_name, $last_name, $student_contact, $gender, $class, $nationality, $address,
        $student_nin, $age, $program, $duration, $parent_name, $parent_contact, $parent_nin, $profile_pic, $id);

    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// ----------------------------------------------------
// ## Handle Fetch for Editing
// ----------------------------------------------------
$edit_student = null;
if (isset($_GET['edit_id'])) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $_GET['edit_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_student = $result->fetch_assoc();
    $stmt->close();
}

// ----------------------------------------------------
// ## Handle Add New Student
// ----------------------------------------------------
if (isset($_POST['add_student'])) {
    $first_name = $_POST['first_name'];
    $other_name = $_POST['other_name'];
    $last_name = $_POST['last_name'];
    $student_contact = $_POST['student_contact'];
    $gender = $_POST['gender'];
    $class = $_POST['class'];
    $nationality = $_POST['nationality'];
    $address = $_POST['address'];
    $student_nin = $_POST['student_nin'];
    $age = $_POST['age'];
    $program = $_POST['program'];
    $duration = $_POST['duration'];
    $parent_name = $_POST['parent_name'];
    $parent_contact = $_POST['parent_contact'];
    $parent_nin = $_POST['parent_nin'];
    $date_added = date("Y-m-d");
    $profile_pic = '';

    if (!empty($_FILES['profile_pic']['name'])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $profile_pic = $upload_dir . basename($_FILES['profile_pic']['name']);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    }

    $stmt = $conn->prepare("INSERT INTO students 
        (first_name, other_name, last_name, student_contact, gender, class, nationality, address, student_nin, age, program, duration, parent_name, parent_contact, parent_nin, profile_pic, date_added) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssssisssssss",
        $first_name, $other_name, $last_name, $student_contact, $gender, $class, $nationality, $address,
        $student_nin, $age, $program, $duration, $parent_name, $parent_contact, $parent_nin, $profile_pic, $date_added);

    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// ----------------------------------------------------
// ## Fetch All Students for Display
// ----------------------------------------------------
$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MWOGAN FOUNDATION - Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="IMG/logo.jpg">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="IMG/logo.jpg" alt="Logo" width="30" height="30" class="d-inline-block align-text-top me-2">
      MWOGAN FOUNDATION
    </a>
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php">Students</a></li>
      <li class="nav-item"><a class="nav-link active" href="fees.php">Fees</a></li>
      <li class="nav-item"><a class="nav-link" href="reports.php">Reports</a></li>
    </ul>
  </div>
</nav>
<div class="container mt-4">
<!-- Logo at the top of the page -->
<div class="text-center mb-4">
    <img src="IMG/logo.jpg" alt="MWOGAN FOUNDATION Logo" width="80" height="80">
</div>
    <div class="container mt-4">
        <h2 class="text-center mb-4">Student Management System</h2>
        
        <!-- Student Form -->
        <form action="index.php" method="post" enctype="multipart/form-data" class="row g-3 mb-4">
            <input type="hidden" name="id" value="<?= htmlspecialchars($edit_student['id'] ?? '') ?>">
            <input type="hidden" name="old_profile_pic" value="<?= htmlspecialchars($edit_student['profile_pic'] ?? '') ?>">

            <div class="col-md-4"><input type="text" class="form-control" placeholder="First Name" name="first_name" value="<?= htmlspecialchars($edit_student['first_name'] ?? '') ?>" required></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Other Name" name="other_name" value="<?= htmlspecialchars($edit_student['other_name'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Last Name" name="last_name" value="<?= htmlspecialchars($edit_student['last_name'] ?? '') ?>" required></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Student Contact" name="student_contact" value="<?= htmlspecialchars($edit_student['student_contact'] ?? '') ?>"></div>
            
            <div class="col-md-4">
                <select class="form-control" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?= (isset($edit_student['gender']) && $edit_student['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= (isset($edit_student['gender']) && $edit_student['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Class" name="class" value="<?= htmlspecialchars($edit_student['class'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Nationality" name="nationality" value="<?= htmlspecialchars($edit_student['nationality'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Address" name="address" value="<?= htmlspecialchars($edit_student['address'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Student NIN" name="student_nin" value="<?= htmlspecialchars($edit_student['student_nin'] ?? '') ?>"></div>
            <div class="col-md-2"><input type="number" class="form-control" placeholder="Age" name="age" value="<?= htmlspecialchars($edit_student['age'] ?? '') ?>" required></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Program" name="program" value="<?= htmlspecialchars($edit_student['program'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Program Duration" name="duration" value="<?= htmlspecialchars($edit_student['duration'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Parent Name" name="parent_name" value="<?= htmlspecialchars($edit_student['parent_name'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Parent Contact" name="parent_contact" value="<?= htmlspecialchars($edit_student['parent_contact'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="text" class="form-control" placeholder="Parent NIN" name="parent_nin" value="<?= htmlspecialchars($edit_student['parent_nin'] ?? '') ?>"></div>
            <div class="col-md-4"><input type="file" class="form-control" name="profile_pic"></div>
            
            <div class="col-12">
                <?php if ($edit_student): ?>
                    <button type="submit" name="edit_student" class="btn btn-success">Update Student</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
                <?php endif; ?>
            </div>
        </form>

        <!-- Students Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Profile Pic</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Age</th>
                    <th>Program</th>
                    <th>Class</th>
                    <th>Parent</th>
                    <th>Date Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?php if ($row['profile_pic']): ?><img src="<?= htmlspecialchars($row['profile_pic']) ?>" width="50" alt="Profile Picture"><?php endif; ?></td>
                        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['other_name'] . ' ' . $row['last_name']) ?></td>
                        <td><?= htmlspecialchars($row['gender']) ?></td>
                        <td><?= htmlspecialchars($row['age']) ?></td>
                        <td><?= htmlspecialchars($row['program']) ?></td>
                        <td><?= htmlspecialchars($row['class']) ?></td>
                        <td><?= htmlspecialchars($row['parent_name'] . ' (' . $row['parent_contact'] . ')') ?></td>
                        <td><?= htmlspecialchars($row['date_added']) ?></td>
                        <td>
                            <a href="index.php?edit_id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="index.php?delete_id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php 
$conn->close(); 
?>
