<div class="card">
    <div class="card-header">
        <h3>🗓 {{ $title ?? 'Filter' }}</h3>
    </div>

    <form method="GET" action="{{ $action ?? url()->current() }}">

        <div class="filter-grid">

            <div>
                <label>Period</label>

                <select name="filter" class="form-control" id="periodFilter">

                    <option value="today"
                    {{ request('filter')=='today' ? 'selected' : '' }}>
                    Today
                    </option>

                    <option value="this_week"
                    {{ request('filter')=='this_week' ? 'selected' : '' }}>
                    This Week
                    </option>

                    <option value="this_month"
                    {{ request('filter','this_month')=='this_month' ? 'selected' : '' }}>
                    This Month
                    </option>

                    <option value="this_year"
                    {{ request('filter')=='this_year' ? 'selected' : '' }}>
                    This Year
                    </option>

                    <option value="custom"
                    {{ request('filter')=='custom' ? 'selected' : '' }}>
                    Custom
                    </option>

                </select>
            </div>

            <div id="fromField">
                <label>From</label>

                <input
                    type="date"
                    name="from"
                    value="{{ request('from') }}"
                    class="form-control">
            </div>

            <div id="toField">
                <label>To</label>

                <input
                    type="date"
                    name="to"
                    value="{{ request('to') }}"
                    class="form-control">
            </div>

            <div class="filter-btn">
                <button class="btn-primary">
                    🔍 Apply Filter
                </button>
            </div>

        </div>

    </form>
</div>
<script>

document.addEventListener('DOMContentLoaded', function(){

    const period = document.getElementById('periodFilter');

    const from = document.getElementById('fromField');

    const to = document.getElementById('toField');

    function toggleFields(){

        if(period.value === 'custom'){

            from.style.display='block';

            to.style.display='block';

        }else{

            from.style.display='none';

            to.style.display='none';

        }

    }

    toggleFields();

    period.addEventListener('change',toggleFields);

});

</script>
