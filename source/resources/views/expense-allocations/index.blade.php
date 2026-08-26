@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">Expense Allocations</h2>

            <p class="text-muted mb-0">
                Allocate period production expenses across actual production days.
            </p>
        </div>

        <a href="{{ route('expense-allocations.create') }}"
           class="btn btn-primary">

            + New Allocation

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    <div class="card">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Category</th>

                            <th>Product</th>

                            <th>Amount</th>

                            <th>Period</th>

                            <th>Status</th>

                            <th>Created</th>

                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($allocations as $allocation)

                            <tr>

                                <td>

                                    {{ $allocation->category->name ?? '—' }}

                                </td>

                                <td>

                                    {{ $allocation->product->name ?? '—' }}

                                </td>

                                <td>

                                    ₦{{ number_format($allocation->amount, 2) }}

                                </td>

                                <td>

                                    {{ $allocation->start_date->format('d M Y') }}

                                    –

                                    {{ $allocation->end_date->format('d M Y') }}

                                </td>

                                <td>

                                    @if($allocation->status === 'allocated')

                                        <span class="badge bg-success">

                                            Allocated

                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">

                                            Pending

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{ $allocation->created_at->format('d M Y') }}

                                </td>

                                <td>

                                    <div class="d-flex gap-2">

                                        <a href="{{ route('expense-allocations.show', $allocation) }}"
                                           class="btn btn-sm btn-outline-primary">

                                            View

                                        </a>

                                        <form method="POST"
                                              action="{{ route('expense-allocations.destroy', $allocation) }}"
                                              onsubmit="return confirm('Delete this allocation and all daily expenses generated from it? This action cannot be undone.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>
                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-muted py-5">

                                    No expense allocations yet.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $allocations->links() }}

            </div>

        </div>

    </div>

</div>

@endsection
