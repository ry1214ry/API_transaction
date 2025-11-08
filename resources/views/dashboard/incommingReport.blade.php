@extends('layouts.dashboard')
@section('title', 'Incoming Report')
@section('favicon')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/home.png') }}">
@endsection
@section('content')

<div class="container py-1 py-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <h1 class="text-primary fw-bold mb-3 mb-md-0 fs-4">
            <i class="fas fa-database me-2 text-info"></i> Incoming Data Report
        </h1>
        <div class="d-flex gap-2">
            <button id="exportExcelBtn" class="btn btn-success d-flex align-items-center shadow rounded-pill px-3 btn-sm">
                <i class="fas fa-file-excel me-2"></i> Export Excel
            </button>
            <button id="exportPdfBtn" class="btn btn-danger d-flex align-items-center shadow rounded-pill px-3 btn-sm">
                <i class="fas fa-file-pdf me-2"></i> Export PDF
            </button>
        </div>
    </div>

    <div class="row mb-4 justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <form method="GET" action="{{ route('incommingReport') }}" class="d-flex">
                <input type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    class="form-control form-control-sm me-2 rounded-pill shadow-sm border-primary"
                    placeholder="🔍 Search by name, account, or merchant...">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm flex-shrink-0">
                    <i class="fas fa-search me-1"></i> Search
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-primary text-dark">
                                <tr>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col" class="d-none d-lg-table-cell">Source Account</th> {{-- Hide on mobile/tablet --}}
                                    <th scope="col">Amount</th>
                                    <th scope="col" class="d-none d-md-table-cell">Currency</th> {{-- Hide on mobile --}}
                                    <th scope="col">Status</th>
                                    <th scope="col" class="d-none d-xl-table-cell">Merchant ID</th> {{-- Hide until extra large screen --}}
                                    <th scope="col" class="d-none d-lg-table-cell">Transaction Hash</th> {{-- Hide on mobile/tablet --}}
                                    <th scope="col" class="d-none d-md-table-cell">Created At</th> {{-- Hide on mobile --}}
                                    <th scope="col" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($incommingData as $data)
                                <tr>
                                    <td>{{ $data->customer_name }}</td>
                                    <td class="d-none d-lg-table-cell text-truncate" style="max-width: 150px;">{{ $data->src_account_id }}</td>
                                    <td class="text-success fw-bold">{{ number_format($data->amount,2) }}</td>
                                    <td class="d-none d-md-table-cell">{{ $data->currency }}</td>
                                    <td>
                                        @php
                                        $status_class = match(strtolower($data->status)) {
                                        'completed' => 'bg-success',
                                        'pending' => 'bg-warning text-dark',
                                        'failed' => 'bg-danger',
                                        default => 'bg-secondary'
                                        };
                                        @endphp
                                        <span class="badge rounded-pill {{ $status_class }} px-2 py-1">
                                            {{ ucfirst($data->status ?? 'N/A') }}
                                        </span>
                                    </td>
                                    <td class="d-none d-xl-table-cell">{{ $data->merchant_id }}</td>
                                    <td class="d-none d-lg-table-cell text-truncate" style="max-width: 150px;">{{ $data->trx_hash }}</td>
                                    <td class="d-none d-md-table-cell">{{ $data->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info view-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewModal"
                                            data-src_account_id="{{ e($data->src_account_id) }}"
                                            data-amount="{{ number_format($data->amount,2) }}"
                                            data-create_time="{{ e($data->create_time) }}"
                                            data-merchant_id="{{ e($data->merchant_id) }}"
                                            data-trx_hash="{{ e($data->trx_hash) }}"
                                            data-terminalLabel="{{ e($data->terminalLabel) }}"
                                            data-currency="{{ e($data->currency) }}"
                                            data-storeName="{{ e($data->storeName) }}"
                                            data-ext_id="{{ e($data->ext_id) }}"
                                            data-appr_code="{{ e($data->appr_code) }}"
                                            data-customer_name="{{ e($data->customer_name) }}"
                                            data-trx_short_hash="{{ e($data->trx_short_hash) }}"
                                            data-trn_type="{{ e($data->trn_type) }}"
                                            data-billNumber="{{ e($data->billNumber) }}"
                                            data-fccref="{{ e($data->fccref) }}"
                                            data-status="{{ ucfirst($data->status) }}"
                                            data-body="{{ e($data->body) }}">
                                            <i class="fas fa-eye"></i><span class="d-none d-md-inline ms-1">View</span>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">
                                        <i class="fas fa-inbox fa-lg d-block mb-2"></i>
                                        No incoming data available
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            @if ($incommingData->hasPages())
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm pagination-rounded">
                    {{-- Previous Page Link --}}
                    @if ($incommingData->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">«</span></li>
                    @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $incommingData->previousPageUrl() }}" rel="prev">«</a>
                    </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($incommingData->links()->elements[0] as $page => $url)
                    @if ($page == $incommingData->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($incommingData->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $incommingData->nextPageUrl() }}" rel="next">»</a>
                    </li>
                    @else
                    <li class="page-item disabled"><span class="page-link">»</span></li>
                    @endif
                </ul>
            </nav>
            @endif
        </div>
    </div>

</div>

<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-eye me-2"></i> Transaction Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <tbody>
                            <tr>
                                <th class="w-25">Customer Name</th>
                                <td id="modalCustomer"></td>
                            </tr>
                            <tr>
                                <th>Source Account</th>
                                <td id="modalSrcAccount"></td>
                            </tr>
                            <tr>
                                <th>Amount</th>
                                <td id="modalAmount"></td>
                            </tr>
                            <tr>
                                <th>Create Time</th>
                                <td id="modalCreateTime"></td>
                            </tr>
                            <tr>
                                <th>Merchant ID</th>
                                <td id="modalMerchant"></td>
                            </tr>
                            <tr>
                                <th>Transaction Hash</th>
                                <td id="modalTrx"></td>
                            </tr>
                            <tr>
                                <th>Terminal Label</th>
                                <td id="modalTerminalLabel"></td>
                            </tr>
                            <tr>
                                <th>Currency</th>
                                <td id="modalCurrency"></td>
                            </tr>
                            <tr>
                                <th>Store Name</th>
                                <td id="modalStoreName"></td>
                            </tr>
                            <tr>
                                <th>Ext ID</th>
                                <td id="modalExtId"></td>
                            </tr>
                            <tr>
                                <th>Approval Code</th>
                                <td id="modalApprCode"></td>
                            </tr>
                            <tr>
                                <th>TRX Short Hash</th>
                                <td id="modalTrxShortHash"></td>
                            </tr>
                            <tr>
                                <th>TRN Type</th>
                                <td id="modalTrnType"></td>
                            </tr>
                            <tr>
                                <th>Bill Number</th>
                                <td id="modalBillNumber"></td>
                            </tr>
                            <tr>
                                <th>FCC Ref</th>
                                <td id="modalFccref"></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td id="modalStatus"></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Export buttons
        const handleExport = (url, type) => {
            Swal.fire({
                title: 'Exporting...',
                text: `Please wait while the ${type} file is being generated.`,
                didOpen: () => Swal.showLoading(),
                allowOutsideClick: false,
                allowEscapeKey: false,
            });
            window.location.href = url;
            setTimeout(() => Swal.close(), 2000);
        };
        document.getElementById('exportExcelBtn').addEventListener('click', () => handleExport("{{ route('incomming.export.excel') }}", 'Excel'));
        document.getElementById('exportPdfBtn').addEventListener('click', () => handleExport("{{ route('incomming.export.pdf') }}", 'PDF'));

        // Modal vie
        const viewModalEl = document.getElementById('viewModal');
        viewModalEl.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;

            // Populate modal fields
            document.getElementById('modalCustomer').textContent = button.dataset.customer_name;
            document.getElementById('modalSrcAccount').textContent = button.dataset.src_account_id;
            document.getElementById('modalAmount').textContent = button.dataset.amount;
            document.getElementById('modalCreateTime').textContent = button.dataset.create_time;
            document.getElementById('modalMerchant').textContent = button.dataset.merchant_id;
            document.getElementById('modalTrx').textContent = button.dataset.trx_hash;
            document.getElementById('modalTerminalLabel').textContent = button.dataset.terminallabel;
            document.getElementById('modalCurrency').textContent = button.dataset.currency;
            document.getElementById('modalStoreName').textContent = button.dataset.storename;
            document.getElementById('modalExtId').textContent = button.dataset.ext_id;
            document.getElementById('modalApprCode').textContent = button.dataset.appr_code;
            document.getElementById('modalTrxShortHash').textContent = button.dataset.trx_short_hash;
            document.getElementById('modalTrnType').textContent = button.dataset.trn_type;
            document.getElementById('modalBillNumber').textContent = button.dataset.billnumber;
            document.getElementById('modalFccref').textContent = button.dataset.fccref;

            // Handle Status with Badge
            const statusText = button.dataset.status;
            let statusClass = 'bg-secondary';
            switch (statusText.toLowerCase()) {
                case 'completed':
                    statusClass = 'bg-success';
                    break;
                case 'pending':
                    statusClass = 'bg-warning text-dark';
                    break;
                case 'failed':
                    statusClass = 'bg-danger';
                    break;
            }
            document.getElementById('modalStatus').innerHTML = `<span class="badge rounded-pill ${statusClass} px-2 py-1">${statusText}</span>`;

            // Handle Body content
            document.getElementById('modalBody').textContent = button.dataset.body;
        });
    });
</script>

@endsection
