<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MWOGAN FOUNDATION - Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="IMG/logo.jpg">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="IMG/logo.jpg" alt="Logo" width="30" height="30" class="d-inline-block align-text-top me-2">
      MWOGAN FOUNDATION
    </a>
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php">Students</a></li>
      <li class="nav-item"><a class="nav-link" href="fees.php">Fees</a></li>
      <li class="nav-item"><a class="nav-link" href="reports.php">Reports</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
  <!-- Logo at the top -->
  <div class="text-center mb-4">
    <img src="IMG/logo.jpg" alt="MWOGAN FOUNDATION Logo" width="80" height="80">
    <h3 class="mt-2">Dashboard - Student Overview</h3>
  </div>

  <!-- Search + Filter -->
  <form method="get" action="dashboard.php" class="row g-2 mb-3">
    <div class="col-md-6">
      <input type="text" class="form-control" name="search" placeholder="Search student by name..." 
             value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    </div>

    <div class="col-md-4">
      <select name="program" class="form-select">
        <option value="">-- All Programs --</option>
        <?php
        $programs = $conn->query("SELECT DISTINCT program FROM students WHERE program IS NOT NULL AND program <> ''");
        while($p = $programs->fetch_assoc()){
            $selected = (isset($_GET['program']) && $_GET['program'] == $p['program']) ? 'selected' : '';
            echo "<option value='{$p['program']}' $selected>{$p['program']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-2">
      <button class="btn btn-primary w-100" type="submit">Filter</button>
    </div>
  </form>

  <?php
  // Build conditions
  $where = "WHERE 1=1";

  if(isset($_GET['search']) && $_GET['search'] != ""){
      $search = $conn->real_escape_string($_GET['search']);
      $where .= " AND (s.first_name LIKE '%$search%' OR s.last_name LIKE '%$search%' OR s.other_name LIKE '%$search%')";
  }

  if(isset($_GET['program']) && $_GET['program'] != ""){
      $program = $conn->real_escape_string($_GET['program']);
      $where .= " AND s.program='$program'";
  }

  // Query including address & nationality
  $sql = "SELECT s.id, s.first_name, s.other_name, s.last_name, s.age, s.gender, s.program, 
                 s.address, s.nationality, s.parent_name, s.parent_contact,
                 COALESCE(SUM(f.total_amount),0) as total_amount, 
                 COALESCE(SUM(f.amount_paid),0) as amount_paid, 
                 COALESCE(r.C1,0) as c1, COALESCE(r.C2,0) as c2, COALESCE(r.C3,0) as c3, 
                 COALESCE(r.C4,0) as c4, COALESCE(r.C5,0) as c5, COALESCE(r.end_exam,0) as exam
          FROM students s
          LEFT JOIN fees f ON s.id = f.student_id
          LEFT JOIN reports r ON s.id = r.student_id
          $where
          GROUP BY s.id
          ORDER BY s.id ASC";
  $result = $conn->query($sql);
  ?>

  <table class="table table-bordered table-striped table-sm">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Gender</th>
        <th>Age</th>
        <th>Program</th>
        <th>Address</th>
        <th>Nationality</th>
        <th>Parent</th>
        <th>Total Fees</th>
        <th>Paid</th>
        <th>Balance</th>
        <th>C1</th>
        <th>C2</th>
        <th>C3</th>
        <th>C4</th>
        <th>C5</th>
        <th>Exam</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['first_name']." ".$row['other_name']." ".$row['last_name']) ?></td>
          <td><?= htmlspecialchars($row['gender']) ?></td>
          <td><?= $row['age'] ?></td>
          <td><?= htmlspecialchars($row['program']) ?></td>
          <td><?= htmlspecialchars($row['address']) ?></td>
          <td><?= htmlspecialchars($row['nationality']) ?></td>
          <td><?= htmlspecialchars($row['parent_name']." (".$row['parent_contact'].")") ?></td>
          <td><?= number_format($row['total_amount'],2) ?></td>
          <td><?= number_format($row['amount_paid'],2) ?></td>
          <td><?= number_format($row['total_amount'] - $row['amount_paid'],2) ?></td>
          <td><?= $row['c1'] ?></td>
          <td><?= $row['c2'] ?></td>
          <td><?= $row['c3'] ?></td>
          <td><?= $row['c4'] ?></td>
          <td><?= $row['c5'] ?></td>
          <td><?= $row['exam'] ?></td>
          <td>
            <a href="print_report.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-primary btn-sm">Print Report</a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="18" class="text-center">No students found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>

<?php $conn->close(); ?>
