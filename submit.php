<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $fullName = htmlspecialchars(trim($_POST['fullName']));
    $studentId = htmlspecialchars(trim($_POST['studentId']));
    $major = htmlspecialchars(trim($_POST['major']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $gpa = htmlspecialchars(trim($_POST['gpa']));
    $level = htmlspecialchars(trim($_POST['level']));

    // Save to students.txt
    $data = "Name: $fullName | ID: $studentId | Major: $major | Email: $email | Phone: $phone | GPA: $gpa | Level: $level" . PHP_EOL;
    file_put_contents('students.txt', $data, FILE_APPEND);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div style="color: #10b981; font-size: 3rem; margin-bottom: 1rem;">&#10004;</div>
                <h1>Submission Successful</h1>
                <p>Student information has been recorded successfully.</p>
            </div>
            
            <div style="background: #f9fafb; padding: 1.5rem; border-radius: 0.75rem; border: 1px solid #e5e7eb;">
                <h3 style="margin-bottom: 1rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 0.5rem;">Submitted Details:</h3>
                <ul style="list-style: none;">
                    <li style="margin-bottom: 0.5rem;"><strong>Full Name:</strong> <?php echo $fullName; ?></li>
                    <li style="margin-bottom: 0.5rem;"><strong>Student ID:</strong> <?php echo $studentId; ?></li>
                    <li style="margin-bottom: 0.5rem;"><strong>Major:</strong> <?php echo $major; ?></li>
                    <li style="margin-bottom: 0.5rem;"><strong>Email:</strong> <?php echo $email; ?></li>
                    <li style="margin-bottom: 0.5rem;"><strong>Phone Number:</strong> <?php echo $phone; ?></li>
                    <li style="margin-bottom: 0.5rem;"><strong>GPA:</strong> <?php echo $gpa; ?></li>
                    <li style="margin-bottom: 0.5rem;"><strong>Level:</strong> <?php echo $level; ?></li>
                </ul>
            </div>
            
            <div style="margin-top: 2rem; text-align: center;">
                <a href="index.html" class="submit-btn" style="text-decoration: none; display: inline-block;">Go Back</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php
} else {
    header("Location: index.html");
    exit();
}
?>
