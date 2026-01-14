<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Details Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/demo_style.css') }}">
</head>
<body>
<div class="container mt-5 p-4 rounded shadow">
    <h2 class="text-dark">Demo Details Form</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some errors with your submission:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ Show only if no demo details are already stored --}}
    @if (!$demoExists)
        <form action="{{ route('demo.store') }}" method="POST">
            @csrf

            <input type="hidden" name="visitor_id" value="{{ $visitorId }}">

            <div class="mb-3">
                <label for="customer_name" class="form-label">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" value="{{ $customer_name }}" class="form-control" readonly>
            </div>

            <div class="form-row-flex mb-3">
                <div class="form-group">
                    <label for="demo_given_at" class="form-label">Demo Given At:</label>
                    <input type="date" name="demo_given_at" id="demo_given_at" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="dealer_name" class="form-label">Dealer's Name:</label>
                    <input type="text" name="dealer_name" id="dealer_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="place_of_demo" class="form-label">Place of Demo:</label>
                    <input type="text" name="place_of_demo" id="place_of_demo" class="form-control" required>
                </div>
            </div>

            <div class="form-row-flex mb-3">
                <div class="form-group">
                    <label for="district" class="form-label">District:</label>
                    <input type="text" name="district" id="district" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Product:</label>
                    <select name="product" class="form-control" id="product" required>
                        <option value="" disabled selected hidden>Select a product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="attendees" class="form-label">Attendees:</label>
                    <textarea name="attendees" id="attendees" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="form-row-flex mb-3">
                <div class="form-group">
                    <label for="requirement" class="form-label">Requirement:</label>
                    <textarea name="requirement" id="requirement" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="category" class="form-label">Category:</label>
                    <select name="category" id="category" class="form-control" required>
                        <option value="" disabled selected>Select category</option>
                        <option value="Hot">Hot</option>
                        <option value="Cold">Cold</option>
                        <option value="Warm">Warm</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status" class="form-label">Status:</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="" disabled selected>Select status</option>
                        <option value="option-1">option-1</option>
                        <option value="option-2">option-2</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="remarks" class="form-label">Remarks:</label>
                    <textarea name="remarks" id="remarks" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>

            <div class="btn-group-custom mt-4">
                <a href="{{ route('visitor.create') }}" class="btn btn-secondary">Back to Visitors Entry Form</a>
            </div>
        </form>
    @else
        <div class="alert alert-info mt-3">
            Demo details submitted successfully.
        </div>

        <div class="d-flex justify-content-start gap-2 mt-4">
            <a href="{{ route('visitor.quotation', ['visitorId' => $visitorId]) }}" class="btn btn-primary">
                <i class="fas fa-file-invoice"></i> Go to Quotation
            </a>
            <a href="{{ route('visitor.list') }}" class="btn btn-outline-dark">
                <i class="fas fa-list"></i> Go to List
            </a>
        </div>
    @endif
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
