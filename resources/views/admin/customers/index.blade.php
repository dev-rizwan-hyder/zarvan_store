<x-admin title="Customers">
    <div class="admin-page-head">
        <div>
            <h1>Customers</h1>
            <p class="num">{{ number_format($customers->total()) }} registered</p>
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="filter-bar">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="search" name="search" class="form-control form-control-sm" placeholder="Search name, email or phone" value="{{ request('search') }}">
            </div>
            <button class="btn btn-outline-secondary btn-sm" type="submit">Filter</button>
            @if(request('search'))
                <a href="{{ route('admin.customers.index') }}" class="btn-text ms-1">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-admin table-hover align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Joined</th>
                        <th class="num">Orders</th>
                        <th class="num">Total Spent</th>
                        <th class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer) }}" class="primary">{{ $customer->name }}</a>
                                <div class="sub">{{ $customer->email }}</div>
                            </td>
                            <td>{{ $customer->phone ?: '—' }}</td>
                            <td class="text-nowrap">{{ $customer->created_at->format('M d, Y') }}</td>
                            <td class="num">{{ number_format($customer->orders_count) }}</td>
                            <td class="num fw-medium">Rs. {{ number_format((float) ($customer->orders_sum_total ?? 0), 0) }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline-secondary btn-sm">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="table-empty">No customers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="panel-foot">{{ $customers->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-admin>
