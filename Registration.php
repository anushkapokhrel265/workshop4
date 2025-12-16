<?php
// Initialize variables
$name = $email = $password = $confirm_password = "";
$errors = [];
$success = "";

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect and sanitize form inputs
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    //----------------------------------------------------
    // 2. VALIDATION
    //----------------------------------------------------

    // Name validation
    if (empty($name)) {
        $errors["name"] = "Name is required.";
    }

    // Email validation
    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    // Password validation
    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters.";
    } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        $errors["password"] = "Password must contain at least one special character.";
    }

    // Confirm password validation
    if ($password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    //----------------------------------------------------
    // PROCESS VALID DATA
    //----------------------------------------------------

    if (empty($errors)) {

        // 3. Read JSON file
        $jsonFile = "users.json";

        if (!file_exists($jsonFile)) {
            $errors["file"] = "JSON file not found.";
        } else {
            $jsonData = file_get_contents($jsonFile);

            if ($jsonData === false) {
                $errors["file"] = "Unable to read JSON file.";
            } else {
                $users = json_decode($jsonData, true);

                if (!is_array($users)) {
                    $users = [];
                }

                // 5. Hash the password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // 6. Create user array
                $newUser = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashedPassword
                ];

                // Add new user to array
                $users[] = $newUser;

                // 7. Write updated data to JSON file
                $jsonEncode = json_encode($users, JSON_PRETTY_PRINT);

                if (file_put_contents($jsonFile, $jsonEncode)) {
                    $success = "Registration successful! User saved.";
                    
                    // Clear form after success
                    $name = $email = $password = $confirm_password = "";
                } else {
                    $errors["file"] = "Error writing to JSON file.";
                }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 30px;
        }
        .container {
            width: 450px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label { font-weight: bold; }
        input {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .error { color: red; font-size: 14px; margin-bottom: 10px; }
        .success { color: green; font-size: 16px; margin-bottom: 10px; }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
    </style>
</head>

<body>

<div class="container">
    <h2>Register User</h2>

    <!-- Success message -->
    <?php if (!empty($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <!-- Registration Form -->
    <form method="POST" action="registration.php">

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        <?php if (isset($errors["name"])): ?>
            <div class="error"><?= $errors["name"] ?></div>
        <?php endif; ?>

        <label>Email Address:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
        <?php if (isset($errors["email"])): ?>
            <div class="error"><?= $errors["email"] ?></div>
        <?php endif; ?>

        <label>Password:</label>
        <input type="password" name="password">
        <?php if (isset($errors["password"])): ?>
            <div class="error"><?= $errors["password"] ?></div>
        <?php endif; ?>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <?php if (isset($errors["confirm_password"])): ?>
            <div class="error"><?= $errors["confirm_password"] ?></div>
        <?php endif; ?>

        <?php if (isset($errors["file"])): ?>
            <div class="error"><?= $errors["file"] ?></div>
        <?php endif; ?>

        <button type="submit">Register</button>
    </form>

</div>

</body>
</html>
