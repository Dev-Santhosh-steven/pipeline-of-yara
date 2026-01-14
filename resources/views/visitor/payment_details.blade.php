<!-- resources/views/payment_details.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Customer Payment Details</h2>

@if($quotation)
    @php
        $totalAmount = $quotation->products->sum('total_price_incl_gst');
        $totalPaid = $visitor->payments->where('quotation_id', $quotation->id)->sum('amount');
    @endphp

        <div class="card p-4">
            <div class="form-group">
                <label><strong>Customer Name:</strong></label>
                <p>{{ $quotation->customer_name }}</p>
            </div>

            <div class="form-group">
                <label><strong>Billed Date (Invoice Date):</strong></label>
                <p>
                    {{ $quotation->invoice_date ? \Carbon\Carbon::parse($quotation->invoice_date)->format('d-m-Y') : 'N/A' }}
                </p>
            </div>

            <div class="form-group">
                <label><strong>Due Ending Date (45 days from billed date):</strong></label>
                <p>
                    {{ $quotation->invoice_date ? \Carbon\Carbon::parse($quotation->invoice_date)->addDays(45)->format('d-m-Y') : 'N/A' }}
                </p>
            </div>

            <div class="form-group">
                <label><strong>Invoice No:</strong></label>
                <p>{{ $quotation->invoice_no ?? 'N/A' }}</p>
            </div>

            <div class="form-group">
                <label><strong>ASM Name:</strong></label>
                <p>{{ $visitor->quotation->asm_name ?? 'N/A' }}</p>
            </div>

            <div class="form-group">
                <label><strong>Total Amount (Incl. GST):</strong></label>
                <p>₹{{ number_format($totalAmount, 2) }}</p>
            </div>

            <div class="form-group">
                <label><strong>Total Paid:</strong></label>
                <p>₹{{ number_format($totalPaid, 2) }}</p>
            </div>

            <div class="form-group">
                <label><strong>Outstanding Amount:</strong></label>
                <p>₹{{ number_format($totalAmount - $totalPaid, 2) }}</p>
            </div>

        </div>

        <!-- Payment Section -->
        <div class="mt-4">
            <h4>Payment Dates</h4>

            @if($totalPaid < $totalAmount)
                <!-- Payment Form -->
                <form action="{{ route('visitor.storePayment', $visitor->id) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Payment Date</label>
                            <input type="date" name="payment_date" class="form-control" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Amount (₹)</label>
                            <input type="number" step="0.01" name="amount" class="form-control" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Payment Mode</label>
                            <select name="payment_mode" class="form-control" required>
                                <option value="">Select</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cheque">Cheque</option>
                                <option value="UPI">UPI</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>UTR No (optional)</label>
                            <input type="text" name="utr_no" class="form-control">
                        </div>
                    </div>

                    <!-- New Fields: Clearance Date and Comments -->
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Clearance Date</label>
                            <input type="date" name="clearance_date" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Comments</label>
                            <textarea name="comments" class="form-control" rows="3" placeholder="Add any comments"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Submit Payment</button>
                </form>
            @else
                <div class="alert alert-success">
                    ✅ <strong>Payment fully received.</strong>
                </div>
            @endif

            <a href="{{ route('visitor.printPayment', $visitor->id) }}" class="btn btn-primary mt-3" target="_blank">
                <i class="fas fa-print"></i> Print Payment PDF
            </a>


            <!-- List of Existing Payments -->
            @if($visitor->payments && $visitor->payments->count() > 0)
                <ul class="list-group">
                    @foreach($visitor->payments as $payment)
                        <li class="list-group-item">
                            <strong>Date:</strong> {{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }} |
                            <strong>Amount:</strong> ₹{{ number_format($payment->amount, 2) }} |
                            <strong>Mode:</strong> {{ $payment->payment_mode }} |
                            <strong>UTR No:</strong> {{ $payment->utr_no ?? 'N/A' }} |
                            <strong>Clearance Date:</strong> {{ $payment->clearance_date ? \Carbon\Carbon::parse($payment->clearance_date)->format('d-m-Y') : 'N/A' }} |
                            <strong>Comments:</strong> {{ $payment->comments ?? 'N/A' }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No payments recorded yet.</p>
            @endif
        </div>
    @else
        <div class="alert alert-warning">No quotation found for this visitor.</div>
    @endif

    <a href="{{ route('visitor.list') }}" class="btn btn-secondary mt-4">Back to List</a>
</div>
</body>
</html>
