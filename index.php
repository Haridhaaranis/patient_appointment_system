<?php
// Connect to database
include "db.php";

// ===================================================
// If an "edit" link was clicked, we get the patient's
// existing data from DB so the form can be pre-filled.
// ===================================================
$edit_mode = false;
$patient = [
    "id" => "", "salutation" => "", "patient_name" => "", "gender" => "",
    "dob" => "", "email" => "", "mobile" => "", "address" => "",
    "state" => "", "district" => ""
];

if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $result = mysqli_query($conn, "SELECT * FROM patients WHERE id = $edit_id");
    if ($row = mysqli_fetch_assoc($result)) {
        $patient = $row;
        $edit_mode = true;
    }
}

// ===================================================
// Get all patients for the OUTPUT table at the bottom
// ===================================================
$all_patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Appointment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Patient Appointment System</h2>

    <!-- ============ FORM ============ -->
    <!-- action="save.php" means when we click Save,
         data goes to save.php to be stored in DB -->
    <form action="save.php" method="POST">

        <!-- hidden field carries the patient id when editing -->
        <input type="hidden" name="id" value="<?php echo $patient['id']; ?>">

        <label>Salutation</label>
        <select name="salutation" required>
            <option value="">-- Select --</option>
            <?php
            $salutations = ["Thiru", "Tmt", "Hon'ble", "Dr.", "Prof."];
            foreach ($salutations as $s) {
                $sel = ($patient['salutation'] == $s) ? "selected" : "";
                echo "<option value='$s' $sel>$s</option>";
            }
            ?>
        </select>

        <label>Patient Name</label>
        <input type="text" name="patient_name" value="<?php echo htmlspecialchars($patient['patient_name']); ?>" required>

        <label>Gender</label>
        <div class="radio-group">
            <label><input type="radio" name="gender" value="Male" <?php if($patient['gender']=="Male") echo "checked"; ?> required> Male</label>
            <label><input type="radio" name="gender" value="Female" <?php if($patient['gender']=="Female") echo "checked"; ?>> Female</label>
            <label><input type="radio" name="gender" value="Transgender" <?php if($patient['gender']=="Transgender") echo "checked"; ?>> Transgender</label>
        </div>

        <label>D.O.B (Date Picker)</label>
        <input type="date" name="dob" value="<?php echo $patient['dob']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>

        <label>Mobile Number</label>
        <input type="text" name="mobile" pattern="[0-9]{10}" title="Enter 10 digit mobile number"
               value="<?php echo htmlspecialchars($patient['mobile']); ?>" required>

        <label>Address (Door No, Street, Area)</label>
        <input type="text" name="address" value="<?php echo htmlspecialchars($patient['address']); ?>" required>

        <label>State</label>
        <select name="state" id="state" required>
            <option value="">-- Select State --</option>
            <option value="Tamil Nadu" <?php if($patient['state']=="Tamil Nadu") echo "selected"; ?>>Tamil Nadu</option>
            <option value="Kerala" <?php if($patient['state']=="Kerala") echo "selected"; ?>>Kerala</option>
        </select>

        <label>District</label>
        <!-- This dropdown gets filled automatically by AJAX
             (see script.js) based on the State chosen above -->
        <select name="district" id="district" required>
            <option value="<?php echo $patient['district']; ?>"><?php echo $patient['district'] ?: '-- Select State First --'; ?></option>
        </select>

        <br><br>
        <button type="submit"><?php echo $edit_mode ? "Update" : "Save"; ?></button>
    </form>

    <hr>

    <!-- ============ OUTPUT TABLE ============ -->
    <h3>OUTPUT:-</h3>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr>
            <th>Patient Id</th>
            <th>Patient Name</th>
            <th>Contact No</th>
            <th>eMail</th>
            <th>District</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($all_patients)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['district']); ?></td>
            <td>
                <!-- Edit reloads this same page with edit_id in URL,
                     which pre-fills the form above (whole page appears) -->
                <a href="index.php?edit_id=<?php echo $row['id']; ?>">Edit</a>
                |
                <a href="delete.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this patient?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<script src="script.js"></script>
<?php if ($edit_mode) { ?>
<script>
    // When editing, pre-load the correct district list for the saved state
    window.onload = function() {
        loadDistricts("<?php echo $patient['state']; ?>", "<?php echo $patient['district']; ?>");
    };
</script>
<?php } ?>
</body>
</html>
