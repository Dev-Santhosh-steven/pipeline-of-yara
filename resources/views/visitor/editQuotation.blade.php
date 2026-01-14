<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Quotation</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">Edit Quotation</h2>

    <form action="{{ route('visitor.quotationUpdate', ['visitorID' => $visitor->id, 'quotationID' => $quotation->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="serial_no" value="{{ $quotation->serial_no }}">

        <div class="card mb-4">
            <div class="card-body">
            <h5 class="card-title">Serial No: {{ $quotation->serial_no ?? 'N/A' }}</h5>

                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $quotation->customer_name) }}" required>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $quotation->address) }}">
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', $quotation->date) }}" required>
                </div>

                <div class="form-group">
                    <label>District</label>
                    <input type="district" name="district" class="form-control" value="{{ old('date', $quotation->district) }}" required>
                </div>

                <h5 class="mt-4">ASM Details</h5>
                <div class="form-group">
                    <label>ASM Name</label>
                    <input type="text" name="asm_name" class="form-control" value="{{ old('asm_name', $quotation->asm_name) }}">
                </div>

                <div class="form-group">
                    <label>ASM Phone No</label>
                    <input type="text" name="asm_phone_no" class="form-control" value="{{ old('asm_phone_no', $quotation->asm_phone_no) }}">
                </div>

                <h5 class="mt-4">Products</h5>

@forelse($quotation->products as $index => $product)
    <div class="border p-3 mb-3">
        <input type="hidden" name="products[{{ $index }}][id]" value="{{ $product->id }}">

        <div class="form-row">
            <!-- Serial Number -->
            <div class="form-group col-md-1">
                <label>Sno</label>
                <input type="number" class="form-control" name="products[{{ $index }}][sno]" value="{{ $product->sno }}" required>
            </div>

            <!-- Product Name Input (editable) -->
            <div class="form-group col-md-3">
                <label>Product</label>
                <input type="text" name="products[{{ $index }}][product_name]" class="form-control" value="{{ $product->product_name ?? '' }}" required>
            </div>

            <!-- Model Type Input (editable) -->
            <div class="form-group col-md-3">
                <label>Model Type</label>
                <input type="text" name="products[{{ $index }}][model_type]" class="form-control" value="{{ $product->model_type ?? '' }}" required>
            </div>

            <!-- RAM -->
            <div class="form-group col-md-1">
                <label>RAM</label>
                <input type="text" class="form-control" name="products[{{ $index }}][ram]" value="{{ $product->ram }}">
            </div>

            <!-- ROM -->
            <div class="form-group col-md-1">
                <label>ROM</label>
                <input type="text" class="form-control" name="products[{{ $index }}][rom]" value="{{ $product->rom }}">
            </div>

            <!-- Other Details -->
            <div class="form-group col-md-3">
                <label>Other Details</label>
                <input type="text" class="form-control" name="products[{{ $index }}][other_details]" value="{{ $product->other_details }}">
            </div>

            <!-- Quantity -->
            <div class="form-group col-md-1">
                <label>Qty</label>
                <input type="number" class="form-control" name="products[{{ $index }}][qty]" value="{{ $product->qty }}">
            </div>

            <!-- Unit Price -->
            <div class="form-group col-md-1">
                <label>Unit Price</label>
                <input type="text" class="form-control" name="products[{{ $index }}][unit_price]" value="{{ $product->unit_price }}">
            </div>
        </div>

        <div class="form-row mt-3">
            <!-- Total Price -->
            <div class="form-group col-md-2">
                <label>Total Price</label>
                <input type="text" class="form-control" name="products[{{ $index }}][total_price]" value="{{ $product->total_price }}">
            </div>

            <!-- GST Value -->
            <div class="form-group col-md-2">
                <label>GST Value</label>
                <input type="text" class="form-control" name="products[{{ $index }}][gst_value]" value="{{ $product->gst_value }}">
            </div>

            <!-- Price Including GST -->
            <div class="form-group col-md-2">
                <label>Price Incl. GST</label>
                <input type="text" class="form-control" name="products[{{ $index }}][total_price_incl_gst]" value="{{ $product->total_price_incl_gst }}">
            </div>
        </div>
    </div>

@empty
    <p>No products available to edit.</p>
    
@endforelse


    <div class="form-group">
        <label><strong>Total Quotation Price (Incl. GST)</strong></label>
        <input type="text" name="quotation_total_incl_gst" class="form-control"
            value="{{ $quotation->quotation_total_incl_gst ?? $quotation->products->sum('total_price_incl_gst') }}" >
    </div>

                <h5 class="mt-4">Terms and Conditions</h5>
                <div class="form-group">
                    <label>Tax</label>
                    <input type="text" name="tax" class="form-control" value="Above mentioned GST included.">
                </div>
                <div class="form-group">
                    <label>Validity</label>
                    <input type="text" name="validity" class="form-control" value="The Proposal is Valid for 7 days from the date of our proposal.">
                </div>
                <div class="form-group">
                    <label>Order</label>
                    <input type="text" name="order" class="form-control" value="Purchase order to be placed in favour of M/s. YARA ELECTRONICS Pvt Ltd.">
                </div>
                <div class="form-group">
                    <label>Warranty</label>
                    <input type="text" name="warranty" class="form-control" value="{{ $quotation->warranty }}">
                </div>
                <div class="form-group">
                    <label>Freight</label>
                    <input type="text" name="freight" class="form-control" value="{{ $quotation->freight }}">
                </div>
                <div class="form-group">
                    <label>Payment</label>
                    <input type="text" name="payment" class="form-control" value="{{ $quotation->payment }}">
                </div>
                <div class="form-group">
                    <label>Delivery</label>
                    <input type="text" name="delivery" class="form-control" value="{{ $quotation->delivery }}">
                </div>
                <div class="form-group">
                    <label>Installation</label>
                    <input type="text" name="installation" class="form-control" value="{{ $quotation->installation }}">
                </div>
                <div class="form-group">
                    <label>Training</label>
                    <input type="text" name="training" class="form-control" value="Training will be provided free of cost.">
                </div>

                <button type="submit" class="btn btn-primary">Update Quotation</button>
                <a href="{{ route('visitor.list') }}" class="btn btn-secondary ml-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    </ul>
                </div>
            @endif

            <script>
                // Auto-hide the flash message after 4 seconds
                setTimeout(function () {
                    const flash = document.getElementById('flash-message');
                    if (flash) {
                        flash.classList.remove('show'); // for Bootstrap fade-out
                        flash.classList.add('fade');
                        setTimeout(() => flash.remove(), 500); // completely remove after fade
                    }
                }, 4000);
            </script>


</body>
</html>



