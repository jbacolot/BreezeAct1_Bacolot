<!DOCTYPE html>
<html>
<head>
    <title>Rooms</title>
</head>
<body>

<h1>Room Status</h1>

<table border="1">
    <tr>
        <th>Room Number</th>
        <th>Type</th>
        <th>Status</th>
    </tr>

    @foreach($rooms as $r)
    <tr>
        <td>{{ $r->room_number }}</td>
        <td>{{ $r->type }}</td>
        <td>{{ $r->status }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>