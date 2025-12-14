<?php
$name = $email = $password = $confirm_password = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = $successMsg = "";

$file = __DIR__ . "/users.json"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    if (!$name) $nameErr = "Name is required";

    $email = trim($_POST["email"]);
    if (!$email) $emailErr = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $emailErr = "Invalid email format";

    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    if (!$password) $passwordErr = "Password required";
    elseif (strlen($password) < 6) $passwordErr = "Password must be at least 6 characters";
    if ($password !== $confirm_password) $confirmErr = "Passwords do not match";

    if (!$nameErr && !$emailErr && !$passwordErr && !$confirmErr) {
        $users = [];

        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        if (!is_writable($file)) {
            die("Error: 'users.json' is not writable. Please set write permission.");
        }

        $json = file_get_contents($file);
        $users = json_decode($json, true);
        if (!is_array($users)) $users = [];

        foreach ($users as $u) {
            if ($u['email'] === $email) {
                die("Error: Email already registered!");
            }
        }

        $users[] = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT)
        ];

        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
            $successMsg = "🎉 Registration Successful!";
            $name = $email = $password = $confirm_password = "";
        } else {
            die("Error: Cannot save data to 'users.json'. Check file permissions.");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Registration Form </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Register </h2>

    <?php if($successMsg) echo "<p class='success'>$successMsg</p>"; ?>

    <form method="post" action="">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameErr; ?></span>

        <label>Email</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $emailErr; ?></span>

        <label>Password</label>
        <input type="password" name="password">
        <span class="error"><?php echo $passwordErr; ?></span>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password">
        <span class="error"><?php echo $confirmErr; ?></span>

        <input type="submit" value="Register">
        <p class="cute-note">All fields are required </p>
    </form>
</div>

</body>
</html>
