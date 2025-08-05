<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BHARAT Bus Schedule</title>
    <link rel="stylesheet" href="s15.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="header-left">
            <!-- Logo -->
            <img src="logo.jpg" alt="BHARAT Logo" class="logo">
            <h1>BHARAT Bus Schedule</h1>
            <!-- Hamburger Menu for Mobile -->
            <div class="hamburger-menu" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <a href="index.html" class="active"><i class="fas fa-home"></i> Home</a>
        <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
        <a href="contact.php"><i class="fas fa-phone"></i> Contact</a>
        <a href="filter.html"><i class="fas fa-filter"></i> Filter Buses</a>
        <a href="history.html"><i class="fas fa-history"></i> History</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Filter Section -->
        <section class="filter">
            <h2>Filter Bus Schedules</h2>
            <form id="filterForm">
                <!-- Dropdown for Filter Options -->
                <label for="route">Select Route:</label>
                <select name="route" id="route">
                    <option value="all">All Routes</option>
                    <option value="Delhi to Jaipur">Delhi to Jaipur</option>
                    <option value="Mumbai to Ahmedabad">Mumbai to Ahmedabad</option>
                    <option value="Bangalore to Delhi">Bangalore to Delhi</option>
                </select>

                <label for="busType">Bus Type:</label>
                <select name="busType" id="busType">
                    <option value="all">All Bus Types</option>
                    <option value="AC Sleeper">AC Sleeper</option>
                    <option value="Non-AC">Non-AC</option>
                    <option value="Luxury AC">Luxury AC</option>
                </select>

                <label for="price">Max Price:</label>
                <input type="number" id="price" placeholder="Enter max price">

                <!-- Filter Button -->
                <button type="button" onclick="filterTable()">Apply Filter</button>
            </form>
        </section>

        <!-- Schedule Section -->
        <section class="schedule">
            <h2>Available Bus Schedules</h2>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Route</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Bus Type</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch schedules from the database dynamically
                    $sql = "SELECT * FROM bus_schedule";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['route'] . "</td>";
                            echo "<td>" . $row['departure_time'] . "</td>";
                            echo "<td>" . $row['arrival_time'] . "</td>";
                            echo "<td>" . $row['bus_type'] . "</td>";
                            echo "<td>₹" . $row['price'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No schedules found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        // Toggle Sidebar Functionality
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("open");
        }

        // Filter Functionality
        function filterTable() {
            const route = document.getElementById("route").value.toLowerCase();
            const busType = document.getElementById("busType").value.toLowerCase();
            const maxPrice = document.getElementById("price").value;

            const rows = document.querySelectorAll(".schedule-table tbody tr");

            rows.forEach(row => {
                const routeCell = row.children[0].innerText.toLowerCase();
                const typeCell = row.children[3].innerText.toLowerCase();
                const priceCell = parseFloat(row.children[4].innerText.replace("₹", ""));

                let isVisible = true;

                if (route !== "all" && !routeCell.includes(route)) isVisible = false;
                if (busType !== "all" && !typeCell.includes(busType)) isVisible = false;
                if (maxPrice && priceCell > parseFloat(maxPrice)) isVisible = false;

                row.style.display = isVisible ? "" : "none";
            });
        }
    </script>
</body>
</html>
