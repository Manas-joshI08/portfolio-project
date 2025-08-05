<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Ticket</title>
    <link rel="stylesheet" href="ticket.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="header-left">
            <img src="logo.png" alt="BHARAT Logo" class="logo">
            <h1>BHARAT Bus Ticket</h1>
        </div>
    </header>

    <!-- Ticket Section -->
    <section class="ticket">
        <div class="ticket-details">
            <h2>Ticket Details</h2>
            <p><strong>Passenger Name:</strong> John Doe</p>
            <p><strong>Route:</strong> Delhi to Jaipur</p>
            <p><strong>Bus Type:</strong> AC Sleeper</p>
            <p><strong>Departure:</strong> 08:00 AM</p>
            <p><strong>Arrival:</strong> 12:00 PM</p>
            <p><strong>Price:</strong> ₹1500</p>
            <p><strong>Seat Number:</strong> 12A</p>
            <p><strong>Date:</strong> 15th May 2025</p>
        </div>

        <!-- Print Button -->
        <button onclick="window.print()" class="print-button">
            <i class="fas fa-print"></i> Print Ticket
        </button>
    </section>
</body>
</html>
