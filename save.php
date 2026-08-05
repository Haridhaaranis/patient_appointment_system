<?php
include "db.php";

// ===================================================
// Get all form values sent from index.php
// mysqli_real_escape_string() protects against SQL injection
// ===================================================
$id            = intval($_POST['id']);
$salutation    = mysqli_real_escape_string($conn, $_POST['salutation']);
$patient_name  = mysqli_real_escape_string($conn, $_POST['patient_name']);
$gender        = mysqli_real_escape_string($conn, $_POST['gender']);
$dob           = mysqli_real_escape_string($conn, $_POST['dob']);
$email         = mysqli_real_escape_string($conn, $_POST['email']);
$mobile        = mysqli_real_escape_string($conn, $_POST['mobile']);
$address       = mysqli_real_escape_string($conn, $_POST['address']);
$state         = mysqli_real_escape_string($conn, $_POST['state']);
$district      = mysqli_real_escape_string($conn, $_POST['district']);

if ($id > 0) {
    // ------- UPDATE existing patient (Edit) -------
    $sql = "UPDATE patients SET
                salutation = '$salutation',
                patient_name = '$patient_name',
                gender = '$gender',
                dob = '$dob',
                email = '$email',
                mobile = '$mobile',
                address = '$address',
                state = '$state',
                district = '$district'
            WHERE id = $id";
} else {
    // ------- INSERT new patient (Save) -------
    $sql = "INSERT INTO patients
                (salutation, patient_name, gender, dob, email, mobile, address, state, district)
            VALUES
                ('$salutation', '$patient_name', '$gender', '$dob', '$email', '$mobile', '$address', '$state', '$district')";
}

if (mysqli_query($conn, $sql)) {
    // Go back to the main page to see the updated list
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
