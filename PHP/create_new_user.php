<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

if (isset($_POST["submit"])) {
    $firstname = $_POST["first_name"];
    $lastname = $_POST["last_name"];
    $email = isset($_POST["email"]) ? $_POST["email"] : "";
    $gender = isset($_POST["gender"]) ? $_POST["gender"] : "";
    $password = $_POST["password"];
    $day = $_POST["day"];
    $month = $_POST["month"];
    $year = $_POST["year"];

    // Monatsnamen in Monatsnummer umwandeln
    $months = [
        "january" => "01",
        "february" => "02",
        "march" => "03",
        "april" => "04",
        "may" => "05",
        "june" => "06",
        "july" => "07",
        "august" => "08",
        "september" => "09",
        "october" => "10",
        "november" => "11",
        "december" => "12",
    ];

    $month_number = $months[strtolower($month)];
    $birthdate = "$year-$month_number-$day";

    // Überprüfung, ob Felder leer sind
    if (
        empty($firstname) ||
        empty($lastname) ||
        empty($email) ||
        empty($password)
    ) {
        echo "Please fill in all fields.";
    } else {
        // COnnect to the database
        $dbc = mysqli_connect("localhost", "root", "mysql", "blog");
        if (!$dbc) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // check if the email exist
        $check_query = "SELECT * FROM users_data WHERE email = '$email'";
        $result = mysqli_query($dbc, $check_query);

        // if it does, error message
        if (mysqli_num_rows($result) > 0) {
            echo "<p style='color:red;'>Diese E-Mail-Adresse ist bereits vergeben. Bitte wähle eine andere.</p>";
        } else {
            //else put the user to the database.
            $query = "INSERT INTO users_data (
                first_name,
                last_name,
                gender,
                birthdate,
                email,
                password
            ) VALUES (
                '$firstname',
                '$lastname',
                '$gender',
                '$birthdate',
                '$email',
                '$password'
            )";

            if (mysqli_query($dbc, $query)) {
                echo "New user $firstname $lastname created successfully.<br>";
            } else {
                echo "Error: " . $query . "<br>" . mysqli_error($dbc);
            }
        }
        mysqli_close($dbc);
    }
}
?>

<br>
<button onclick="window.location.href='../HTML/create_user.html'">Back to Create a user!</button>
