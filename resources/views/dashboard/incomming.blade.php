@extends('layouts.dashboard')
@section('title', 'Incoming Transaction API')
@section('favicon')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/home.png') }}">
@endsection
@section('content')

<style>
    /* 🌤 Modern Minimal Light Theme */
    :root {
        --bg-light: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #212529;
        --text-secondary: #6c757d;

        --primary: #007bff;
        --primary-dark: #0056b3;
        --secondary: #6c757d;
        /* Define a subtle button color for utility actions */
        --utility-btn: #e9ecef;
        --utility-btn-hover: #ced4da;

        --radius: 10px;
        --shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        --shadow-hover: 0 6px 16px rgba(0, 0, 0, 0.12);
        --transition: all 0.25s ease;
    }

    body {
        background: linear-gradient(145deg, #edf2fb, #ffffff);
        color: var(--text-dark);
        font-family: 'Inter', sans-serif;
    }

    .container {
        padding: 2rem 0;
    }

    /* --- Card --- */
    .card {
        background: var(--card-bg);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 2rem;
        border: none;
        transition: var(--transition);
    }

    .card:hover {
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }

    .card-header {
        border-bottom: none;
        text-align: center;
        margin-bottom: 1rem;
    }

    .card-header h3 {
        font-size: 1.4rem;
        font-weight: 700;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.6rem;
        color: var(--text-dark);
    }

    .card-header h3 i {
        color: var(--primary);
        font-size: 1.5rem;
    }

    /* --- Labels & Inputs --- */
    label {
        color: var(--text-secondary);
        font-weight: 600;
        margin-bottom: 0.4rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.95rem;
    }

    .form-control {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: var(--radius);
        padding: 0.9rem;
        font-family: 'Fira Code', monospace;
        font-size: 0.9rem;
        resize: vertical;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.15);
    }

    /* --- Buttons --- */
    .btn {
        border-radius: var(--radius);
        font-weight: 600;
        padding: 0.6rem 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border: none;
        transition: var(--transition);
    }

    .btn i {
        font-size: 1rem;
    }

    /* Small Utility Buttons - New Style */
    .btn-utility {
        background-color: var(--utility-btn);
        color: var(--text-secondary);
        border-radius: calc(var(--radius) / 2);
        /* Smaller radius for small buttons */
        padding: 0.3rem 0.6rem;
        /* Smaller padding */
        font-size: 0.8rem;
        /* Smaller font size */
        font-weight: 500;
        box-shadow: none;
    }

    .btn-utility:hover {
        background-color: var(--utility-btn-hover);
        color: var(--text-dark);
        transform: none;
        /* No vertical transform for small buttons */
    }

    .btn-utility i {
        font-size: 0.8rem;
    }

    /* End Small Utility Buttons */

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #fff;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
    }

    .btn-secondary {
        background: linear-gradient(135deg, var(--secondary), #545b62);
        color: #fff;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(108, 117, 125, 0.3);
    }

    /* --- SweetAlert2 --- */
    .swal2-popup {
        border-radius: var(--radius) !important;
        box-shadow: var(--shadow-hover) !important;
    }
</style>


<div class="container-fluid">
    <div class="card mx-auto">
        <div class="card-header">
            <h3> <i class="fas fa-arrow-circle-down"></i></i> Incoming Transaction</h3>
        </div>
        <form id="apiForm">
            @csrf
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for=""></label>
                    <div class="btn-group gap-2">
                        {{-- Small "Clear" Button --}}
                        <button type="button" id="clearBtn" class="btn btn-utility">
                            <i class="fa-solid fa-trash"></i> Clear
                        </button>
                        {{-- Small "Format" Button --}}
                        <button type="button" id="formatBtn" class="btn btn-utility">
                            <i class="fa-solid fa-file-signature"></i> Format
                        </button>
                    </div>
                </div>

                <textarea id="jsonData" class="form-control" rows="12"
                    placeholder="Input Json Data Here"></textarea>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Submit Transaction
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const form = document.getElementById('apiForm');
    const jsonField = document.getElementById('jsonData');
    const clearBtn = document.getElementById('clearBtn'); // Use new ID

    // --- API Submission Logic ---
    form.addEventListener('submit', async e => {
        e.preventDefault();
        const jsonData = jsonField.value.trim();

        if (!jsonData) return Swal.fire('Warning', 'Please paste the JSON content.', 'warning');

        try {
            JSON.parse(jsonData);

            const res = await fetch("{{ route('incomming') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: jsonData
            });

            const data = await res.json().catch(() => ({}));

            Swal.fire({
                icon: res.ok ? 'success' : 'error',
                title: res.ok ? 'Success!' : 'Failed!',
                text: data.responseMessage || data.message || 'Request completed.'
            });

        } catch (err) {
            Swal.fire('Error', 'Invalid JSON format: ' + err.message, 'error');
        }
    });

    clearBtn.addEventListener('click', () => {
        jsonField.value = '';
        Swal.fire({
            icon: 'info',
            title: 'Cleared',
            text: 'Input area has been cleared.',
            showConfirmButton: false,
            timer: 1500
        });
    });

    // Format Button
    document.getElementById('formatBtn').addEventListener('click', () => {
        const jsonData = jsonField.value.trim();
        if (!jsonData) return Swal.fire('Info', 'Nothing to format.', 'info');
        try {
            // Parses the JSON and converts it back to a string with 4-space indentation
            const formatted = JSON.stringify(JSON.parse(jsonData), null, 4);
            jsonField.value = formatted;
            Swal.fire({
                icon: 'success',
                title: 'Formatted!',
                text: 'JSON has been prettified.',
                showConfirmButton: false,
                timer: 1500
            });
        } catch {
            Swal.fire('Error', 'Invalid JSON. Cannot format.', 'error');
        }
    });
</script>
@endsection
