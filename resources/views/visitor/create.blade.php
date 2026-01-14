<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitors Entry Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>
<link rel="stylesheet" href="{{ asset('css/visitor-form.css') }}">
    <div class="container mt-5">
        <center><h2>Visitors Entry Form</h2></center>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('visitorId'))
                <a href="{{ route('visitor.demo', ['visitorId' => session('visitorId')]) }}" 
                class="btn btn-success mt-3">Go to Demo Form</a>
        @endif

        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('visitor.list') }}" class="btn btn-primary">
                <i class="fas fa-list"></i> Go to List of Quotations
            </a>
        </div>

@if(isset($visitorId))
    <div class="mb-3 text-end">
        <a href="{{ route('visitor.quotation', ['visitorId' => $visitorId]) }}" class="btn btn-warning">
            <i class="fas fa-forward"></i> Skip Demo and Go to Quotation
        </a>
    </div>
@endif


        <form action="{{ route('visitor.store') }}" method="POST" enctype="multipart/form-data">
            @csrf 

            <div class="form-group">
                <label for="customer_name_input" class="form-label">Customer Name</label>

                <input type="text" name="customer_name" id="customer_name_input" class="form-control mb-2" style="display:none;" placeholder="Enter new customer name">

                <select name="customer_name" id="customer_name_dropdown" class="form-control mb-2" style="display:none;">
                    <option value="" disabled selected>Select an existing visitor</option>
                    @foreach($existing_visitors as $visitor)
                        <option value="{{ $visitor->customer_name }}">{{ $visitor->customer_name }}</option>
                    @endforeach
                </select>

                <div class="btn-group-custom">
                    <button type="button" id="new_button" class="btn btn-outline-primary">New</button>
                    <button type="button" id="existing_button" class="btn btn-outline-secondary">Existing</button>
                </div>

                <input type="hidden" name="final_customer_name" id="final_customer_name">
            </div>


            <div class="form-row-flex">
                <div class="form-group">
                    <label for="date" class="form-label">Date:</label>
                    <input type="date" name="date" id="date" class="form-control"  value="{{ old('date', $today) }}" required>
                </div>

                
                <div class="form-group">
                    <label for="address" class="form-label">Address:</label>
                    <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
                </div>


                <div class="form-group">
                    <label for="district" class="form-label">District:</label>
                    <input type="text" name="district" id="district" class="form-control" required>
                </div>
            </div>  

            <div class="form-row-flex">

                <div class="form-group">
                    <label for="email" class="form-label">Email ID:</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="contact_no" class="form-label">Contact Number:</label>
                    <input type="tel" name="contact_no" id="contact_no" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="requirement_of_demo" class="form-label">Requiremnet of Demo:</label>
                    <input type="text" name="requirement_of_demo" id="requirement_of_demo" class="form-control" required>
                </div>
            </div>

                <div class="form-row-flex">
                    <div class="form-group">
                        <label for="website_address" class="form-label">Website Address (if company):</label>
                        <input type="url" name="website_address" id="website_address" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="products" class="form-label">Their Products (if company):</label>
                        <textarea name="products" id="products" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="brands" class="form-label">Their Brands (if company):</label>
                        <textarea name="brands" id="brands" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="visiting_card" class="form-label">Visiting Card (if company):</label>
                        <input type="file" name="visiting_card" id="visiting_card" class="form-control">
                    </div>
                </div>

            <button type="submit" class="btn btn-primary">Submit</button>


        </form>
    </div>

    <!-- Optional Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
document.addEventListener("DOMContentLoaded", function() {
    let newButton = document.getElementById('new_button');
    let existingButton = document.getElementById('existing_button');
    let dropdown = document.getElementById('customer_name_dropdown');
    let inputField = document.getElementById('customer_name_input');
    let finalCustomerName = document.getElementById('final_customer_name');

    // Handle New Customer
    newButton.addEventListener('click', function() {
        dropdown.style.display = 'none';
        inputField.style.display = 'block';
        inputField.value = ''; // Clear any previous input
        dropdown.value = ''; // Reset dropdown
        finalCustomerName.value = ''; // Clear hidden input
    });

    // Handle Existing Customer
    existingButton.addEventListener('click', function() {
        dropdown.style.display = 'block';
        inputField.style.display = 'none';
        inputField.value = ''; // Clear input
        dropdown.selectedIndex = 0; // Reset selection
        finalCustomerName.value = ''; // Clear hidden input
    });

    // Store the selected value before form submission
    document.querySelector("form").addEventListener("submit", function() {
        if (inputField.style.display === "block") {
            finalCustomerName.value = inputField.value;
        } else if (dropdown.style.display === "block") {
            finalCustomerName.value = dropdown.value;
        }
    });
});

    </script>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


</body>
</html>
