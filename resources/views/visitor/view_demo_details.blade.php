<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Demo Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5 p-4 border rounded shadow">
    <h2 class="mb-4">Demo Details for {{ $visitor->customer_name }}</h2>

    <table class="table table-bordered">
        <tbody>
            <tr>
                <th>Customer Name</th>
                <td>{{ $visitor->customer_name }}</td>
            </tr>
            <tr>
                <th>Demo Given At</th>
                <td>{{ \Carbon\Carbon::parse($demo->demo_given_at)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Dealer's Name</th>
                <td>{{ $demo->dealer_name }}</td>
            </tr>
            <tr>
                <th>Place of Demo</th>
                <td>{{ $demo->place_of_demo }}</td>
            </tr>
            <tr>
                <th>District</th>
                <td>{{ $demo->district }}</td>
            </tr>
            <tr>
                <th>Product</th>
                <td>{{ $product ? $product->name : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Attendees</th>
                <td>{{ $demo->attendees }}</td>
            </tr>
            <tr>
                <th>Requirement</th>
                <td>{{ $demo->requirement }}</td>
            </tr>
            <tr>
                <th>Category</th>
                <td>{{ $demo->category }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $demo->status }}</td>
            </tr>
            <tr>
                <th>Remarks</th>
                <td>{{ $demo->remarks }}</td>
            </tr>
        </tbody>
    </table>

    <a href="{{ route('visitor.list') }}" class="btn btn-secondary mt-3">Back to Visitor List</a>
</div>
</body>
</html>
