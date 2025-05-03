@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Admin Dashboard</h4>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Total Users</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalCustomers }}</h5>
                    <p class="card-text">Total number of registered users.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Total Orders</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalOrders }}</h5>
                    <p class="card-text">Total number of orders placed.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Daily Income</div>
                <div class="card-body">
                    <h5 class="card-title">${{ number_format($dailyIncome, 2) }}</h5>
                    <p class="card-text">Total income generated today.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6">
            <h5 class="mb-3 font-weight-bold">Monthly Income (Last 6 Months)</h5>
            <div style="position: relative; height: 300px;">
                <canvas id="monthlyIncomeChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <h5 class="mb-3 font-weight-bold">Order Status Distribution</h5>
            <div style="position: relative; height: 300px;">
                <canvas id="statusPieChart"></canvas>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h5 class="mb-3 font-weight-bold">Orders Per Item</h5>

        @if(count($ordersPerItem) > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product Name</th>
                            <th>Number of Orders</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ordersPerItem as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->orders_count }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info" role="alert">
                No orders data available.
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxMonthly = document.getElementById('monthlyIncomeChart').getContext('2d');
    new Chart(ctxMonthly, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyIncome->keys()) !!},
            datasets: [{
                label: 'Income ($)',
                data: {!! json_encode($monthlyIncome->values()) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    const ctxStatus = document.getElementById('statusPieChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'pie',
        data: {
            labels: {!! json_encode(array_keys($orderStatusCounts->toArray())) !!},
            datasets: [{
                label: 'Orders',
                data: {!! json_encode(array_values($orderStatusCounts->toArray())) !!},
                backgroundColor: [
                    '#f39c12',
                    '#00a65a',
                    '#dd4b39'
                ],
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
@endsection
