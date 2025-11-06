<?php
$conn = pg_connect("host=localhost dbname=resumee_db user=postgres password=cute");
if (!$conn) {
    die("Connection failed.");
}
?>
