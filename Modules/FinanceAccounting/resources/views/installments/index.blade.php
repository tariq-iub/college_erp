@extends('layouts.app')

@section('title', 'Configure Fee Installments')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Configure Student Installments</h4>
                <small class="text-muted">
                    Student: <strong>{{ $package->enrollment?->student?->name }}</strong> ({{ $package->enrollment?->roll_no }}) |
                    Net Payable: <strong>{{ number_format($package->net_amount, 2) }}</strong>
                </small>
            </div>
            <a href="{{ route('enrollments.show', $package->program_enrollment_id) }}" class="btn btn-outline-secondary">Back to Ledger</a>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Quick Auto-Split Calculator</div>
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small">Number of Installments</label>
                        <input type="number" id="splitCount" min="1" max="12" value="{{ max(1, $package->installments->count() ?: 2) }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">First Due Date</label>
                        <input type="date" id="firstDueDate" value="{{ now()->addDays(10)->format('Y-m-d') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Interval (Months)</label>
                        <input type="number" id="intervalMonths" min="1" max="12" value="2" class="form-control form-control-sm">
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="generateInstallmentRows()">Generate Rows</button>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('installments.store', $package) }}" method="POST">
            @csrf
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Installment Rows</span>
                    <span class="small">Target Total: <strong>{{ number_format($package->net_amount, 2) }}</strong> | Current Sum: <strong id="currentSumLabel">0.00</strong></span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Installment Title</th>
                            <th style="width: 200px;">Due Date</th>
                            <th style="width: 200px;">Amount</th>
                        </tr>
                        </thead>
                        <tbody id="installmentsTbody">
                        @forelse ($package->installments as $idx => $inst)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><input type="text" name="installments[{{ $idx }}][title]" value="{{ $inst->title }}" class="form-control form-control-sm" required></td>
                                <td><input type="date" name="installments[{{ $idx }}][due_date]" value="{{ $inst->due_date->format('Y-m-d') }}" class="form-control form-control-sm" required></td>
                                <td><input type="number" step="0.01" name="installments[{{ $idx }}][amount]" value="{{ $inst->amount }}" class="form-control form-control-sm inst-amount" oninput="updateInstallmentSum()" required></td>
                            </tr>
                        @empty
                            <tr>
                                <td>1</td>
                                <td><input type="text" name="installments[0][title]" value="1st Installment" class="form-control form-control-sm" required></td>
                                <td><input type="date" name="installments[0][due_date]" value="{{ now()->addDays(10)->format('Y-m-d') }}" class="form-control form-control-sm" required></td>
                                <td><input type="number" step="0.01" name="installments[0][amount]" value="{{ $package->net_amount }}" class="form-control form-control-sm inst-amount" oninput="updateInstallmentSum()" required></td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save Installment Plan</button>
                    <a href="{{ route('enrollments.show', $package->program_enrollment_id) }}" class="btn btn-light">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    <script>
        const packageNetAmount = {{ (float) $package->net_amount }};

        function generateInstallmentRows() {
            const count = Math.max(1, parseInt(document.getElementById('splitCount').value) || 1);
            const startDate = new Date(document.getElementById('firstDueDate').value || new Date());
            const interval = Math.max(1, parseInt(document.getElementById('intervalMonths').value) || 1);
            const baseAmount = Math.floor((packageNetAmount / count) * 100) / 100;
            const remainder = +(packageNetAmount - (baseAmount * count)).toFixed(2);

            const tbody = document.getElementById('installmentsTbody');
            tbody.innerHTML = '';

            for (let i = 0; i < count; i++) {
                const due = new Date(startDate);
                due.setMonth(due.getMonth() + (i * interval));
                const isoDate = due.toISOString().split('T')[0];
                const amt = (i === count - 1) ? (baseAmount + remainder).toFixed(2) : baseAmount.toFixed(2);

                tbody.insertAdjacentHTML('beforeend', `
            <tr>
                <td>${i + 1}</td>
                <td><input type="text" name="installments[${i}][title]" value="Installment #${i + 1}" class="form-control form-control-sm" required></td>
                <td><input type="date" name="installments[${i}][due_date]" value="${isoDate}" class="form-control form-control-sm" required></td>
                <td><input type="number" step="0.01" name="installments[${i}][amount]" value="${amt}" class="form-control form-control-sm inst-amount" oninput="updateInstallmentSum()" required></td>
            </tr>
        `);
            }
            updateInstallmentSum();
        }

        function updateInstallmentSum() {
            let sum = 0;
            document.querySelectorAll('.inst-amount').forEach(el => sum += parseFloat(el.value) || 0);
            document.getElementById('currentSumLabel').textContent = sum.toFixed(2);
        }

        document.addEventListener('DOMContentLoaded', updateInstallmentSum);
    </script>
@endsection