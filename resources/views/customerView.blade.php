<div>
    <!-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci -->
</div>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Information</title>
</head>
<body>

<h1>Customer Records</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Email</th>
    </tr>

    @foreach($customers as $c)
    <tr>
        <td>{{ $c->id }}</td>
        <td>{{ $c->name }}</td>
        <td>{{ $c->address }}</td>
        <td>{{ $c->contact_number }}</td>
        <td>{{ $c->email }}</td>
    </tr>
    @endforeach
</table>
</body>
</html>