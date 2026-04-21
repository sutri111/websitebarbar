<?php
include "database.php"; // Panggil koneksi database

$conn = new mysqli("localhost", "root", "", "db_portofolio");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST["nama"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $pesan = $conn->real_escape_string($_POST["pesan"]);

    $sql = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

    if ($conn->query($sql) === TRUE) {
        echo "Pesan berhasil dikirim!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
