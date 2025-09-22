<?php include 'db.php'; ?>

<?php
// Handle delete fee record
if(isset($_GET['delete_id'])){
    $conn->query("DELETE FROM fees WHERE id=".(int)$_GET['delete_id']);
    echo "<script>window.location='fees.php';</script>";
}

// Fetch fee record for editing
$edit_fee = null;
if(isset($_GET['edit_id'])){
    $res = $conn->query("SELECT * FROM fees WHERE id=".(int)$_GET['edit_id']);
    $edit_fee = $res->fetch_assoc();
}

// Add new fee record
if(isset($_POST['add_fee'])){
    $student_id = $_POST['student_id'];
    $total_amount = $_POST['total_amount'] ?: 0;
    $amount_paid = $_POST['amount_paid'] ?: 0;
    $date_paid = $_POST['date_paid'] ?: date("Y-m-d");

    $conn->query("INSERT INTO fees (student_id, total_amount, amount_paid, date_paid) VALUES ('$student_id', '$total_amount', '$amount_paid', '$date_paid')");
    echo "<script>window.location='fees.php';</script>";
}

// Edit fee record
if(isset($_POST['edit_fee'])){
    $id = $_POST['id'];
    $student_id = $_POST['student_id'];
    $total_amount = $_POST['total_amount'] ?: 0;
    $amount_paid = $_POST['amount_paid'] ?: 0;
    $date_paid = $_POST['date_paid'] ?: date("Y-m-d");

    $conn->query("UPDATE fees SET student_id='$student_id', total_amount='$total_amount', amount_paid='$amount_paid', date_paid='$date_paid' WHERE id=$id");
    echo "<script>window.location='fees.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MWOGAN FOUNDATION - Fees</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/x-icon" href="IMG/logo.jpg">
<style>
    @media print {
        .no-print { display: none; }
    }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 no-print">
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
    <!-- Header for print -->
    <div class="text-center mb-4" id="printHeader">
        <img src="IMG/logo.jpg" alt="MWOGAN FOUNDATION Logo" width="80" height="80"><br>
        <h4 class="mt-2">MWOGAN FOUNDATION</h4>
        <p>
            TEL: +256703892356 / +2567813201774 <br>
            Email: mwoganfoundationagency@gmail.com
        </p>
    </div>

    <h2 class="mb-4">Student Fees Management</h2>

    <!-- Fee Form -->
    <form action="fees.php" method="post" class="row g-3 mb-4 no-print">
        <input type="hidden" name="id" value="<?= $edit_fee['id'] ?? '' ?>">

        <div class="col-md-4">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select" required>
                <option value="">--Select Student--</option>
                <?php
                $students = $conn->query("SELECT * FROM students");
                while($s = $students->fetch_assoc()){
                    $selected = ($edit_fee && $edit_fee['student_id']==$s['id']) ? 'selected' : '';
                    echo "<option value='{$s['id']}' $selected>{$s['first_name']} {$s['other_name']} {$s['last_name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Total Amount</label>
            <input type="number" class="form-control" name="total_amount" value="<?= $edit_fee['total_amount'] ?? '' ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Amount Paid</label>
            <input type="number" class="form-control" name="amount_paid" value="<?= $edit_fee['amount_paid'] ?? '' ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Date Paid</label>
            <input type="date" class="form-control" name="date_paid" value="<?= $edit_fee['date_paid'] ?? date('Y-m-d') ?>" required>
        </div>
        <div class="col-12">
            <?php if($edit_fee): ?>
                <button type="submit" name="edit_fee" class="btn btn-success">Update Fee</button>
                <a href="fees.php" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_fee" class="btn btn-primary">Add Fee</button>
            <?php endif; ?>
        </div>
    </form>

    <?php
    $fees = $conn->query("SELECT f.*, s.first_name, s.other_name, s.last_name 
                          FROM fees f 
                          JOIN students s ON f.student_id=s.id");
    ?>

    <!-- Fees Table -->
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h4>Student Fees Records</h4>
        <button class="btn btn-success" onclick="printTable()">🖨️ Print</button>
    </div>

    <div id="printArea">
    <table class="table table-bordered table-striped">
    <thead class="table-dark">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Total Amount</th>
        <th>Amount Paid</th>
        <th>Balance</th>
        <th>Date Paid</th>
        <th class="no-print">Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while($f = $fees->fetch_assoc()): 
    $balance = $f['total_amount'] - $f['amount_paid'];
    ?>
    <tr>
        <td><?= $f['id'] ?></td>
        <td><?= $f['first_name'].' '.$f['other_name'].' '.$f['last_name'] ?></td>
        <td><?= $f['total_amount'] ?></td>
        <td><?= $f['amount_paid'] ?></td>
        <td><?= $balance ?></td>
        <td><?= $f['date_paid'] ?></td>
        <td class="no-print">
            <a href="fees.php?edit_id=<?= $f['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="fees.php?delete_id=<?= $f['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this fee record?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    </table>
    </div>
</div>

<script>
function printTable() {
    var printContents = document.getElementById("printArea").innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = document.getElementById("printHeader").innerHTML + printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
</script>
</body>
</html>
<?php $conn->close(); ?>
