<?php
// Unified MySQL Database Connection for NYSC Camp MIS
$mysql_hostname = "localhost";
$mysql_user = "root";
$mysql_password = "";
$mysql_database = "nysc_camp_mis";

// Try connecting to nysc_camp_mis; if legacy installation exists under sharp_db, fall back gracefully
$db_connect = @mysqli_connect($mysql_hostname, $mysql_user, $mysql_password, $mysql_database);

if (!$db_connect) {
    $db_connect = @mysqli_connect($mysql_hostname, $mysql_user, $mysql_password, "sharp_db");
    if (!$db_connect) {
        $db_connect = @mysqli_connect($mysql_hostname, $mysql_user, $mysql_password);
    }
}

// Support scripts expecting $conn
$conn = $db_connect;
?>
