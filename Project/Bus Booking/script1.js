// Populate States on Page Load
document.addEventListener("DOMContentLoaded", () => {
    const stateDropdowns = document.querySelectorAll("#source_state, #destination_state");

    // Fetch states from `fetchstates.php`
    fetch("fetchstates.php")
        .then(response => {
            if (!response.ok) {
                throw new Error("Failed to fetch states.");
            }
            return response.json();
        })
        .then(states => {
            stateDropdowns.forEach(dropdown => {
                dropdown.innerHTML = '<option value="">Select State</option>'; // Reset dropdown
                states.forEach(state => {
                    const option = document.createElement("option");
                    option.value = state.name; // State name as the value
                    option.textContent = state.name; // Display state name
                    dropdown.appendChild(option);
                });
            });
        })
        .catch(error => {
            console.error("Error fetching states:", error);
            alert("Failed to load states. Please try again.");
        });
});

// Update City Dropdown Based on Selected State
function updateCityDropdown(type) {
    const stateSelect = document.getElementById(`${type}_state`);
    const citySelect = document.getElementById(`${type}_city`);

    const selectedState = stateSelect.value;
    citySelect.innerHTML = '<option value="">Select City</option>'; // Reset cities dropdown

    if (selectedState) {
        citySelect.innerHTML = '<option value="">Loading...</option>';

        // Fetch cities for the selected state
        fetch(`fetchcity.php?state_name=${encodeURIComponent(selectedState)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Failed to fetch cities.");
                }
                return response.json();
            })
            .then(cities => {
                citySelect.innerHTML = '<option value="">Select City</option>'; // Reset options
                cities.forEach(city => {
                    const option = document.createElement("option");
                    option.value = city.cid; // City ID as the value
                    option.textContent = city.cname; // City name as display
                    citySelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error("Error fetching cities:", error);
                citySelect.innerHTML = '<option value="">Error loading cities</option>';
            });
    }
}
