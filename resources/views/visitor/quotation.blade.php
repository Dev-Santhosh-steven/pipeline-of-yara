<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/quotation_style.css') }}">
</head>

<body>   
<div class="container mt-5">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="flash-message">
                    {{ session('success') }}
                </div>
            @endif

            <script>
                setTimeout(function() {
                    var alert = document.getElementById('flash-message');
                    if (alert) {
                        alert.style.display = 'none';
                    }
                }, 5000); 
            </script>

            <script>
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            </script>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
                <a class="btn btn-sm btn-secondary" href="{{ route('visitor.demo', ['visitorId' => $visitorId]) }}">
                    <i class="fas fa-arrow-left"></i> Back to demo
                </a>
            </div>
            <div>
                <a href="{{ route('visitor.list') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> Go to List of Quotations
                </a>
            </div>
        </div>

                                    <center><h1>Quotation Form</h1></center>


    <form action="{{ route('visitor.storeQuotation', ['visitorId' => $visitorId]) }}" method="POST">
        @csrf

        <input type="hidden" name="visitor_id" value="{{ $visitorId }}">


        <div class="quotation-header">

            <div class="mb-3 form-item">
                <label for="serial_no" class="form-label">Serial No:</label>
                <input type="text" name="serial_no" id="serial_no" class="form-control" value="{{ $nextSerial }}" readonly>
            </div>


                                    <center><h3>Customer Details</h3></center>

            <div class="mb-3">
                <label for="customer_name" class="form-label">Customer Name:</label>
                <input type="text" name="customer_name" id="customer_name" class="form-control">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address:</label>
                <textarea name="address" id="address" class="form-control" rows="2"></textarea>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Date:</label>
                <input type="date" name="date" id="date" class="form-control">
            </div>

            <div class="mb-3">
                <label for="district" class="form-label">District:</label>
                <input type="text" name="district" id="district" class="form-control"  >
            </div>

        </div>

                                    <center><h3>Product Details</h3></center>


    <div class="quotation-products">

        <label>Products:</label>

        <div id="product-list">
            <div class="product-section border rounded p-3 mb-3" id="product-section-${index}">

                <div class="mb-3">
                    <label class="form-label">Sno:</label>
                    <input type="numeric" name="products[${index}][sno]" class="form-control sno text-center" required readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product:</label>
                    <select name="products[${index}][product_name]" class="form-control product-select" id="product_name_${index}" data-index="${index}" required>
                        <option value="" disabled selected hidden>Select a product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Model Type:</label>
                    <select name="products[${index}][model_type]" class="form-control model-type-select" id="model_type_${index}" data-index="${index}" required>
                        <option value="">Select Model</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">RAM:</label>
                    <input type="text" name="products[${index}][ram]" class="form-control ram" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ROM:</label>
                    <input type="text" name="products[${index}][rom]" class="form-control rom" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Other Details:</label>
                    <input type="text" name="products[${index}][other_details]" class="form-control other_details" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">QTY:</label>
                    <input type="number" name="products[${index}][qty]" class="form-control qty" value="1" min="1" style="text-align: center" required onchange="updateTotalPrice(${index})">
                </div>

                <div class="mb-3">
                    <label class="form-label">Unit Price:</label>
                    <input type="text" name="products[${index}][unit_price]" class="form-control unit-price" required readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Price:</label>
                    <input type="text" name="products[${index}][total_price]" class="form-control total_price" required readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">GST Value:</label>
                    <select name="products[${index}][gst_value]" class="form-control gst_value" required onchange="updateGST(${index})">
                        <option value="">Select GST</option>
                        <option value="18">18%</option>
                        <option value="28">28%</option>
                        <option value="other">Other</option>
                    </select>

                    <div class="mb-3 custom_gst_container" style="display:none;">
                        <input type="number" class="custom_gst" placeholder="Enter GST Value" onchange="updateGST(${index})">
                    </div>
                </div>


                <div class="mb-3">
                    <label class="form-label">Unit Price Including GST</label>
                    <input type="number" name="products[${index}][unit_price_gst_value]" id="unit_price_gst_value_${index}" class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Price Including GST:</label>
                    <input type="text" name="products[${index}][total_price_incl_gst]" class="form-control total_price_incl_gst" required readonly>
                </div>

                <div class="mb-3" id="all_products_total_container" style="display:none;">
                    <label class="form-label">Total Quotation Value:</label>
                    <input type="text" id="all_products_total_price" readonly />
                </div>

                <div class="button-group mt-2">
                    <button type="button" class="btn btn-primary add_another_product" onclick="addProduct()">Add Another Product</button>
                </div>

                <div class="mb-3 text-end">
                    <button type="button" class="btn btn-danger cancel_product">Cancel</button>
                </div>
            </div>
        </div>
    </div>

                                <center><h3>Tearms and Conditions</h3></center>


                <div class="mb-3">
                    <label for="tax" class="form-label">Tax:</label>
                    <input type="text" id="tax" class="form-control" value="Above mentioned GST included." readonly>
                </div>

                <div class="mb-3">
                    <label for="validity" class="form-label">Validity:</label>
                    <input type="text" id="validity" class="form-control" value="The Proposal is Valid for 7 days from the date of our proposal." readonly>
                </div>

                <div class="mb-3">
                    <label for="order" class="form-label">Order:</label>
                    <input type="text" id="order" class="form-control" value="Purchase order to be placed in favour of M/s. YARA ELECTRONICS Pvt Ltd." readonly>
                </div>

                <div class="mb-3">
                    <label for="warranty" class="form-label">Warranty (in Years):</label>
                    <input type="number" name="warranty" id="warranty" class="form-control" min="0" placeholder="Enter warranty in years">
                    <small class="form-text text-muted mt-1">
                        <strong>Note:</strong> Warranty covers <u>years against any manufacturing defects</u>. 
                        <br>Breakage, damage, or mishandling is <u>not covered</u> under warranty.
                    </small>
                </div>


                <div class="mb-3">
                    <label for="freight" class="form-label">Freight:</label>
                    <select name="freight" id="freight" class="form-control">
                        <option value="" disabled selected>Select status</option>
                        <option value="Included">Included</option>
                        <option value="Extra">Extra</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="payment" class="form-label">Payment:</label>
                    <input type="text" name="payment" id="payment" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="delivery" class="form-label">Delivery:</label>
                    <input type="text" name="delivery" id="delivery" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="installation" class="form-label">Installation:</label>
                    <select name="installation" id="installation" class="form-control">
                        <option value="" disabled selected>Select status</option>
                        <option value="FREE">FREE</option>
                        <option value="CHARGEABLE">CHARGEABLE</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="training" class="form-label">Training:</label>
                    <input type="text" id="training" class="form-control" value="Training will be provided free of cost." readonly>
                </div>

                                    <center><h3>ASM Details</h3></center>

                <div class="mb-3">
                    <label for="asm_name" class="form-label">ASM Name</label>
                    <select id="asm_name" name="asm_name" class="form-control" onchange="fillPhoneNo()">
                        <option value="">-- Select ASM Name --</option>
                        @foreach($asmDetails as $asm)
                            <option value="{{ $asm->asm_name }}" data-phone="{{ $asm->asm_phone_no }}">{{ $asm->asm_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="asm_phone_no" class="form label">ASM Phone Number</label>
                    <input type="text" id="asm_phone_no" name="asm_phone_no" class="form-control" readonly>
                </div>

                

                <div class="text-center">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Submit Quotation
                    </button>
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
                function updateUnitPriceGSTValue(row) {
                    let unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
                    let gstValue = row.find('.gst_value').val();
                    let gstPercent = 0;

                    if (gstValue === 'other') {
                        gstPercent = parseFloat(row.find('.custom_gst').val()) || 0;
                    } else {
                        gstPercent = parseFloat(gstValue) || 0;
                    }

                    let unitPriceInclGST = unitPrice + (unitPrice * gstPercent / 100);
                    row.find('[name$="[unit_price_gst_value]"]').val(unitPriceInclGST.toFixed(2));
                }

                $(document).on('change', '.gst_value', function () {
                    let row = $(this).closest('.product-section');
                    updateUnitPriceGSTValue(row);
                });

                $(document).on('input', '.custom_gst', function () {
                    let row = $(this).closest('.product-section');
                    updateUnitPriceGSTValue(row);
                });

                $(document).on('change', '.model-type-select', function () {
                    let row = $(this).closest('.product-section');
                    setTimeout(() => updateUnitPriceGSTValue(row), 100);  
                });

            </script>


            <script>
                function fillPhoneNo() {
                    var select = document.getElementById("asm_name");
                    var phoneInput = document.getElementById("asm_phone_no");
                    var selectedOption = select.options[select.selectedIndex];
                    var phone = selectedOption.getAttribute("data-phone");
                    phoneInput.value = phone || '';
                }
            </script>


            <script>
                $(document).on('change', '.gst_value', function () {
                    let row = $(this).closest('.product-section');
                    let selectedGST = $(this).val();
                    let customGSTContainer = row.find('.custom_gst_container');
                    let customGSTInput = row.find('.custom_gst');
                    let totalPrice = parseFloat(row.find('.total_price').val()) || 0;

                    if (selectedGST === 'other') {
                        customGSTContainer.show();
                        customGSTInput.val('');
                        row.find('[name$="[total_price_incl_gst]"]').val('');
                    } else {
                        customGSTContainer.hide();
                        let gstPercent = parseFloat(selectedGST) || 0;
                        let totalInclGST = totalPrice   + (totalPrice * gstPercent / 100);
                        row.find('[name$="[total_price_incl_gst]"]').val(totalInclGST.toFixed(2));
                    }
                });

                // When custom GST value is typed
                $(document).on('input', '.custom_gst', function () {
                    let row = $(this).closest('.product-section');
                    let customGST = parseFloat($(this).val()) || 0;
                    let totalPrice = parseFloat(row.find('.total_price').val()) || 0;

                    let totalInclGST = totalPrice + (totalPrice * customGST / 100);
                    row.find('[name$="[total_price_incl_gst]"]').val(totalInclGST.toFixed(2));
                });

                // Handle model selection to fetch unit price and calculate total
                $(document).on('change', '.model-type-select', function () {
                    let row = $(this).closest('.product-section');
                    let unitPriceInput = row.find('.unit-price');
                    let qtyInput = row.find('.qty');
                    let totalPriceInput = row.find('.total_price');

                    let modelName = $(this).val();

                    if (modelName) {
                        $.ajax({
                            url: '/get-price/' + encodeURIComponent(modelName),
                            type: 'GET',
                            success: function (response) {
                                let unitPrice = parseFloat(response.price) || 0;
                                unitPriceInput.val(unitPrice);

                                // Calculate total price based on unit price and quantity
                                let qty = parseInt(qtyInput.val()) || 1;
                                let total = unitPrice * qty;
                                totalPriceInput.val(total.toFixed(2));

                                // Now calculate the total price including GST
                                let gstPercent = parseFloat(row.find('.gst_value').val()) || 0;
                                let totalInclGST = total + (total * gstPercent / 100);
                                row.find('[name$="[total_price_incl_gst]"]').val(totalInclGST.toFixed(2));
                            },
                            error: function () {
                                alert('Error fetching price.');
                            }
                        });
                    } else {
                        unitPriceInput.val('');
                        totalPriceInput.val('');
                        row.find('[name$="[total_price_incl_gst]"]').val('');
                    }
                });

                // Recalculate total when quantity changes
                $(document).on('input', '.qty', function () {
                    let row = $(this).closest('.product-section');
                    let unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
                    let qty = parseInt($(this).val()) || 1;
                    let total = unitPrice * qty;
                    row.find('.total_price').val(total.toFixed(2));

                    // Now calculate the total price including GST
                    let gstPercent = parseFloat(row.find('.gst_value').val()) || 0;
                    let totalInclGST = total + (total * gstPercent / 100);
                    row.find('[name$="[total_price_incl_gst]"]').val(totalInclGST.toFixed(2));
                });

                // Handle product selection to fetch models dynamically
                $(document).on('change', '.product-select', function () {
                    const productId = $(this).val();
                    const index = $(this).data('index');
                    const modelDropdown = $(`.model-type-select[data-index="${index}"]`);

                    if (productId) {
                        $.ajax({
                            url: '/get-models/' + productId,
                            type: 'GET',
                            success: function (data) {
                                modelDropdown.empty();
                                modelDropdown.append('<option value="">Select Model</option>');
                                data.forEach(model => {
                                    modelDropdown.append(`<option value="${model.model_name}">${model.model_name}</option>`);
                                });
                            }
                        });
                    } else {
                        modelDropdown.empty().append('<option value="">Select Model</option>');
                    }
                });

                function updateSerialNumbers() {
                    const snoFields = document.querySelectorAll('.product-section .sno');
                    snoFields.forEach((input, i) => {
                        input.value = i + 1;
                    });
                }
                

                function addProduct() {
                    const productList = document.getElementById('product-list');
                    const index = productList.children.length;

                    const newProductHTML = `

                    
                    <div class="product-section border rounded p-3 mb-3">
                        <div class="product-section border rounded p-3 mb-3">
                            <div class="mb-3">
                                <label class="form-label">Sno:</label>
                                <input type="number" name="products[${index}][sno]" class="form-control sno text-center" value="${index + 1}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product:</label>
                            <select name="products[${index}][product_name]"
                                    class="form-control product-select"
                                    id="product_name_${index}"
                                    data-index="${index}"
                                    required>
                                <option value="">Select Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Model Type:</label>
                            <select name="products[${index}][model_type]"
                                    class="form-control model-type-select"
                                    id="model_type_${index}"
                                    data-index="${index}"
                                    required>
                                <option value="">Select Model</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">RAM:</label>
                            <input type="text" name="products[${index}][ram]" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ROM:</label>
                            <input type="text" name="products[${index}][rom]" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Other Details:</label>
                            <input type="text" name="products[${index}][other_details]" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">QTY:</label>
                            <input type="number" name="products[${index}][qty]" class="form-control qty" value="1" min="1" style="text-align:center" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Unit Price:</label>
                            <input type="text" name="products[${index}][unit_price]" class="form-control unit-price" required readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total Price:</label>
                            <input type="text" name="products[${index}][total_price]" class="form-control total_price" required readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">GST Value:</label>
                            <select name="products[${index}][gst_value]" class="form-control gst_value" required>
                                <option value="18">18%</option>
                                <option value="28">28%</option>
                                <option value="other">Other</option>
                            </select>
                            <div class="custom_gst_container" style="display: none;">
                                <label class="form-label">Custom GST Value:</label>
                                <input type="text" name="products[${index}][custom_gst]" class="form-control custom_gst" placeholder="Enter custom GST value">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="unit_price_gst_value">Unit Price Including GST</label>
                            <input type="number" step="0.01" name="products[${index}][unit_price_gst_value]" id="unit_price_gst_value" class="form-control" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total Price Including GST:</label>
                            <input type="text" name="products[${index}][total_price_incl_gst]" class="form-control" required readonly>
                        </div>

                        <!-- Add Product -->
                        <div class="button-group mt-2">
                            <button type="button" class="btn btn-primary add_another_product" onclick="addProduct()">Add Another Product</button>
                        </div>

                        <!-- Cancel Button -->
                        <div class="mb-3 text-end">
                            <button type="button" class="btn btn-danger cancel-product">Cancel</button>
                        </div>
                    </div>
                    `;

                    productList.insertAdjacentHTML('beforeend', newProductHTML);
                    updateCancelButtons();
                }

                function updateCancelButtons() {
                    const productSections = document.querySelectorAll('.product-section');
                    const canCancel = productSections.length > 1;

                    productSections.forEach(section => {
                        const cancelBtn = section.querySelector('.cancel-product');
                        if (cancelBtn) {
                            cancelBtn.style.display = canCancel ? 'inline-block' : 'none';
                        }
                    });
                }

                document.addEventListener('click', function (e) {
                    if (e.target && e.target.classList.contains('cancel-product')) {
                        const section = e.target.closest('.product-section');
                        if (section) {
                            section.remove();
                            updateCancelButtons();
                        }
                    }
                });


                document.addEventListener('DOMContentLoaded', function () {
                    updateCancelButtons(); 
                    updateSerialNumbers();
                });
            </script>

</body>
</html>
