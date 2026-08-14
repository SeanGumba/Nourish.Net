<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="adminloginstyle.css">
</head>
<body>
    <div class="container">
        <form id="loginForm" class="login-form" method="POST" action="">
            <h1>Admin Login</h1>
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>  
            </div>
            <button type="submit" name="login" class="login-button">Log In</button>
        </form>
    </div>

    <?php
    include("connection.php");

    if (isset($_POST['login'])) {

        $username = $_POST['username'];
        $password = $_POST['password'];


        $query = "SELECT * FROM adminaccount WHERE username = ? AND password = ?";
        $stmt = $connect->prepare($query);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<p>Login successful!</p>";

            header("Location: index.php");
            exit;
        } else {
            echo "<p>Invalid username or password!</p>";
        }

        $stmt->close();
        $connect->close();
    }
    ?>
</body>
</html>
