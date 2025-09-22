<?php include 'db.php'; ?>

<?php
// Delete report
if(isset($_GET['delete_id'])){
    $conn->query("DELETE FROM reports WHERE id=".(int)$_GET['delete_id']);
    echo "<script>window.location='reports.php';</script>";
}

// Fetch report to edit
$edit_report = null;
if(isset($_GET['edit_id'])){
    $res = $conn->query("SELECT * FROM reports WHERE id=".(int)$_GET['edit_id']);
    $edit_report = $res->fetch_assoc();
}

// Add new report
if(isset($_POST['add_report'])){
    $student_id = $_POST['student_id'];
    $C1 = $_POST['C1'] ?: 0;
    $C2 = $_POST['C2'] ?: 0;
    $C3 = $_POST['C3'] ?: 0;
    $C4 = $_POST['C4'] ?: 0;
    $C5 = $_POST['C5'] ?: 0;
    $end_exam = $_POST['end_exam'] ?: 0;
    $date_added = date("Y-m-d");

    $conn->query("INSERT INTO reports(student_id,C1,C2,C3,C4,C5,end_exam)
                  VALUES('$student_id','$C1','$C2','$C3','$C4','$C5','$end_exam')");
    echo "<script>window.location='reports.php';</script>";
}

// Edit report
if(isset($_POST['edit_report'])){
    $id = $_POST['id'];
    $student_id = $_POST['student_id'];
    $C1 = $_POST['C1'] ?: 0;
    $C2 = $_POST['C2'] ?: 0;
    $C3 = $_POST['C3'] ?: 0;
    $C4 = $_POST['C4'] ?: 0;
    $C5 = $_POST['C5'] ?: 0;
    $end_exam = $_POST['end_exam'] ?: 0;

    $conn->query("UPDATE reports 
                  SET student_id='$student_id', C1='$C1', C2='$C2', C3='$C3', C4='$C4', C5='$C5', end_exam='$end_exam' 
                  WHERE id=$id");
    echo "<script>window.location='reports.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MWOGAN FOUNDATION - Reports</title>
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
      <li class="nav-item"><a class="nav-link" href="fees.php">Fees</a></li>
      <li class="nav-item"><a class="nav-link active" href="reports.php">Reports</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
<!-- Logo at the top of the page -->
<div class="text-center mb-4">
    <img src="IMG/logo.jpg" alt="MWOGAN FOUNDATION Logo" width="80" height="80">
</div>

<h2>Student Reports</h2>

<form action="reports.php" method="post" class="row g-3 mb-4">
    <input type="hidden" name="id" value="<?= $edit_report['id'] ?? '' ?>">

    <!-- Student Select -->
    <div class="col-md-4">
        <label class="form-label">Student</label>
        <select name="student_id" class="form-select" required>
            <option value="">--Select Student--</option>
            <?php
            $students = $conn->query("SELECT * FROM students");
            while($s = $students->fetch_assoc()){
                $selected = ($edit_report && $edit_report['student_id']==$s['id']) ? 'selected' : '';
                echo "<option value='{$s['id']}' $selected>{$s['first_name']} {$s['other_name']} {$s['last_name']}</option>";
            }
            ?>
        </select>
    </div>

    <!-- Coursework Inputs -->
    <div class="col-md-2">
        <label class="form-label">C1</label>
        <input type="number" name="C1" class="form-control" value="<?= $edit_report['C1'] ?? '' ?>" placeholder="0">
    </div>
    <div class="col-md-2">
        <label class="form-label">C2</label>
        <input type="number" name="C2" class="form-control" value="<?= $edit_report['C2'] ?? '' ?>" placeholder="0">
    </div>
    <div class="col-md-2">
        <label class="form-label">C3</label>
        <input type="number" name="C3" class="form-control" value="<?= $edit_report['C3'] ?? '' ?>" placeholder="0">
    </div>
    <div class="col-md-2">
        <label class="form-label">C4</label>
        <input type="number" name="C4" class="form-control" value="<?= $edit_report['C4'] ?? '' ?>" placeholder="0">
    </div>
    <div class="col-md-2">
        <label class="form-label">C5</label>
        <input type="number" name="C5" class="form-control" value="<?= $edit_report['C5'] ?? '' ?>" placeholder="0">
    </div>

    <!-- End Exam -->
    <div class="col-md-4">
        <label class="form-label">End of Program Exam</label>
        <input type="number" name="end_exam" class="form-control" value="<?= $edit_report['end_exam'] ?? '' ?>" placeholder="0">
    </div>

    <div class="col-12">
        <?php if($edit_report): ?>
            <button type="submit" name="edit_report" class="btn btn-success">Update Report</button>
            <a href="reports.php" class="btn btn-secondary">Cancel</a>
        <?php else: ?>
            <button type="submit" name="add_report" class="btn btn-primary">Add Report</button>
        <?php endif; ?>
    </div>
</form>

<?php
// Fetch all reports with student info
$reports = $conn->query("SELECT r.*, s.first_name, s.other_name, s.last_name 
                         FROM reports r 
                         LEFT JOIN students s ON r.student_id=s.id 
                         ORDER BY r.id DESC");
?>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Student</th>
<th>C1</th>
<th>C2</th>
<th>C3</th>
<th>C4</th>
<th>C5</th>
<th>End Exam</th>
<th>Total</th>
<th>Average</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($reports && $reports->num_rows > 0): ?>
<?php while($r = $reports->fetch_assoc()): 
    $total = $r['C1'] + $r['C2'] + $r['C3'] + $r['C4'] + $r['C5'] + $r['end_exam'];
    $average = number_format($total / 6, 2);
    $student_name = trim($r['first_name'].' '.$r['other_name'].' '.$r['last_name']);
    if(empty($student_name)) $student_name = 'Unknown';
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($student_name) ?></td>
<td><?= $r['C1'] ?></td>
<td><?= $r['C2'] ?></td>
<td><?= $r['C3'] ?></td>
<td><?= $r['C4'] ?></td>
<td><?= $r['C5'] ?></td>
<td><?= $r['end_exam'] ?></td>
<td><?= $total ?></td>
<td><?= $average ?></td>
<td>
    <a href="reports.php?edit_id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="reports.php?delete_id=<?= $r['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this report?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="11" class="text-center">No reports found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</body>
</html>
<?php $conn->close(); ?>
