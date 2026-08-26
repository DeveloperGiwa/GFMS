@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h2 class="mb-1">
            Review Expense Allocation
        </h2>

        <p class="text-muted mb-0">
            Review the calculation carefully before creating the daily expenses.
        </p>

    </div>

    <div class="card mb-4">

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="text-muted small">
                        Expense Category
                    </div>

                    <div class="fw-bold fs-5">
                        {{ $category->name }}
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="text-muted small">
                        Product
                    </div>

                    <div class="fw-bold fs-5">
                        {{ $product->name }}
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="text-muted small">
                        Total Expense
                    </div>

                    <div class="fw-bold fs-5">
                        ₦{{ number_format($totalAmount, 2) }}
                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="card">

        <div class="card-body">

            <h5 class="mb-4">
                Daily Allocation Preview
            </h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Date</th>

                            <th>Production</th>

                            <th>Allocated Expense</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($dailyAllocations as $row)

                            <tr>

                                <td>
                                    {{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}
                                </td>

                                <td>
                                    {{ number_format($row['production']) }}
                                    bags
                                </td>

                                <td>
                                    ₦{{ number_format($row['amount'], 2) }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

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
                                ₦{{ number_format($totalAmount, 2) }}
                            </td>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>


    <div class="d-flex justify-content-between mt-4">

        <a href="{{ route('expense-allocations.create') }}"
           class="btn btn-secondary">

            ← Back

        </a>


        <form method="POST"
              action="{{ route('expense-allocations.store') }}">

            @csrf

            <input type="hidden"
                   name="expense_category_id"
                   value="{{ $category->id }}">

            <input type="hidden"
                   name="product_id"
                   value="{{ $product->id }}">

            <input type="hidden"
                   name="amount"
                   value="{{ $totalAmount }}">

            <input type="hidden"
                   name="start_date"
                   value="{{ $dailyAllocations[0]['date'] }}">

            <input type="hidden"
                   name="end_date"
                   value="{{ $dailyAllocations[count($dailyAllocations) - 1]['date'] }}">

            <input type="hidden"
                   name="description"
                   value="Period expense allocation">

            <button type="submit"
                    class="btn btn-primary">

                Confirm & Allocate

            </button>

        </form>

    </div>

</div>

@endsection
