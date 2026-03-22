@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#ff6b35,#e53e3e)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['total_orders']) }}</h3>
            <p>Total Orders</p>
            <span class="stat-change positive">↑ All time</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#f59e0b,#d97706)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['pending_orders']) }}</h3>
            <p>Pending Orders</p>
            <span class="stat-change {{ $stats['pending_orders'] > 0 ? 'warning' : 'positive' }}">
                {{ $stats['pending_orders'] > 0 ? 'Needs attention' : 'All clear!' }}
            </span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#10b981,#059669)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
        </div>
        <div class="stat-info">
            <h3>৳{{ number_format($stats['total_revenue']) }}</h3>
            <p>Total Revenue</p>
            <span class="stat-change positive">↑ All time</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#8b5cf6,#6d28d9)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['total_users']) }}</h3>
            <p>Registered Users</p>
            <span class="stat-change positive">↑ Growing</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#3b82f6,#1d4ed8)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['total_foods']) }}</h3>
            <p>Food Items</p>
            <span class="stat-change positive">In menu</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#06b6d4,#0891b2)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div class="stat-info">
            <h3>৳{{ number_format($stats['today_revenue']) }}</h3>
            <p>Today's Revenue</p>
            <span class="stat-change positive">{{ date('d M Y') }}</span>
        </div>
    </div>
</div>

{{-- Chart + Recent Orders --}}
<div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px; margin-top:28px;">

    {{-- Monthly Revenue Chart --}}
    <div class="admin-card">
        <div class="card-header">
            <h3 class="card-title">Monthly Revenue</h3>
            <span style="color:#64748b; font-size:13px;">Last 6 months</span>
        </div>
        <canvas id="revenueChart" height="200"></canvas>
    </div>

    {{-- Top Foods --}}
    <div class="admin-card">
        <div class="card-header">
            <h3 class="card-title">Top Selling Foods</h3>
        </div>
        @forelse($topFoods as $index => $food)
        <div style="display:flex; align-items:center; gap:14px; padding:12px 0; border-bottom:1px solid #f1f5f9;">
            <span style="width:28px;height:28px;background:linear-gradient(135deg,#ff6b35,#e53e3e);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;">{{ $index+1 }}</span>
            <div style="flex:1; min-width:0;">
                <div style="font-weight:600;color:#1e293b;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $food->name }}</div>
                <div style="font-size:12px;color:#94a3b8;">{{ $food->order_items_count }} orders</div>
            </div>
            <span style="font-weight:700;color:#ff6b35;">৳{{ number_format($food->price) }}</span>
        </div>
        @empty
        <p style="color:#94a3b8;text-align:center;padding:20px;">No data yet</p>
        @endforelse
    </div>
</div>

{{-- Recent Orders --}}
<div class="admin-card" style="margin-top:24px;">
    <div class="card-header">
        <h3 class="card-title">Recent Orders</h3>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline">View All</a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->order_items_count }} item(s)</td>
                    <td><strong>৳{{ number_format($order->total) }}</strong></td>
                    <td>
                        <span style="text-transform:capitalize;font-size:13px;">{{ $order->payment_method }}</span>
                    </td>
                    <td>{!! $order->statusBadge() !!}</td>
                    <td style="font-size:13px;color:#64748b;">{{ $order->created_at->format('d M, H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:32px;">No orders yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.month),
            datasets: [{
                label: 'Revenue (৳)',
                data: chartData.map(d => d.revenue),
                backgroundColor: 'rgba(255,107,53,0.15)',
                borderColor: '#ff6b35',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => '৳' + ctx.parsed.y.toLocaleString()
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: {
                        callback: val => '৳' + val.toLocaleString()
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
@endsection
