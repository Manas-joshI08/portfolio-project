<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Your Bus - BHARAT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="s14.css"> <!-- Link to new CSS file -->
</head>
<body>
    <header>
        <h1>Search Your Perfect Bus</h1>
    </header>

    <div class="filter-form-container">
        <form action="searchResults.php" method="GET" class="filter-form">
            <h2>Find Your Bus</h2>

            <!-- Destination -->
            <label for="destination"><i class="fas fa-map-marker-alt"></i> Destination:</label>
            <div class="checkbox-group">
                <input type="checkbox" id="destination1" name="destination[]" value="Bangalore">
                <label for="destination1">Bangalore</label>
                <input type="checkbox" id="destination2" name="destination[]" value="Pune">
                <label for="destination2">Pune</label>
                <input type="checkbox" id="destination3" name="destination[]" value="Hyderabad">
                <label for="destination3">Hyderabad</label>
            </div>

            <!-- Departure Time -->
            <label for="departureTime"><i class="fas fa-clock"></i> Departure Time:</label>
            <input type="time" id="departureTime" name="departureTime">

            <!-- Budget -->
            <label for="budget"><i class="fas fa-wallet"></i> Budget Range (₹):</label>
            <input type="number" id="budget" name="budget" placeholder="Enter your max budget" min="0">

            <!-- Bus Type -->
            <label for="busType"><i class="fas fa-bus"></i> Bus Type:</label>
            <div class="checkbox-group">
                <input type="checkbox" id="busType1" name="busType[]" value="AC">
                <label for="busType1">AC</label>
                <input type="checkbox" id="busType2" name="busType[]" value="Non-AC">
                <label for="busType2">Non-AC</label>
                <input type="checkbox" id="busType3" name="busType[]" value="Sleeper">
                <label for="busType3">Sleeper</label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Search</button>
        </form>
    </div>
</body>
</html>
