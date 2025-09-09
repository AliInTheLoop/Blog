<?php

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<p>Email send successfully</p>";
    $to = $_POST["email"];
    $from = "ali.privat92@gmail.com";

    if (empty($to)) {
        echo "Please enter a valid email address";
    } else {
        // Verbindung zur Datenbank
        $dbc = mysqli_connect("localhost", "root", "mysql", "blog");
        if (!$dbc) {
            die("Database connection failed: " . mysqli_connect_error());
        }

        // Prüfen, ob die E-Mail in der Datenbank existiert
        $query = "SELECT email FROM users_data WHERE email='$to'";
        $result = mysqli_query($dbc, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "✅ Email found in the database.<br>";

            // E-Mail-Einstellungen
            $subject = "Testing";
            $text = "Hello World!";
            $headers = "From: $from";

            // E-Mail senden
            if (mail($to, $subject, $text, $headers)) {
                echo "✅ Email successfully sent to $to.";
            } else {
                echo "❌ Failed to send email.";
            }
        } else {
            echo "❌ Email not found in the database.";
        }

        mysqli_close($dbc);
    }
}
?>
