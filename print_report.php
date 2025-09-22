<?php 
include 'db.php';

// Get student ID from the URL
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "No student selected.";
    exit;
}

$student_id = (int)$_GET['id'];

// Fetch student info
$student_res = $conn->query("SELECT * FROM students WHERE id=$student_id");
$student = $student_res->fetch_assoc();
if(!$student){
    echo "Student not found.";
    exit;
}

// Fetch report info
$report_res = $conn->query("SELECT * FROM reports WHERE student_id=$student_id");
$report = $report_res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Report Card - <?= htmlspecialchars($student['first_name'].' '.$student['last_name']) ?></title>
  <style>
    body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background: #f8f9fa; color: #333; }
    .report-card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-width: 900px; margin: auto; }
    .header { text-align: center; border-bottom: 3px solid #007bff; padding-bottom: 15px; margin-bottom: 25px; }
    .header img { width: 100px; height: 100px; margin-bottom: 10px; }
    .header h1 { margin: 5px 0; font-size: 28px; color: #007bff; }
    .header p { margin: 2px 0; font-size: 14px; }
    .student-details, .marks-table, .footer { margin-bottom: 25px; }
    .student-details table { width: 100%; border-collapse: collapse; }
    .student-details td { padding: 6px 10px; font-size: 15px; vertical-align: top; }
    .student-details img { width: 150px; height: 150px;  object-fit: contain;border: 1px solid #007bff; }
    .marks-table table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .marks-table th, .marks-table td { border: 1px solid #ccc; padding: 10px; text-align: center; font-size: 15px; }
    .marks-table th { background: #007bff; color: #fff; }
    .comments { margin-top: 20px; }
    .comments label { font-weight: bold; display: block; margin-bottom: 5px; }
    .comments textarea { width: 100%; height: 80px; padding: 10px; border-radius: 8px; border: 1px solid #ccc; resize: none; font-size: 15px; }
    .footer { display: flex; justify-content: space-between; margin-top: 40px; }
    .footer div { text-align: center; font-size: 14px; }
    .signature { margin-top: 60px; border-top: 1px solid #333; padding-top: 5px; width: 200px; margin-left: auto; margin-right: auto; }
  </style>
</head>
<body onload="window.print()">
  <div class="report-card">
    <!-- Header -->
    <div class="header">
      <img src="IMG/logo.jpg" alt="MWOGAN FOUNDATION Logo">
      <h1>MWOGAN FOUNDATION</h1>
      <p><strong>TEL:</strong> +256703892356 / +2567813201774</p>
      <p><strong>Email:</strong> mwoganfoundationagency@gmail.com</p>
      <h3>Student Transcript</h3>
    </div>

   <!-- Student Details -->
<div class="student-details">
  <table>
    <tr>
      <td rowspan="5">
        <?php if($student['profile_pic'] && file_exists($student['profile_pic'])): ?>
          <img src="<?= htmlspecialchars($student['profile_pic']) ?>" alt="Profile Picture">
        <?php else: ?>
          <img src="IMG/default-profile.png" alt="Profile Picture">
        <?php endif; ?>
      </td>
      <td><strong>Name:</strong> <?= htmlspecialchars($student['first_name'].' '.$student['other_name'].' '.$student['last_name']) ?></td>
      <td><strong>Program:</strong> <?= htmlspecialchars($student['program']) ?></td>
    </tr>
    <tr>
      <td><strong>Age:</strong> <?= $student['age'] ?></td>
      <td><strong>Student ID:</strong> MF0<?= $student['id'] ?></td>
    </tr>
    <tr>
      <td><strong>Gender:</strong> <?= htmlspecialchars($student['gender']) ?></td>
      <td><strong>Nationality:</strong> <?= htmlspecialchars($student['nationality']) ?></td>
    </tr>
    <tr>
      <td><strong>Program Duration:</strong> <?= htmlspecialchars($student['duration']) ?></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td colspan="2"><strong>Address:</strong> <?= htmlspecialchars($student['address']) ?></td>
    </tr>
  </table>
</div>


    <!-- Marks Table -->
    <div class="marks-table">
      <table>
        <thead>
          <tr>
            <th>C1</th>
            <th>C2</th>
            <th>C3</th>
            <th>C4</th>
            <th>C5</th>
            <th>End Exam</th>
            <th>Total</th>
            <th>Average</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><?= $report['C1'] ?? 0 ?></td>
            <td><?= $report['C2'] ?? 0 ?></td>
            <td><?= $report['C3'] ?? 0 ?></td>
            <td><?= $report['C4'] ?? 0 ?></td>
            <td><?= $report['C5'] ?? 0 ?></td>
            <td><?= $report['end_exam'] ?? 0 ?></td>
            <?php 
              $total = ($report['C1']??0)+($report['C2']??0)+($report['C3']??0)+($report['C4']??0)+($report['C5']??0)+($report['end_exam']??0);
              $average = $total > 0 ? number_format($total/6,2) : 0;
            ?>
            <td><?= $total ?></td>
            <td><?= $average ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Teacher Comments -->
    <div class="comments">
      <label>Teacher's Comment:</label>
      <textarea placeholder="Enter teacher's comment here..."></textarea>
    </div>

    <!-- Footer -->
    <div class="footer">
      <div>
        <p>Class Teacher</p>
        <div class="signature"></div>
      </div>
      <div>
        <p>Director's Signature</p>
        <div class="signature"></div>
      </div>
    </div>
  </div>
</body>
</html>
<?php $conn->close(); ?>
