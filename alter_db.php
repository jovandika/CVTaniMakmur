<?php
$conn = new mysqli("localhost", "root", "", "cv_tani_makmur");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("ALTER TABLE pesanan ADD COLUMN tanggal_jatuh_tempo DATE NULL AFTER tanggal_pesan");
if ($result) {
    echo "Column added successfully";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
