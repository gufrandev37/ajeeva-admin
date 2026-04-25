@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid py-4">

    {{-- ================= STATS ================= --}}
    <div class="row g-3 g-md-4 mb-4">

        @foreach ($stats as $stat)
            <div class="col-6 col-md-6 col-lg-3">

                <div class="card shadow-sm border-0 stat-card">

                    <div class="card-body d-flex align-items-center justify-content-between">

                        <div>
                            <div class="stat-title">{{ $stat['title'] }}</div>
                            <div class="stat-value">{{ $stat['value'] }}</div>
                        </div>

                        <div class="icon-box icon-{{ $stat['color'] }}">
                            @if ($stat['icon'] == 'rupee')
                                <i class="bi bi-currency-rupee"></i>
                            @elseif($stat['icon'] == 'cart')
                                <i class="bi bi-cart"></i>
                            @elseif($stat['icon'] == 'users')
                                <i class="bi bi-people"></i>
                            @else
                                <i class="bi bi-graph-up"></i>
                            @endif
                        </div>

                    </div>

                </div>

            </div>
        @endforeach

    </div>


    {{-- ================= ORDERS TABLE ================= --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">
                {{ $showAll ? 'All Orders' : 'Recent Orders' }}
            </h5>

            @if(!$showAll)
                <a href="{{ route('admin.dashboard', ['all_orders' => 1]) }}"
                   class="text-danger fw-semibold text-decoration-none">
                    View All
                </a>
            @endif
        </div>

        <div class="table-responsive">

            <table class="table orders-table mb-0 align-middle">

                <thead class="table-light">
                    <tr>
                        <th>ORDER ID</th>
                        <th>CUSTOMER</th>
                        <th>DATE</th>
                        <th>AMOUNT</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                @php
                    $orders = $showAll ? $allOrders : $recentOrders;
                @endphp

                @if(count($orders) === 0)
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            No orders found
                        </td>
                    </tr>
                @else

                    @foreach ($orders as $order)
                        <tr>

                            <!-- ORDER ID -->
                            <td class="fw-semibold text-primary">
                                #{{ $order->order_number }}
                            </td>

                            <!-- CUSTOMER -->
                            <td>
                                {{ $order->customer->name ?? 'N/A' }}
                            </td>

                            <!-- DATE -->
                            <td>
                                {{ optional($order->created_at)->format('d M Y') ?? '-' }}
                            </td>

                            <!-- AMOUNT -->
                            <td class="fw-semibold">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>

                            <!-- STATUS -->
                            <td>
                                <span class="badge rounded-pill px-3 py-2 {{ $order->order_status_badge }}">
                                    {{ strtoupper($order->order_status) }}
                                </span>
                            </td>

                        </tr>
                    @endforeach

                @endif

                </tbody>

            </table>

        </div>

        {{-- PAGINATION (ONLY WHEN VIEW ALL) --}}
        @if($showAll && method_exists($allOrders, 'links'))
            <div class="card-footer bg-white">
                {{ $allOrders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection