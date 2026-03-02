<?php
include 'db.php';

if (isset($_POST['submit_booking'])) {
    // Collect Data
    $owner_name = $_POST['owner_name'];
    $owner_phone = $_POST['owner_phone'];
    $pet_name = $_POST['pet_name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $appt_date = $_POST['appt_date'];
    $appt_time = $_POST['appt_time'];
    $reason = $_POST['reason'];

    // 1. Insert or Get Owner
    $owner_stmt = $conn->prepare("INSERT INTO owners (owner_name, phone) VALUES (?, ?) ON DUPLICATE KEY UPDATE owner_id=LAST_INSERT_ID(owner_id)");
    $owner_stmt->bind_param("ss", $owner_name, $owner_phone);
    $owner_stmt->execute();
    $owner_id = $conn->insert_id;

    // 2. Insert Pet
    $pet_stmt = $conn->prepare("INSERT INTO pets (owner_id, pet_name, species, breed) VALUES (?, ?, ?, ?)");
    $pet_stmt->bind_param("isss", $owner_id, $pet_name, $species, $breed);
    $pet_stmt->execute();
    $pet_id = $conn->insert_id;

    // 3. Insert Appointment
    $appt_stmt = $conn->prepare("INSERT INTO appointments (pet_id, appt_date, appt_time, reason) VALUES (?, ?, ?, ?)");
    $appt_stmt->bind_param("isss", $pet_id, $appt_date, $appt_time, $reason);

    if ($appt_stmt->execute()) {
        // Redirect back to booking.php with a success message
        header("Location: booking.php?msg=success");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>