@extends('layouts.dashboard')
@section('title', 'Outgoing Data')
@section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h2 class="mb-0 fs-5"><i class="fas fa-paper-plane me-2"></i> Outgoing Transactions</h2>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="outgoing-table">
                    <thead class="">
                        <tr>

                            <th scope="col" style="width: 500px;">Incoming Body</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($incomingData as $item)
                        <tr id="row-{{ $item->id }}">
                            <!-- <td class="fw-bold">{{ $item->id }}</td> -->
                            <td>
                                <div class="p-2 bg-light border rounded" style="max-width:500px; overflow-x:auto; white-space:nowrap;">
                                    <pre class="mb-0 text-muted small">{{ $item->body }}</pre>
                                </div>
                            </td>
                            <td class="status">
                                @if($item->status == 'success')
                                <span class="badge bg-success px-3 py-2">Success</span>
                                @elseif($item->status == 'failed')
                                <span class="badge bg-danger px-3 py-2">Failed</span>
                                @elseif($item->status == 'received')
                                <span class="badge bg-warning text-dark px-3 py-2">Received</span>
                                @else
                                <span class="badge bg-secondary px-3 py-2">{{ ucfirst($item->status) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->status == 'received')
                                <button class="btn btn-sm btn-primary send-btn shadow-sm"
                                    data-payload="{{ htmlspecialchars(json_encode([
                                            'incoming_id' => $item->id,
                                            'src_account_id' => $item->src_account_id,
                                            'amount' => $item->amount,
                                            'merchant_id' => $item->merchant_id,
                                            'trx_hash' => $item->trx_hash,
                                            'terminalLabel' => $item->terminalLabel,
                                            'currency' => $item->currency,
                                            'storeName' => $item->storeName,
                                            'ext_id' => $item->ext_id,
                                            'appr_code' => $item->appr_code,
                                            'customer_name' => $item->customer_name,
                                            'trx_short_hash' => $item->trx_short_hash,
                                            'trn_type' => $item->trn_type,
                                            'billNumber' => $item->billNumber,
                                            'fccref' => $item->fccref,
                                            'status' => $item->status
                                        ]), ENT_QUOTES, 'UTF-8') }}">
                                    <i class="fas fa-paper-plane me-1"></i> Send Outgoing
                                </button>
                                @else
                                <span class="text-success fw-bold">✔ Sent</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $incomingData->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Extra styling --}}
<style>
    .card {
        border-radius: 1rem;
    }

    .table thead th {
        text-transform: uppercase;
        letter-spacing: .05em;
        font-size: 0.9rem;
    }

    .send-btn {
        transition: all 0.2s ease;
    }

    .send-btn:hover {
        transform: translateY(-2px);
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const table = document.getElementById('outgoing-table');

        table.addEventListener('click', function(e) {
            if (e.target.closest('.send-btn')) {
                const button = e.target.closest('.send-btn');
                const row = button.closest('tr');
                const statusCell = row.querySelector('.status');
                const payload = JSON.parse(button.getAttribute('data-payload'));

                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

                fetch("{{ route('outgoing.send') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            statusCell.innerHTML = '<span class="badge bg-success px-3 py-2">Sent</span>';
                            button.outerHTML = '<span class="text-success fw-bold">✔ Sent</span>';
                        } else {
                            statusCell.innerHTML = '<span class="badge bg-danger px-3 py-2">Failed</span>';
                            alert(data.responseMessage || 'Outgoing failed.');
                            button.disabled = false;
                            button.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Send Outgoing';
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        statusCell.innerHTML = '<span class="badge bg-danger px-3 py-2">Failed</span>';
                        alert('Request failed. Check console.');
                        button.disabled = false;
                        button.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Send Outgoing';
                    });
            }
        });
    });
</script>
@endsection