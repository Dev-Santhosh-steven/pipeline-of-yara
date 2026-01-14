// Handle GST value change (including 'Other' input)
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
        let totalInclGST = totalPrice + (totalPrice * gstPercent / 100);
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

                let qty = parseInt(qtyInput.val()) || 1;
                let total = unitPrice * qty;
                totalPriceInput.val(total.toFixed(2));
            },
            error: function () {
                alert('Error fetching price.');
            }
        });
    } else {
        unitPriceInput.val('');
        totalPriceInput.val('');
    }
});

// Recalculate total when quantity changes
$(document).on('input', '.qty', function () {
    let row = $(this).closest('.product-section');
    let unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
    let qty = parseInt($(this).val()) || 1;
    let total = unitPrice * qty;
    row.find('.total_price').val(total.toFixed(2));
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

// Add a new product section
function addProduct() {
    const productList = document.getElementById('product-list');
    const index = productList.children.length;

    const newProductHTML = `

        <div class="mb-3">
            <label class="form-label">Sno:</label>
            <input type="numeric" name="products[${index}][sno]" class="form-control" required>
        </div>


        <div class="product-section border rounded p-3 mb-3">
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
                <label class="form-label">QTY:</label>
                <input type="number" name="products[${index}][qty]" class="form-control qty" value="1" min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Unit Price:</label>
                <input type="text" name="products[${index}][unit_price]" class="form-control unit-price" required readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Price:</label>
                <input type="text" name="products[${index}][total_price]" class="form-control total-price" required readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">GST Value:</label>
                <select name="products[${index}][gst_value]" class="form-control gst_value" required>
                    <option value="0">0%</option>
                    <option value="5">5%</option>
                    <option value="12">12%</option>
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
                <label class="form-label">Total Price Including GST:</label>
                <input type="text" name="products[${index}][total_price_incl_gst]" class="form-control" required readonly>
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

// Update the cancel buttons display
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

// Event Delegation: Cancel button click
document.addEventListener('click', function (e) {
    if (e.target && e.target.classList.contains('cancel-product')) {
        const section = e.target.closest('.product-section');
        if (section) {
            section.remove();
            updateCancelButtons();
        }
    }
});

// On DOM load
document.addEventListener('DOMContentLoaded', function () {
    updateCancelButtons(); // Apply initial rule if only one product section
});
