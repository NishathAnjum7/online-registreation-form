<?php
// Simple sanitization helper
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$fullName = isset($_POST['fullName']) ? clean($_POST['fullName']) : '';
$email    = isset($_POST['email'])    ? clean($_POST['email'])    : '';
$phone    = isset($_POST['phone'])    ? clean($_POST['phone'])    : '';
$course   = isset($_POST['course'])   ? clean($_POST['course'])   : '';
$gender   = isset($_POST['gender'])   ? clean($_POST['gender'])   : '';
$dob      = isset($_POST['dob'])      ? clean($_POST['dob'])      : '';
$address  = isset($_POST['address'])  ? clean($_POST['address'])  : '';

$skills = [];
if (isset($_POST['skills']) && is_array($_POST['skills'])) {
    foreach ($_POST['skills'] as $s) {
        $skills[] = clean($s);
    }
}
$skillsStr = $skills ? implode(', ', $skills) : 'Not specified';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Successful</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="result-card">
  <h2>Application Submitted Successfully</h2>
  <p>Thank you, <strong><?php echo $fullName; ?></strong>. Below are your submitted details:</p>

  <table class="result-table">
    <tr>
      <th>Full Name</th>
      <td><?php echo $fullName; ?></td>
    </tr>
    <tr>
      <th>Email</th>
      <td><?php echo $email; ?></td>
    </tr>
    <tr>
      <th>Mobile No.</th>
      <td><?php echo $phone; ?></td>
    </tr>
    <tr>
      <th>Course</th>
      <td><?php echo $course; ?></td>
    </tr>
    <tr>
      <th>Gender</th>
      <td><?php echo $gender; ?></td>
    </tr>
    <tr>
      <th>Date of Birth</th>
      <td><?php echo $dob; ?></td>
    </tr>
    <tr>
      <th>Address</th>
      <td><?php echo nl2br($address); ?></td>
    </tr>
    <tr>
      <th>Skills</th>
      <td><?php echo $skillsStr; ?></td>
    </tr>
  </table>

  <p style="margin-top:15px;">
    <a href="index.html">Submit another response</a>
  </p>
</div>
</body>
</html>
