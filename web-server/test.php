<?php
$conn = new mysqli(
"192.168.199.130", "webuser",
"<mot_de_passe>", "cloud_project"
);
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
echo "SUCCESS! Apache PHP is connected to the remote MySQL server!";
?>