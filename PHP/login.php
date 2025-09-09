<?php

// Fehleranzeige aktivieren
ini_set("display_errors", 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["first_name"];
    $password = $_POST["password"];

    // Connect to the database
    $dbc = mysqli_connect("localhost", "root", "mysql", "blog");
    if (!$dbc) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Sicherstellen, dass Benutzername und Passwort nicht leer sind
    if (!empty($username) && !empty($password)) {
        $query = "SELECT * FROM users_data WHERE first_name = '$username'   AND password = '$password'";
        $result = mysqli_query($dbc, $query);

        // check for user exist in the database
        if (mysqli_num_rows($result) == 1) {
            header("Location: ../HTML/blog_page.html");
            exit();
        } else {
            echo "Error: Username or Password is wrong.";
        }
    } else {
        echo "Please enter you username and password.";
    }

    mysqli_close($dbc);
}
?>

<br>
<br>
<button onclick="window.location.href='../HTML/main_page.html'">Back to Home</button>
