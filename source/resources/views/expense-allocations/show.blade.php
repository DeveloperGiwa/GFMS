@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">
                Expense Allocation Details
            </h2>

            <p class="text-muted mb-0">
                Review how this period expense was distributed across production days.
            </p>

        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('expense-allocations.index') }}"
               class="btn btn-secondary">

                ← Back to Allocations

            </a>

            <form method="POST"
                  action="{{ route('expense-allocations.destroy', $expenseAllocation) }}"
                  onsubmit="return confirm('Delete this allocation and all generated daily expenses? This action cannot be undone.');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-danger">

                    Delete Allocation

                </button>

            </form>

        </div>

    </div>


    {{-- SUMMARY --}}

    <div class="card mb-4">

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-3">

                    <div class="text-muted small">
                        Expense Category
                    </div>

                    <div class="fw-bold">
                        {{ $expenseAllocation->category->name ?? '—' }}
                    </div>

                </div>


                <div class="col-md-3">

                    <div class="text-muted small">
                        Product
                    </div>

                    <div class="fw-bold">
                        {{ $expenseAllocation->product->name ?? '—' }}
                    </div>

                </div>


                <div class="col-md-2">

                    <div class="text-muted small">
                        Original Amount
                    </div>

                    <div class="fw-bold">
                        ₦{{ number_format($expenseAllocation->amount, 2) }}
                    </div>

                </div>


                <div class="col-md-2">

                    <div class="text-muted small">
                        Period
                    </div>

                    <div class="fw-bold">

                        {{ $expenseAllocation->start_date->format('d M Y') }}

                        –

                        {{ $expenseAllocation->end_date->format('d M Y') }}

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="text-muted small">
                        Status
                    </div>

                    @if($expenseAllocation->status === 'allocated')

                        <span class="badge bg-success">
                            Allocated
                        </span>

                    @else

                        <span class="badge bg-warning text-dark">
                            {{ ucfirst($expenseAllocation->status) }}
                        </span>

                    @endif

                </div>

            </div>


            @if($expenseAllocation->description)

                <hr>

                <div>

                    <div class="text-muted small">
                        Description
                    </div>

                    <div>
                        {{ $expenseAllocation->description }}
                    </div>

                </div>

            @endif

        </div>

    </div>


    {{-- DAILY DISTRIBUTION --}}

    <div class="card mb-4">

        <div class="card-body">

            <h5 class="mb-4">
                Daily Expense Distribution
            </h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Date</th>

                            <th>Production</th>

                            <th>Allocated Expense</th>

                            <th>Payment Method</th>

                            <th>Expense ID</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($expenseAllocation->expenses as $expense)

                            <tr>

                                <td>
                                    {{ $expense->expense_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ number_format($expense->production_equivalent) }}
                                    bags
                                </td>

                                <td>
                                    ₦{{ number_format($expense->amount, 2) }}
                                </td>

                                <td>

                                    <span class="badge bg-secondary">

                                        {{ $expense->payment_method }}

                                    </span>

                                </td>

                                <td>
                                    #{{ $expense->id }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center text-muted py-4">

                                    No generated expenses found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>


                    @if($expenseAllocation->expenses->count())

                        <tfoot>

                            <tr class="fw-bold">

                                <td>
                                    TOTAL
                                </td>

                                <td>
                                    {{ number_format($totalProduction) }}
                                    bags
                                </td>

                                <td>
                                    ₦{{ number_format($totalAllocated, 2) }}
                                </td>

                                <td colspan="2"></td>

                            </tr>

                        </tfoot>

                    @endif

                </table>

            </div>

        </div>

    </div>


    {{-- ACCOUNTING CHECK --}}

    <div class="card">

        <div class="card-body">

            <h5 class="mb-3">
                Allocation Verification
            </h5>

            @if(abs((float)$expenseAllocation->amount - (float)$totalAllocated) < 0.01)

                <div class="alert alert-success mb-0">

                    <strong>✓ Allocation is balanced.</strong>

                    The generated daily expenses total

                    <strong>
                        ₦{{ number_format($totalAllocated, 2) }}
                    </strong>

                    which matches the original allocation amount.

                </div>

            @else

                <div class="alert alert-danger mb-0">

                    <strong>⚠ Allocation mismatch.</strong>

                    Original allocation:

                    <strong>
                        ₦{{ number_format($expenseAllocation->amount, 2) }}
                    </strong>

                    <br>

                    Generated expenses:

                    <strong>
                        ₦{{ number_format($totalAllocated, 2) }}
                    </strong>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
