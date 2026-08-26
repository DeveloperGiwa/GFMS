@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h2 class="mb-1">
            New Expense Allocation
        </h2>

        <p class="text-muted mb-0">
            Distribute a production expense across actual production days.
        </p>

    </div>

    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="card">

        <div class="card-body">

            <form method="POST"
                  action="{{ route('expense-allocations.preview') }}">

                @csrf

                <div class="row g-3">

                    {{-- CATEGORY --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Expense Category
                        </label>

                        <select name="expense_category_id"
                                class="form-select"
                                required>

                            <option value="">
                                Select production expense
                            </option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ old('expense_category_id') == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- PRODUCT --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Product
                        </label>

                        <select name="product_id"
                                class="form-select"
                                required>

                            <option value="">
                                Select product
                            </option>

                            @foreach($products as $product)

                                <option value="{{ $product->id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>

                                    {{ $product->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- AMOUNT --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Total Expense Amount
                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               min="0.01"
                               step="0.01"
                               value="{{ old('amount') }}"
                               placeholder="e.g. 60000"
                               required>

                    </div>

                    {{-- START DATE --}}

                    <div class="col-md-3">

                        <label class="form-label">
                            Start Date
                        </label>

                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ old('start_date') }}"
                               required>

                    </div>

                    {{-- END DATE --}}

                    <div class="col-md-3">

                        <label class="form-label">
                            End Date
                        </label>

                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ old('end_date') }}"
                               required>

                    </div>

                    {{-- DESCRIPTION --}}

                    <div class="col-12">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="3"
                                  placeholder="e.g. Nylon consumed during 1–14 August production">{{ old('description') }}</textarea>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">

                    <a href="{{ route('expense-allocations.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                   <button type="submit"
                            class="btn btn-primary">

                        Preview Allocation

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
