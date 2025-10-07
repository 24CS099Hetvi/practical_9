<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Step 1: Sanitize input
    $name   = htmlspecialchars(trim($_POST['name']));
    $email  = htmlspecialchars(trim($_POST['email']));
    $course = htmlspecialchars(trim($_POST['course']));

    // Step 2: Prepare data line
    $data = "Name: $name | Email: $email | Course: $course\n";

    // Step 3: Save to file
    $file = "data.txt";
    $handle = fopen($file, "a"); // "a" means append mode
    fwrite($handle, $data);
    fclose($handle);

    // Step 4: Confirmation
    echo "<h3> Form submitted successfully!</h3>";
    echo "<p>Data stored in <b>data.txt</b></p>";
    echo "<a href='index.html'>Go Back</a>";
} else {
    echo "Invalid access!";
}
?>
