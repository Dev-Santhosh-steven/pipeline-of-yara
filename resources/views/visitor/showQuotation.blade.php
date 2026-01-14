<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">Quotation Details</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Serial No: {{ $quotation->serial_no ?? 'N/A' }}</h5>
            <p class="card-text"><strong>Customer Name:</strong> {{ $quotation->customer_name ?? 'N/A' }}</p>
            <p class="card-text"><strong>Address:</strong> {{ $quotation->address ?? 'N/A' }}</p>
            <p class="card-text"><strong>Date:</strong> {{ $quotation->date ? \Carbon\Carbon::parse($quotation->date)->format('d-m-Y') : 'N/A' }}</p>

            @if($quotation)
                <!-- ASM Details Section -->
                <h5 class="mt-4">ASM Details</h5>
                <p><strong>ASM Name:</strong> {{ $quotation->asm_name ?? 'N/A' }}</p>
                <p><strong>ASM Phone No:</strong> {{ $quotation->asm_phone_no ?? 'N/A' }}</p>

                <!-- Quotation Products -->
                <h5 class="mt-4">Products</h5>
                @if($quotation->products->isNotEmpty())
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Sno</th>
                            <th>Product</th>
                            <th>Model Type</th>
                            <th>Tax</th>
                            <th>RAM</th>
                            <th>ROM</th>
                            <th>OTHER DETAILS</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>GST Value</th>
                            <th>Unit Price GST Value</th>
                            <th>Price Incl. GST</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($quotation->products as $product)
                            <tr>
                                <td>{{ $product->sno }}</td>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ $product->model_type }}</td>
                                <td>{{ $product->gst_value }}% Tax Included.</td>
                                <td>{{ $product->ram }}</td>
                                <td>{{ $product->rom }}</td>
                                <td>{{ $product->other_details }}</td>
                                <td>{{ $product->qty }}</td>
                                <td>{{ $product->unit_price }}</td>
                                <td>{{ $product->gst_value }}</td>
                                <td>{{ $product->unit_price_gst_value }}</td>
                                <td>{{ $product->total_price_incl_gst }}</td>
                            </tr>
                        @endforeach
                        @php
                            $totalInclGst = $quotation->products->sum('total_price_incl_gst');
                        @endphp
                        <tr>
                            <td colspan="11" class="text-right"><strong>Grand Total (Incl. GST):</strong></td>
                            <td><strong>₹{{ number_format($totalInclGst, 2) }}</strong></td>
                        </tr>
                        </tbody>
                    </table>
                @else
                    <p>No products found for this quotation.</p>
                @endif

                <!-- Terms and Conditions -->
                <h5 class="mt-4">Terms and Conditions</h5>
                <ul>
                    <li><strong>Tax:</strong> Above mentioned GST included</li>
                    <li><strong>Validity:</strong> The Proposal is Valid for 7 days from the date of our proposal.</li>
                    <li><strong>Order:</strong> Purchase order to be placed in favour of M/s. YARA ELECTRONICS Pvt Ltd.</li>
                    <li><strong>Warranty:</strong> {{ $quotation->warranty }} year{{ $quotation->warranty > 1 ? 's' : '' }} 
                        against any manufacturing defects. 
                        Breakage / damage or mishandling is Not covered under warranty.
                    </li>
                    <li><strong>Freight:</strong> {{ $quotation->freight }}</li>
                    <li><strong>Payment:</strong> {{ $quotation->payment }}</li>
                    <li><strong>Delivery:</strong> {{ $quotation->delivery }}</li>
                    <li><strong>Installation:</strong> {{ $quotation->installation }}</li>
                    <li><strong>Training:</strong>Training will be provided free of cost.</li>
                </ul>
            @else
                <p>No quotation found for this visitor.</p>
            @endif
        </div>

        <!-- Invoice Approval Section -->
        @php
            $status = optional($quotation)->is_removed ? 'cancelled' : optional($quotation)->status;
        @endphp

        @if(in_array($status, ['approved', 'completed', 'cancelled']))
            <div class="alert alert-success mt-4">
                <strong>Status:</strong> {{ ucfirst($status) }}
            </div>

            @if($quotation->invoice_no && $quotation->invoice_date)
                <div class="mt-3">
                    <p><strong>Invoice No:</strong> {{ $quotation->invoice_no }}</p>
                    <p><strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($quotation->invoice_date)->format('d-m-Y') }}</p>
                </div>
            @endif
        @else
            <div class="mt-4" id="approveBtnContainer">
                <button class="btn btn-success" id="approveBtn" onclick="showInvoiceForm()">Approve</button>
            </div>

            <form method="POST" action="{{ route('visitor.quotation.submitInvoice', [$visitor->id, $quotation->id]) }}" id="invoiceForm" style="display: none;" class="mt-3">
                @csrf
                <div class="form-group">
                    <label for="invoice_no">Invoice No:</label>
                    <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="INV{{ now()->format('YmdHis') }}" readonly>
                </div>

                <div class="form-group">
                    <label for="invoice_date">Invoice Date:</label>
                    <input type="date" class="form-control" id="invoice_date" name="invoice_date" required>
                </div>

                <button type="submit" class="btn btn-primary">Submit Invoice</button>
            </form>
        @endif

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
        @endif

    </div>

    <a href="{{ route('visitor.list') }}" class="btn btn-secondary">Back to List</a>
</div>

<script>
    window.onload = function () {
        let status = "{{ optional($quotation)->is_removed ? 'cancelled' : optional($quotation)->status }}";

        if (status === "approved" || status === "completed" || status === "cancelled") {
            const approveBtn = document.getElementById("approveBtn");
            const approveBtnContainer = document.getElementById("approveBtnContainer");
            const invoiceForm = document.getElementById("invoiceForm");

            if (approveBtn) approveBtn.style.display = "none";
            if (approveBtnContainer) approveBtnContainer.style.display = "none";
            if (invoiceForm) invoiceForm.style.display = "none";
        }
    };

    function showInvoiceForm() {
        const approveBtn = document.getElementById("approveBtn");
        const approveBtnContainer = document.getElementById("approveBtnContainer");
        const invoiceForm = document.getElementById("invoiceForm");

        if (approveBtn) approveBtn.style.display = "none";
        if (approveBtnContainer) approveBtnContainer.style.display = "none";
        if (invoiceForm) invoiceForm.style.display = "block";
    }
</script>
</body>
</html>
