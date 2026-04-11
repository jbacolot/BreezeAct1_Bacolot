<div>
    <!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
</div>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Details</title>
</head>
<body>


<h1>Payment Form</h1>

<form method="POST" action="/payments/store">
    @csrf

    <input name="customer_name" placeholder="Customer Name"><br><br>
    <input name="room_number" placeholder="Room Number"><br><br>
    <input name="amount" placeholder="Amount"><br><br>

    <select name="payment_method">
        <option>Cash</option>
        <option>GCash</option>
    </select><br><br>

    <button>Submit Payment</button>
</form>

<hr>

<h2>Payment Records</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Room</th>
        <th>Amount</th>
        <th>Method</th>
    </tr>

    @foreach($payments as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->customer_name }}</td>
        <td>{{ $p->room_number }}</td>
        <td>{{ $p->amount }}</td>
        <td>{{ $p->payment_method }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>

