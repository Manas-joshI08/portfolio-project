<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now</title>
    <link rel="stylesheet" href="s6.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="script1.js" defer></script> <!-- Link JavaScript -->
</head>
<body>
    <nav>
        <header>
            <div class="logo">
                <img src="logo.jpg" alt="BhArAt">
            </div>
        </header>
        <div class="links">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
            <a href="book.php"><i class="fas fa-ticket-alt"></i> Book Now</a>
            <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a>
        </div>
    </nav>

    <div class="container">
        <h2>Book Your Bus</h2>
        <form action="search.php" method="POST">
            <!-- Source State -->
            <div class="form-group">
                <label for="source_state"><i class="fas fa-map-marker-alt icon"></i> Source State:</label>
                <select id="source_state" name="source_state" onchange="updateCityDropdown('source')" required>
                    <option value="">Select State</option>
                </select>
            </div>

            <!-- Source City -->
            <div class="form-group">
                <label for="source_city"><i class="fas fa-city icon"></i> Source City:</label>
                <select id="source_city" name="source_city" required>
                    <option value="">Select City</option>
                </select>
            </div>

            <!-- Pickup Point -->
            <div class="form-group">
                <label for="source_pickup"><i class="fas fa-map-pin icon"></i> Pickup Point:</label>
                <input type="text" id="source_pickup" name="source_pickup" required>
            </div>

            <!-- Destination State -->
            <div class="form-group">
                <label for="destination_state"><i class="fas fa-map-marker-alt icon"></i> Destination State:</label>
                <select id="destination_state" name="destination_state" onchange="updateCityDropdown('destination')" required>
                    <option value="">Select State</option>
                </select>
            </div>

            <!-- Destination City -->
            <div class="form-group">
                <label for="destination_city"><i class="fas fa-city icon"></i> Destination City:</label>
                <select id="destination_city" name="destination_city" required>
                    <option value="">Select City</option>
                </select>
            </div>

            <!-- Drop Point -->
            <div class="form-group">
                <label for="destination_drop"><i class="fas fa-map-pin icon"></i> Drop Point:</label>
                <input type="text" id="destination_drop" name="destination_drop" required>
            </div>

            <!-- Date -->
            <div class="form-group">
                <label for="date"><i class="fas fa-calendar-alt icon"></i> Date:</label>
                <input type="date" id="date" name="date" required>
            </div>

            <!-- Number of Seats -->
            <div class="form-group">
                <label for="seats"><i class="fas fa-chair icon"></i> Number of Seats:</label>
                <input type="number" id="seats" name="seats" min="1" max="10" required>
            </div>

            <button type="submit" class="btn">Search</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2025 Bharat. All rights reserved. <a href="privacy.php">Privacy Policy</a></p>
    </footer>

    <script>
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
                            option.value = state.name; // Use state name as value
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
                            option.value = city.cid; // City ID as value
                            option.textContent = city.cname; // City name as display
                            citySelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error("Error fetching cities:", error);
                        alert("Unable to load cities. Please try again later.");
                        citySelect.innerHTML = '<option value="">Error loading cities</option>';
                    });
            }
        }
    </script>
</body>
</html>
