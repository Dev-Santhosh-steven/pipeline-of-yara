@php
    use Illuminate\Support\Str;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        #status { min-height: 120px; }
        .custom-multiselect { position: relative; }
        .custom-multiselect .dropdown-toggle { cursor: pointer; user-select: none; }
        .custom-multiselect .dropdown-menu {
            display: none;
            position: absolute;
            z-index: 1000;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ccc;
            background-color: #fff;
            padding: 10px;
        }
        .custom-multiselect .dropdown-item {
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .custom-multiselect .dropdown-item.selected i {
            visibility: visible;
            color: green;
        }
        .custom-multiselect .dropdown-item i {
            visibility: hidden;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4 text-uppercase">Quotation List</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="flash-message">
            {{ session('success') }}
        </div>
    @endif


    <form method="GET" action="{{ route('visitor.list') }}" class="mb-4">
        <div class="form-row align-items-end">
            <div class="col-md-6">
                <label for="status">Filter by Status:</label>
                <div class="custom-multiselect" id="statusDropdownWrapper">
                    <div class="form-control dropdown-toggle" id="dropdownTrigger">
                        <span id="dropdownPlaceholder">Select a Filter</span>
                    </div>
                    <div class="dropdown-menu" id="statusDropdown">
                        @php
                            $statusOptions = ['pending', 'approved', 'completed', 'cancelled', 'no_quotation'];
                            $selectedStatuses = request()->input('status', []);
                        @endphp
                        @foreach ($statusOptions as $statusOption)
                            <div class="dropdown-item {{ in_array($statusOption, $selectedStatuses) ? 'selected' : '' }}" data-value="{{ $statusOption }}">
                                {{ ucfirst(str_replace('_', ' ', $statusOption)) }}
                                <i class="fas fa-check ml-auto"></i>
                            </div>
                        @endforeach
                    </div>
                    <div id="selectedStatuses">
                        @foreach($selectedStatuses as $status)
                            <input type="hidden" name="status[]" value="{{ $status }}" data-status="{{ $status }}">
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('visitor.list') }}" class="btn btn-secondary w-100">Clear Filter</a>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Quotation Sno</th>
                <th>Visitor Name</th>
                <th>Requirement of Demo</th>
                <th>View Demo</th>
                <th>Quoted Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($visitors as $visitor)
            @php
                $quotations = $visitor->quotations;
            @endphp

            @if($quotations->isEmpty())
                <tr>
                    <td>{{ $visitor->id }}</td>
                    <td>{{ $visitor->date }}</td>
                    <td>-</td>
                    <td>{{ $visitor->customer_name }}</td>
                    <td>{{ $visitor->requirement_of_demo }}</td>
                    <td>
                        @if ($visitor->demoDetail)
                            <a href="{{ route('demo.view', $visitor->id) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-eye"></i> View Demo
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>-</td>
                    <td><span class="badge badge-secondary">No Quotation</span></td>
                    <td>
                        @if(!$visitor->demoDetail)
                            <a href="{{ route('visitor.demo', $visitor->id) }}" class="btn btn-outline-primary btn-sm mb-1">
                                <i class="fas fa-plus-circle"></i> Go to Demo Form
                            </a>
                        @endif

                        <a href="{{ route('visitor.quotation', $visitor->id) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Create Quotation
                        </a>
                    </td>

                </tr>
            @else
                @foreach($quotations as $quotation)
                    @php
                        $status = $quotation->is_removed ? 'cancelled' : $quotation->status;
                    @endphp
                    <tr>
                        <td>{{ $visitor->id }}</td>
                        <td>{{ $visitor->date }}</td>
                        <td>{{ $quotation->serial_no ?? '-' }}</td>
                        <td>{{ $visitor->customer_name }}</td>
                        <td>{{ $visitor->requirement_of_demo }}</td>
                        <td>
                            @if ($visitor->demoDetail)
                                <a href="{{ route('demo.view', $visitor->id) }}" class="btn btn-outline-info btn-sm" title="View Demo Details">
                                    <i class="fas fa-eye"></i> View Demo
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $quotation->customer_name }}</td>
                        <td>
                            <span class="badge 
                                @if($status === 'completed') badge-primary
                                @elseif($status === 'approved') badge-success
                                @elseif($status === 'pending') badge-warning
                                @elseif($status === 'cancelled') badge-danger
                                @else badge-secondary
                                @endif">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap">
                                <a href="{{ route('visitor.quotationShow', [$visitor->id, $quotation->id]) }}" class="btn btn-info btn-sm mr-1 mb-1">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                @if(!$quotation->is_removed && !in_array($quotation->status, ['approved', 'completed']))
                                    <a href="{{ route('visitor.quotationedit', [$visitor->id, $quotation->id]) }}" class="btn btn-warning btn-sm mr-1 mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('visitor.quotationDestroy', [$visitor->id, $quotation->id]) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-warning btn-sm mr-1 mb-1">
                                            <i class="fas fa-times-circle"></i> Cancel
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('quotation.print', [$visitor->id, $quotation->id]) }}" class="btn btn-sm mr-1 mb-1" style="background-color: #20b2aa; color: #fff;">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>
                                @if($status !== 'cancelled')
                                    <a href="{{ route('visitor.paymentDetails', $visitor->id) }}" class="btn btn-secondary btn-sm mb-1">
                                        <i class="fas fa-money-check-alt"></i> Payment
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            @endif
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('visitor.create') }}" class="btn btn-success mt-3">
        <i class="fas fa-plus"></i> Create New Quotation
    </a>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trigger = document.getElementById('dropdownTrigger');
        const dropdown = document.getElementById('statusDropdown');
        const items = dropdown.querySelectorAll('.dropdown-item');
        const selectedContainer = document.getElementById('selectedStatuses');
        const placeholder = document.getElementById('dropdownPlaceholder');
        const selectedValues = new Set();

        // Load initially selected values
        selectedContainer.querySelectorAll('input[name="status[]"]').forEach(input => {
            selectedValues.add(input.value);
        });

        // Toggle dropdown display
        trigger.addEventListener('click', function () {
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!document.getElementById('statusDropdownWrapper').contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Handle selection/deselection
        items.forEach(item => {
            const value = item.getAttribute('data-value');

            item.addEventListener('click', function () {
                item.classList.toggle('selected');
                const isSelected = item.classList.contains('selected');

                if (isSelected) {
                    selectedValues.add(value);
                    addHiddenInput(value);
                } else {
                    selectedValues.delete(value);
                    removeHiddenInput(value);
                }

                updatePlaceholder();
            });
        });

        function addHiddenInput(value) {
            if (!selectedContainer.querySelector(`[data-status="${value}"]`)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'status[]';
                input.value = value;
                input.setAttribute('data-status', value);
                selectedContainer.appendChild(input);
            }
        }

        function removeHiddenInput(value) {
            const input = selectedContainer.querySelector(`[data-status="${value}"]`);
            if (input) input.remove();
        }

        function updatePlaceholder() {
            if (selectedValues.size > 0) {
                const labels = Array.from(selectedValues).map(v => v.replace('_', ' '));
                placeholder.textContent = labels.join(', ');
            } else {
                placeholder.textContent = 'Select a Filter';
            }
        }

        // Initial placeholder update
        updatePlaceholder();
    });
</script>

</body>
</html>
