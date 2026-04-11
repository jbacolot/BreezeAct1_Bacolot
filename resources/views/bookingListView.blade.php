<div>
    <!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->
</div>
<div>
    <!-- He who is contented is rich. - Laozi -->
</div>
<!DOCTYPE html>
<html>
<head>
    <title>Booking List</title>
</head>
<body>

<h1>All Bookings</h1>


<table border="1">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Room</th>
        <th>Type</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Action</th>
    </tr>

    @foreach($bookings as $b)
    <tr>
        <td>{{ $b->id }}</td>
        <td>{{ $b->customer_name }}</td>
        <td>{{ $b->room_number }}</td>
        <td>{{ $b->room_type }}</td>
        <td>{{ $b->checkin_date }}</td>
        <td>{{ $b->checkout_date }}</td>
        <td>
            <a href="/bookings/edit/{{ $b->id }}">Edit</a>
            <a href="/bookings/delete/{{ $b->id }}">Delete</a>
        </td>
    </tr>
    @endforeach
</table>
</body>
</html>