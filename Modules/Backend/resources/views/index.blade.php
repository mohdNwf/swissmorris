@extends('backend::layouts.admin')

@push('title', 'Dashboard')

@push('css')
    @vite('Modules/Backend/resources/assets/sass/dashboard.scss')
@endpush

@section('content')
@php
    $canEnquiries = auth()->user()->can('view_contacts');
    $canProducts = auth()->user()->can('view_products');
@endphp
<div class="modern-dashboard">
    {{-- ================= Header ================= --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1 dashboard-title">Dashboard</h4>
            <p class="text-muted mb-0 fs-14px">Welcome back, {{ auth()->user()->name }}. Here is how the store is doing today, {{ now()->format('l, d M Y') }}.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('frontend.home') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i> View site
            </a>
            @can('create_products')
                <a href="{{ route('admin.product.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Add watch
                </a>
            @endcan
        </div>
    </div>

    {{-- ================= Metrics ================= --}}
    <div class="row g-4 mb-4">
        @if ($canEnquiries)
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.contacts') }}" class="card metric-card metric-card--link h-100 p-4">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="metric-icon-wrap metric-icon-wrap--amber"><i class="bi bi-envelope-paper-fill"></i></div>
                        @if ($metrics['enquiries_unread'])
                            <span class="metric-pill metric-pill--alert">{{ $metrics['enquiries_unread'] }} new</span>
                        @endif
                    </div>
                    <div class="metric-value">{{ number_format($metrics['enquiries_month']) }}</div>
                    <div class="metric-label">Enquiries this month</div>
                    <div class="metric-sub">
                        @if ($metrics['enquiries_change'] !== null)
                            <span class="{{ $metrics['enquiries_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="bi bi-arrow-{{ $metrics['enquiries_change'] >= 0 ? 'up' : 'down' }}-right"></i>{{ abs($metrics['enquiries_change']) }}%
                            </span> vs last month
                        @else
                            {{ number_format($metrics['enquiries_total']) }} in total
                        @endif
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.contacts') }}" class="card metric-card metric-card--link h-100 p-4">
                    <div class="metric-icon-wrap metric-icon-wrap--rose"><i class="bi bi-reply-all-fill"></i></div>
                    <div class="metric-value">{{ number_format($metrics['enquiries_awaiting']) }}</div>
                    <div class="metric-label">Awaiting reply</div>
                    <div class="metric-sub">of {{ number_format($metrics['enquiries_total']) }} enquiries received</div>
                </a>
            </div>
        @endif
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ $canProducts ? route('admin.product.index') : '#' }}" class="card metric-card metric-card--link h-100 p-4">
                <div class="metric-icon-wrap"><i class="bi bi-watch"></i></div>
                <div class="metric-value">{{ number_format($metrics['watches_active']) }}</div>
                <div class="metric-label">Watches live</div>
                <div class="metric-sub">
                    {{ $metrics['featured'] }} featured · {{ $metrics['on_offer'] }} on offer ·
                    <span class="{{ $metrics['out_of_stock'] ? 'text-danger' : '' }}">{{ $metrics['out_of_stock'] }} sold out</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card metric-card h-100 p-4">
                <div class="metric-icon-wrap metric-icon-wrap--violet"><i class="bi bi-gem"></i></div>
                <div class="metric-value">{{ number_format($metrics['brands']) }}</div>
                <div class="metric-label">Brands</div>
                <div class="metric-sub">{{ $metrics['blogs'] }} articles · {{ $metrics['testimonials'] }} testimonials</div>
            </div>
        </div>
    </div>

    @if ($canEnquiries)
        {{-- ================= Enquiry charts ================= --}}
        <div class="row g-4 mb-4">
            <div class="col-12 col-xl-8">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-title">
                        Enquiries, last 30 days
                        <span class="badge bg-light text-dark">{{ number_format($trend->sum('total')) }} total</span>
                    </div>
                    <div id="enquiryTrendChart" style="min-height: 280px;"></div>
                </div>
            </div>
            <div class="col-12 col-xl-4">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-title">Enquiries by topic</div>
                    @if ($byTopic->isNotEmpty())
                        <div id="enquiryTopicChart" style="min-height: 280px;"></div>
                    @else
                        <p class="text-muted mb-0">No enquiries yet.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ================= Latest enquiries + most enquired ================= --}}
        <div class="row g-4 mb-4">
            <div class="col-12 col-xl-8">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-title">
                        Latest enquiries
                        <a href="{{ route('admin.contacts') }}" class="dashboard-link">View all <i class="bi bi-arrow-right"></i></a>
                    </div>
                    @if ($latestEnquiries->isEmpty())
                        <p class="text-muted mb-0">No enquiries yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Topic / Watch</th>
                                        <th>Received</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($latestEnquiries as $enquiry)
                                        <tr class="{{ $enquiry->has_read ? '' : 'is-unread' }}">
                                            <td>
                                                <div class="fw-semibold text-dark">{{ $enquiry->name }}</div>
                                                <div class="text-muted fs-12px">{{ $enquiry->email }}</div>
                                            </td>
                                            <td>
                                                <div>{{ $enquiry->topic ?: 'General' }}</div>
                                                @if ($enquiry->product)
                                                    <div class="text-muted fs-12px">{{ trim(($enquiry->product->brand->title ?? '') . ' ' . $enquiry->product->name) }}</div>
                                                @endif
                                            </td>
                                            <td class="text-nowrap" title="{{ $enquiry->created_at->format('d M Y, h:i A') }}">{{ $enquiry->created_at->diffForHumans() }}</td>
                                            <td>
                                                @if ($enquiry->replied)
                                                    <span class="status-pill status-pill--done">Replied</span>
                                                @elseif ($enquiry->has_read)
                                                    <span class="status-pill status-pill--read">Read</span>
                                                @else
                                                    <span class="status-pill status-pill--new">New</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <a href="javascript:void(0);" onclick="ajaxModal('{{ route('admin.contact.view', $enquiry->id) }}', 'View Enquiry')"
                                                    class="btn btn-sm btn-outline-info" title="View" aria-label="View enquiry from {{ $enquiry->name }}">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-12 col-xl-4">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-title">Most enquired watches</div>
                    @forelse ($mostEnquired as $i => $watch)
                        <div class="rank-row">
                            <span class="rank-row__num">{{ $i + 1 }}</span>
                            <img src="{{ $watch->thumbnail_image ? getImage($watch->thumbnail_image) : asset('assets/images/default/no-image.png') }}" alt="" class="rank-row__img">
                            <div class="rank-row__body">
                                <div class="rank-row__brand">{{ $watch->brand->title ?? '' }}</div>
                                <div class="rank-row__name">{{ $watch->name }}</div>
                            </div>
                            <span class="rank-row__count">{{ $watch->contacts_count }} <small>{{ Str::plural('enquiry', $watch->contacts_count) }}</small></span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No watch enquiries yet. They appear here when customers enquire from a watch page.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    @if ($canProducts)
        {{-- ================= Catalogue ================= --}}
        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-title">
                        Watches by brand
                        <span class="badge bg-light text-dark">{{ $metrics['watches_active'] }} live of {{ $metrics['watches_total'] }}</span>
                    </div>
                    @php $maxPerBrand = max(1, $watchesByBrand->max('products_count')); @endphp
                    <div class="brand-bars">
                        @forelse ($watchesByBrand as $brand)
                            <div class="brand-bars__row">
                                <span class="brand-bars__name">{{ $brand->title }}</span>
                                <div class="brand-bars__track">
                                    <div class="brand-bars__fill" style="width: {{ $brand->products_count / $maxPerBrand * 100 }}%"></div>
                                </div>
                                <span class="brand-bars__count">{{ $brand->products_count }}</span>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No brands yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-4">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-title">
                        Sold out
                        @if ($metrics['out_of_stock'])
                            <span class="badge bg-danger-subtle text-danger">{{ $metrics['out_of_stock'] }}</span>
                        @endif
                    </div>
                    @forelse ($outOfStock as $watch)
                        <div class="rank-row">
                            <img src="{{ $watch->thumbnail_image ? getImage($watch->thumbnail_image) : asset('assets/images/default/no-image.png') }}" alt="" class="rank-row__img">
                            <div class="rank-row__body">
                                <div class="rank-row__brand">{{ $watch->brand->title ?? '' }}</div>
                                <div class="rank-row__name">{{ $watch->name }}</div>
                            </div>
                            @can('edit_products')
                                <a href="{{ route('admin.product.edit', $watch->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit {{ $watch->name }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endcan
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-check-circle fs-2 text-success d-block mb-2"></i>
                            Every live watch is in stock.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@if ($canEnquiries)
    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>
        <script>
            (function () {
                const teal = '#0d9488';
                const font = getComputedStyle(document.body).fontFamily;

                new ApexCharts(document.querySelector('#enquiryTrendChart'), {
                    chart: { type: 'area', height: 280, toolbar: { show: false }, zoom: { enabled: false }, fontFamily: font },
                    series: [{ name: 'Enquiries', data: @json($trend->pluck('total')) }],
                    xaxis: {
                        categories: @json($trend->pluck('label')),
                        tickAmount: 10,
                        labels: { rotate: 0, style: { colors: '#94a3b8', fontSize: '11px' } },
                        axisBorder: { show: false }, axisTicks: { show: false },
                    },
                    yaxis: { min: 0, forceNiceScale: true, labels: { formatter: v => Math.round(v), style: { colors: '#94a3b8' } } },
                    colors: [teal],
                    stroke: { curve: 'smooth', width: 3 },
                    fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.02 } },
                    dataLabels: { enabled: false },
                    grid: { borderColor: '#eef2f6', strokeDashArray: 4 },
                    tooltip: { y: { formatter: v => v + (v === 1 ? ' enquiry' : ' enquiries') } },
                }).render();

                const topicEl = document.querySelector('#enquiryTopicChart');
                if (topicEl) {
                    new ApexCharts(topicEl, {
                        chart: { type: 'donut', height: 300, fontFamily: font },
                        series: @json($byTopic->values()),
                        labels: @json($byTopic->keys()),
                        colors: ['#0d9488', '#8b5cf6', '#f59e0b', '#3b82f6', '#f43f5e', '#10b981', '#64748b', '#a855f7'],
                        legend: { position: 'bottom', fontSize: '12px' },
                        dataLabels: { enabled: false },
                        stroke: { width: 2 },
                        plotOptions: { pie: { donut: { size: '68%', labels: { show: true, total: { show: true, label: 'Total' } } } } },
                    }).render();
                }
            })();
        </script>
    @endpush
@endif
