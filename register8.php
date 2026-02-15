<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>

<h2>Register</h2>

<form action="handle_reg8.php" method="post">

    <p>
        First Name:
        <input type="text" name="first_name">
    </p>

    <p>
        Last Name:
        <input type="text" name="last_name">
    </p>

    <p>
        Email:
        <input type="text" name="email">
    </p>

    <p>
        Gender:
        <input type="radio" name="gender" value="M"> Male
        <input type="radio" name="gender" value="F"> Female
    </p>

    <p>
        Age:
        <select name="age">
            <option value="">Select Age</option>

            <?php
            // FOR LOOP added (page 152–156)
            for ($i = 18; $i <= 65; $i++) {
                echo "<option value=\"$i\">$i</option>";
            }
            ?>
        </select>
    </p>

    <p>
        Comments:<br>
        <textarea name="comments" rows="5" cols="30"></textarea>
    </p>

    <p>
        <input type="submit" value="Register">
    </p>

</form>

</body>
</html>
