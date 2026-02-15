<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $gender     = $_POST['gender'] ?? NULL;
    $age        = $_POST['age'] ?? NULL;
    $comments   = trim($_POST['comments']);

    echo "<h2>Registration Results</h2>";

    if (!empty($first_name)) {
        echo "<p>First Name: $first_name</p>";
    } else {
        echo "<p><strong>First name missing.</strong></p>";
    }

    if (!empty($last_name)) {
        echo "<p>Last Name: $last_name</p>";
    } else {
        echo "<p><strong>Last name missing.</strong></p>";
    }

    if (!empty($email)) {
        echo "<p>Email: $email</p>";
    } else {
        echo "<p><strong>Email missing.</strong></p>";
    }

    if ($gender == 'M') {
        echo "<p>Gender: Male</p>";
    } elseif ($gender == 'F') {
        echo "<p>Gender: Female</p>";
    } else {
        echo "<p><strong>Gender not selected.</strong></p>";
    }

    if (!empty($age)) {
        echo "<p>Age: $age</p>";
    } else {
        echo "<p><strong>Age not selected.</strong></p>";
    }

    if (!empty($comments)) {
        echo "<p>Comments:<br>" . nl2br($comments) . "</p>";
    } else {
        echo "<p><strong>No comments entered.</strong></p>";
    }

} else {
    echo "<p>This page has been accessed incorrectly.</p>";
}
?>
