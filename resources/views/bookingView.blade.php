<div>
    <!-- He who is contented is rich. - Laozi -->
</div>
<!DOCTYPE html>
<html>
<head>
   
    <title>Booking Form</title>
</head>
<body>
    <h1>Booking Form</h1>

<form method="POST" action="/bookings/store">
    @csrf

    <input name="customer_name" placeholder="Customer Name"><br><br>
    <input name="room_number" placeholder="Room Number"><br><br>
    <input name="room_type" placeholder="Room Type"><br><br>
    <input type="date" name="checkin_date"><br><br>
    <input type="date" name="checkout_date"><br><br>
    <input name="address" placeholder="Address"><br><br>
    <input name="contact_number" placeholder="Contact Number"><br><br>
    <input name="email" placeholder="Email"><br><br>

    <button type="submit">Submit Booking</button>
</form>
    
</body>
</html>