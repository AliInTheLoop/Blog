<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

$dbc = mysqli_connect("localhost", "root", "mysql", "blog");
if (!$dbc) {
    die("Connection failed: " . mysqli_connect_error());
}
$query = "SELECT first_name, last_name FROM users_data";
$result = mysqli_query($dbc, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($dbc));
}

?>
