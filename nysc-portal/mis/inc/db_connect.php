<?php
// Unified MySQL Database Connection for NYSC Camp MIS (MIS Alias)
$mysql_hostname = "localhost";
$mysql_user = "root";
$mysql_password = "";
$mysql_database = "nysc_camp_mis";

$db_connect = @mysqli_connect($mysql_hostname, $mysql_user, $mysql_password, $mysql_database);
if (!$db_connect) {
    $db_connect = @mysqli_connect($mysql_hostname, $mysql_user, $mysql_password, "sharp_db");
    if (!$db_connect) {
        $db_connect = @mysqli_connect($mysql_hostname, $mysql_user, $mysql_password);
    }
}

$conn = $db_connect;
?>
