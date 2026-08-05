// ===================================================
// This runs when user changes the "State" dropdown.
// It calls get_districts.php WITHOUT reloading the page
// (that's what "AJAX" means) and fills the District dropdown.
// ===================================================

document.getElementById("state").addEventListener("change", function () {
    loadDistricts(this.value, "");
});

function loadDistricts(state, selectedDistrict) {
    if (!state) return;

    // fetch() sends a request in the background
    fetch("get_districts.php?state=" + encodeURIComponent(state))
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            var districtSelect = document.getElementById("district");
            districtSelect.innerHTML = html;

            // If we are editing, re-select the patient's saved district
            if (selectedDistrict) {
                districtSelect.value = selectedDistrict;
            }
        });
}
