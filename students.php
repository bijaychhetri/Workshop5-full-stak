<?php 
require 'layout.php'; 
render_header("View Students"); // [cite: 27]

if (file_exists('students.txt')) {
    $fileLines = file('students.txt'); // [cite: 23]
    foreach ($fileLines as $line) {
        $parts = explode(',', $line);
        $name = $parts[0]; // [cite: 24]
        $email = $parts[1]; // [cite: 25]
        $skills = explode('|', $parts[2]); // Display skills as an array [cite: 26]

        echo "<h3>$name</h3>";
        echo "Email: $email<br>";
        echo "Skills: " . implode(", ", $skills) . "<hr>";
    }
} else {
    echo "No student records found.";
}

render_footer(); 
?>