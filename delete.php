<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare a delete statement
    $stmt = $conn->prepare("DELETE FROM kue WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        // Redirect to index.php with a success message
        header("Location: index.php?message=Kue berhasil dihapus");
        exit();
    } else {
        $stmt->close();
        // Redirect to index.php with an error message
        header("Location: index.php?message=Gagal menghapus kue");
        exit();
    }
}

$conn->close();
?>