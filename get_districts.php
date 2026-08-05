<?php
// ===================================================
// This page is called silently by script.js (AJAX)
// It receives ?state=... and returns <option> tags
// for the districts of that state.
// ===================================================

$state = isset($_GET['state']) ? $_GET['state'] : "";

// Districts as given in the requirement doc
$districts = [
    "Tamil Nadu" => ["Chennai", "Tiruvallur", "Kanchipuram"],
    "Kerala"     => ["Alapuzha", "Kannur", "Thrissur"]
];

echo "<option value=''>-- Select District --</option>";

if (isset($districts[$state])) {
    foreach ($districts[$state] as $district) {
        echo "<option value='$district'>$district</option>";
    }
}
?>
