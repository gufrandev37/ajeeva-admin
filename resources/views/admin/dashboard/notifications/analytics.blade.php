@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Notification Analytics</h2>
    </div>

    <!-- ===================== -->
    <!-- MODERN STAT CARDS -->
    <!-- ===================== -->
    <div class="row g-4 mb-4">

        <!-- TOTAL SENT -->
        <div class="col-md-3">
            <div class="analytics-card bg-blue">
                <div>
                    <h2>{{ number_format($totalSent) }}</h2>
                    <p>Total Sent</p>
                </div>
                <i class="bi bi-send"></i>
            </div>
        </div>

        <!-- DELIVERY RATE -->
        <div class="col-md-3">
            <div class="analytics-card bg-green">
                <div>
                    <h2>{{ round($deliveryRate,1) }}%</h2>
                    <p>Delivery Rate</p>
                    <small class="trend up">↑ 2.1%</small>
                </div>
            </div>
        </div>

        <!-- OPEN RATE -->
        <div class="col-md-3">
            <div class="analytics-card bg-yellow">
                <div>
                    <h2>{{ round($openRate,1) }}%</h2>
                    <p>Open Rate</p>
                    <small class="trend up">↑ 5.2%</small>
                </div>
            </div>
        </div>

        <!-- CLICK RATE -->
        <div class="col-md-3">
            <div class="analytics-card bg-purple">
                <div>
                    <h2>{{ round($clickRate,1) }}%</h2>
                    <p>Click Rate</p>
                    <small class="trend up">↑ 1.8%</small>
                </div>
            </div>
        </div>

    </div>

    <!-- ===================== -->
    <!-- PLATFORM PERFORMANCE -->
    <!-- ===================== -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white fw-bold">
            Platform Performance
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Platform</th>
                        <th>Total Sent</th>
                        <th>Delivered</th>
                        <th>Opened</th>
                        <th>Clicked</th>
                        <th>CTR</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($platformStats as $platform)

                    @php
                        $delivery = $platform->total ? ($platform->delivered / $platform->total) * 100 : 0;
                        $open = $platform->delivered ? ($platform->opened / $platform->delivered) * 100 : 0;
                        $click = $platform->opened ? ($platform->clicked / $platform->opened) * 100 : 0;
                    @endphp

                    <tr>
                        <td class="fw-semibold">
                            {{ $platform->platform == 'app' ? 'Mobile App' : ucfirst($platform->platform) }}
                        </td>

                        <td>{{ number_format($platform->total) }}</td>

                        <td class="text-success">
                            {{ number_format($platform->delivered) }}
                            <small>({{ round($delivery,1) }}%)</small>
                        </td>

                        <td class="text-primary">
                            {{ number_format($platform->opened) }}
                            <small>({{ round($open,1) }}%)</small>
                        </td>

                        <td class="text-purple">
                            {{ number_format($platform->clicked) }}
                            <small>({{ round($click,1) }}%)</small>
                        </td>

                        <!-- PROGRESS BAR -->
                        <td style="width:150px;">
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-purple"
                                     style="width: {{ round($click,1) }}%">
                                </div>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No data available
                        </td>
                    </tr>
                @endforelse

                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection


<!-- ===================== -->
<!-- STYLES -->
<!-- ===================== -->
<style>

.analytics-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.05);
    transition: 0.3s;
    height: 100%; /* ✅ FIX */
    min-height: 110px; /* ✅ FIX */
}

.analytics-card:hover {
    transform: translateY(-4px);
}

.analytics-card h2 {
    font-weight: 700;
    margin-bottom: 5px;
}

.analytics-card p {
    margin: 0;
    font-size: 14px;
    color: #666;
}

.analytics-card i {
    font-size: 28px;
    opacity: 0.6;
}

/* COLORS */
.bg-blue {
    background: #eef4ff;
    color: #2563eb;
}

.bg-green {
    background: #eafaf1;
    color: #16a34a;
}

.bg-yellow {
    background: #fff7ed;
    color: #d97706;
}

.bg-purple {
    background: #f3e8ff; /* light */
    color: #7c3aed;
}

.text-purple {
    color: #7c3aed;
}

.bg-purple {
    background: #cdc0e0;
}

/* TREND */
.trend {
    font-size: 12px;
    display: block;
    margin-top: 5px;
}

.trend.up {
    color: #16a34a;
}

</style>