<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation - Visitor #{{ $visitor->id }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        @page { size: A4; margin: 15mm; }

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Roboto:wght@700&family=Merriweather:wght@700&display=swap');

        body { font-family: 'Roboto', sans-serif; color: #333; background-color: #f8f9fa; }

        .print-wrapper {
            background: #fff;
            padding: 25px;
            border: 1px solid #ccc;
            margin: auto;
            width: 96%;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .header-logo { width: 150px; }

        .quotation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .quotation-title { font-size: 26px; font-weight: bold; }

        table { border: 2px solid black; }
        table th {
            font-size: 16px;
            vertical-align: top;
            white-space: normal;
            background-color: #343a40;
            color: #fff;
            border: 1px solid black;
        }

        table td {
            font-size: 15px;
            vertical-align: top;
            white-space: normal;
            border: 1px solid black;
            color: #000;
        }

        .product-name { font-size: 13px; font-weight: bold; text-align: center; display: block; margin-bottom: 4px; }
        .product-details { font-size: 11px; color: black; }

        ul { padding-left: 1.2rem; }
        .no-print { margin-bottom: 20px; }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            text-align: center;
            color: #888;
        }

        @media print {
            .no-print { display: none !important; }

            .print-wrapper {
                border: none;
                box-shadow: none;
                margin: 0;
                width: 100%;
            }

            .cancelled-watermark {
                position: fixed;
                top: 35%;
                left: 15%;
                width: 70%;
                text-align: center;
                font-size: 100px;
                color: rgba(255, 0, 0, 0.15);
                transform: rotate(-30deg);
                z-index: 9999;
                pointer-events: none;
            }
        }

        .cancelled-watermark {
            position: absolute;
            top: 35%;
            left: 15%;
            width: 70%;
            text-align: center;
            font-size: 100px;
            color: rgba(255, 0, 0, 0.15);
            transform: rotate(-30deg);
            z-index: 9999;
            pointer-events: none;
        }
    </style>
</head>
<body>

@if($quotation->status === 'cancelled' || $quotation->is_removed)
    <div class="cancelled-watermark">CANCELLED</div>
@endif

<div class="container mt-3 print-wrapper" id="printableArea">

    <div class="no-print text-right">
        <button class="btn btn-success" onclick="window.print()">Download / Print PDF</button>
        <a href="{{ route('visitor.list') }}" class="btn btn-secondary">Back to List</a>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="showGrandTotal">
            <label class="form-check-label" for="showGrandTotal">Show Grand Total</label>
        </div>
    </div>

    <!-- Header Section -->
    <div class="quotation-header">
        <h2 style="color: #be0000; font-size: 35px; font-weight: bold; margin: 0; font-family: 'Abril Fatface', serif;">YARA ELECTRONICS</h2>
        <img src="{{ asset('images/logo.png') }}" alt="Company Logo" class="header-logo">
    </div>

    <hr style="border-top: 2px solid #000; margin: 10px 0;">

    <div class="d-flex justify-content-between mb-2">
        <div>
            <p class="mb-0"><strong>CIN:</strong> U27106TZ2009PTC015496</p>
        </div>
        <div class="text-right">
            <p class="mb-0">PVG TOWERS, 473, Avinashi Road</p>
            <p class="mb-0">Peelamedu, Coimbatore-641 004</p>
            <p class="mb-0">Phone: +91 96777 12000</p>
            <p class="mb-0">sales@yaraelectronics.com</p>
        </div>
    </div>

    <!-- Quotation Title -->
    <div class="text-center my-4">
        <h3 style="text-decoration: underline; font-weight: bold;">QUOTATION</h3>
    </div>

    <!-- TO + Serial No. + Date -->
    <div class="d-flex justify-content-between">
        <div>
            <p><strong>TO,</strong></p>
            <p class="mb-0" style="padding-left: 1.5rem;">{{ $quotation->customer_name ?? 'N/A' }}</p>
            <p class="mb-0" style="padding-left: 1.5rem;">{{ $quotation->address ?? 'N/A' }}</p>
        </div>
        <div class="text-right">
            <p class="mb-0"><strong>Serial No:</strong> {{ $quotation->serial_no ?? 'N/A' }}</p>
            <p class="mb-0"><strong>Date:</strong> {{ $quotation->date ? \Carbon\Carbon::parse($quotation->date)->format('d-m-Y') : 'N/A' }}</p>
        </div>
    </div><br>

    <p class="font-weight-bold mb-1">We are pleased to quote the pricing for Commercial displays,</p>

    @if($quotation->products->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead class="thead-light text-center">
                    <tr>
                        <th>Sno</th>
                        <th>Description of Goods</th>
                        <th>QTY</th>
                        <th>Tax</th>
                        <th>Unit Price incl GST</th>
                        <th>Price Incl. GST</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quotation->products as $product)
                        <tr>
                            <td class="text-center align-middle">{{ $product->sno }}</td>
                            <td>
                                <div class="text-center font-weight-bold" style="font-size: 0.9rem;">
                                    {{ $product->product_name }}
                                </div>
                                <div class="text-center small text-muted">
                                    {{ $product->model_type }},
                                    {{ $product->ram }},
                                    {{ $product->rom }},
                                    {{ $product->other_details }}
                                </div>
                            </td>
                            <td class="text-center align-middle">{{ $product->qty }}</td>
                            <td class="text-center align-middle">{{ $product->gst_value}}</td>
                            <td class="text-center align-middle">{{ number_format($product->unit_price_gst_value, 2) }}</td>
                            <td class="text-center align-middle">{{ number_format($product->total_price_incl_gst, 2) }}</td>
                        </tr>
                    @endforeach

                    <tr id="grandTotalRow" style="display: none;">
                        <td colspan="5" class="text-right font-weight-bold">Grand Total (Incl. GST)</td>
                        <td class="text-center font-weight-bold">
                            {{ number_format($quotation->products->sum('total_price_incl_gst'), 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <p>No products listed in this quotation.</p>
    @endif

    <h5 style="text-decoration: underline;" class="mt-4"><strong>Terms & Conditions:</strong></h5>
    <ol>
        <li><strong>Tax:</strong> Above mentioned GST included.</li>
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
    </ol>

    <div class="mt-4">
        <p>Please feel free to call us in case of any queries. We assure you our best services and support at all 
        times. Awaiting for your valuable order.</p>
    </div>

    <div class="mt-4 text-left">
        <p><strong>Thanks & Regards,</strong></p>
        <p>{{ $quotation->asm_name ?? 'N/A' }}</p>
        <p>{{ $quotation->asm_phone_no ?? 'N/A' }}</p>
    </div>

    <div class="footer">
        <p>Generated by YARA ELECTRONICS | www.yaraelectronics.com</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const radio = document.getElementById('showGrandTotal');
            const totalRow = document.getElementById('grandTotalRow');

            radio.addEventListener('change', function () {
                totalRow.style.display = this.checked ? 'table-row' : 'none';
            });
        });
    </script>
</div>
</body>
</html>
