@extends('partials.Layouts.crm-master')
@section('title', __('تقرير الحجوزات والمبيعات الشامل') . ' | AutoCRM')

@php
    $siteLogo = $settings['site_logo'] ?? null;
    if (is_array($siteLogo)) {
        $siteLogo = $siteLogo[app()->getLocale()] ?? ($siteLogo['ar'] ?? (array_values($siteLogo)[0] ?? null));
    }

    $rawSiteName = $settings['site_name'] ?? 'GR Motors';
    $siteName = is_array($rawSiteName)
        ? ($rawSiteName[app()->getLocale()] ?? ($rawSiteName['ar'] ?? (array_values($rawSiteName)[0] ?? 'GR Motors')))
        : $rawSiteName;

    $rawFooterText = $settings['footer_text'] ?? null;
    $footerText = is_array($rawFooterText)
        ? ($rawFooterText[app()->getLocale()] ?? ($rawFooterText['ar'] ?? (array_values($rawFooterText)[0] ?? '')))
        : ($rawFooterText ?? __('جميع الحقوق محفوظة'));

    $totalBookings = (int) ($financial['total_bookings'] ?? 0);
    $totalSold = (int) ($financial['total_sold'] ?? 0);
    $totalNotSold = max(0, $totalBookings - $totalSold);
    $conversionRate = $totalBookings > 0 ? round(($totalSold / $totalBookings) * 100, 1) : 0;
    $statusMap = app()->getLocale() === 'ar' ? \App\Models\Booking::STATUSES : \App\Models\Booking::STATUSES_EN;
@endphp

@section('content')
    <div class="container-fluid report-page-wrapper" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

        {{-- Screen Report Header with Company Logo --}}
        <div class="card border-0 shadow-sm mb-4 rounded-4 d-print-none report-hero-card">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="report-logo-box">
                            @if($siteLogo)
                                <img src="{{ asset('storage/' . $siteLogo) }}" alt="{{ $siteName }}" class="report-logo-img">
                            @else
                                <div class="d-flex align-items-center gap-1 px-2">
                                    <span class="fw-black fs-4" style="color: var(--crm-red);">GR</span>
                                    <span class="fw-bold fs-6 text-dark">Motors</span>
                                </div>
                            @endif
                        </div>
                        <div class="vr d-none d-sm-block opacity-25" style="height: 44px;"></div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h4 class="mb-0 fw-black text-dark">{{ __('تقرير الحجوزات والمبيعات الشامل') }}</h4>
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">
                                    {{ $from }} — {{ $to }}
                                </span>
                            </div>
                            <p class="text-muted mb-0 small">
                                {{ $siteName }} &bull; {{ __('تحليل الأداء المالي، فريق المبيعات، السيارات، ومصادر العملاء') }}
                            </p>
                        </div>
                    </div>

                    <button type="button" class="btn btn-danger btn-lg shadow-sm px-4 d-flex align-items-center gap-2 fw-bold"
                            onclick="printAllReports()" style="border-radius: 12px; background: var(--crm-red); border: none;">
                        <i class="bi bi-printer-fill fs-5"></i>
                        <span>{{ __('طباعة التقرير الشامل') }} (A4)</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Official Print-Only Letterhead --}}
        <div class="d-none d-print-block print-letterhead mb-4">
            <div class="print-letterhead-inner">
                <div class="d-flex justify-content-between align-items-center pb-3 border-bottom border-2" style="border-color: var(--crm-red) !important;">
                    {{-- Company Logo & Name --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="print-logo-frame">
                            @if($siteLogo)
                                <img src="{{ asset('storage/' . $siteLogo) }}" alt="{{ $siteName }}" class="print-logo-img">
                            @else
                                <div class="fw-black fs-3" style="color: var(--crm-red);">GR <span class="text-dark fs-5">Motors</span></div>
                            @endif
                        </div>
                        <div>
                            <h3 class="fw-black mb-0" style="color: var(--crm-red); font-size: 20px;">{{ $siteName }}</h3>
                            <div class="text-muted small fw-semibold">{{ __('إدارة المبيعات وعلاقات العملاء') }}</div>
                        </div>
                    </div>

                    {{-- Report Meta --}}
                    <div class="text-start print-meta-box">
                        <div class="fw-black text-dark mb-1" id="current-print-title" style="font-size: 15px;">
                            {{ __('تقرير الحجوزات والمبيعات الشامل') }}
                        </div>
                        <div class="small text-muted">
                            <span class="fw-bold text-dark">{{ __('الفترة') }}:</span> {{ $from }} {{ __('إلى') }} {{ $to }}
                        </div>
                        <div class="small text-muted">
                            <span class="fw-bold text-dark">{{ __('تاريخ الطباعة') }}:</span> {{ now()->format('Y-m-d H:i') }}
                        </div>
                        <div class="small text-muted">
                            <span class="fw-bold text-dark">{{ __('بواسطة') }}:</span> {{ auth('employee')->user()->name ?? __('مدير النظام') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters (Screen Only) --}}
        <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden d-print-none">
            <div class="card-body p-4 bg-white">
                <form method="GET" id="reportFilterForm" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">{{ __('من تاريخ') }}</label>
                        <input type="date" name="from" id="filterFrom" class="form-control" value="{{ $from }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">{{ __('إلى تاريخ') }}</label>
                        <input type="date" name="to" id="filterTo" class="form-control" value="{{ $to }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-muted d-block">{{ __('اختيار سريع للفترة') }}</label>
                        <div class="btn-group w-100" role="group">
                            <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" onclick="setQuickRange(30)">{{ __('آخر 30 يوم') }}</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" onclick="setQuickMonth()">{{ __('هذا الشهر') }}</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" onclick="setQuickYear()">{{ __('هذا العام') }}</button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="bi bi-funnel me-1"></i> {{ __('تحديث التقرير') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="all-reports-container">

            {{-- 1. الأداء المالي والمبيعات --}}
            <div id="report-financial" class="report-section mb-4 bg-white p-4 rounded-4 shadow-sm border">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-primary">
                            <i class="bi bi-wallet2 me-2"></i> {{ __('1. الأداء المالي والمبيعات') }}
                        </h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                            {{ __('نسبة الإغلاق') }}: {{ $conversionRate }}%
                        </span>
                        <button type="button" class="btn btn-sm btn-light border d-print-none print-btn-trigger"
                                onclick="printReport('report-financial', '{{ __('تقرير الأداء المالي والمبيعات') }}')">
                            <i class="bi bi-printer me-1"></i> {{ __('طباعة A4') }}
                        </button>
                    </div>
                </div>

                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="kpi-card card border rounded-4 h-100 border-bottom border-4 border-primary bg-light-subtle shadow-none">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small fw-bold mb-2">{{ __('إجمالي الحجوزات') }}</div>
                                        <div class="fs-2 fw-black text-dark">{{ number_format($totalBookings) }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="kpi-card card border rounded-4 h-100 border-bottom border-4 border-success bg-light-subtle shadow-none">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small fw-bold mb-2">{{ __('السيارات المباعة فعلياً') }}</div>
                                        <div class="fs-2 fw-black text-success">{{ number_format($totalSold) }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="kpi-card card border rounded-4 h-100 border-bottom border-4 border-info bg-light-subtle shadow-none">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small fw-bold mb-2">{{ __('المقدمات المحصلة') }}</div>
                                        <div class="fs-3 fw-bold text-dark">
                                            {{ number_format($financial['total_down_payment'] ?? 0) }}
                                            <span class="fs-6 text-muted fw-semibold">{{ __('ر.س') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="kpi-card card border rounded-4 h-100 border-bottom border-4 border-warning bg-light-subtle shadow-none">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small fw-bold mb-2">{{ __('قيمة الأقساط المستقبلية') }}</div>
                                        <div class="fs-3 fw-bold text-dark">
                                            {{ number_format($financial['total_remaining'] ?? 0) }}
                                            <span class="fs-6 text-muted fw-semibold">{{ __('ر.س') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="chart-box p-3 rounded-4 border bg-light-subtle text-center">
                            @if($totalBookings > 0)
                                <div id="financialChart"></div>
                            @else
                                <div class="py-5 text-muted">
                                    <i class="bi bi-pie-chart fs-1 d-block mb-2 opacity-50"></i>
                                    <div class="small fw-bold">{{ __('لا توجد حجوزات لعرض الرسم البياني') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. تحليل خطط التقسيط المفضلة --}}
            <div id="report-installments" class="report-section mb-4 bg-white p-4 rounded-4 shadow-sm border">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-calculator me-2"></i> {{ __('2. تحليل خطط التقسيط المفضلة') }}
                    </h5>
                    <button type="button" class="btn btn-sm btn-light border d-print-none print-btn-trigger"
                            onclick="printReport('report-installments', '{{ __('تحليل خطط التقسيط والتمويل') }}')">
                        <i class="bi bi-printer me-1"></i> {{ __('طباعة A4') }}
                    </button>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="kpi-card card border bg-light-subtle rounded-4 h-100 shadow-none">
                            <div class="card-body p-3 d-flex align-items-center gap-3">
                                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center border flex-shrink-0" style="width:48px;height:48px;">
                                    <i class="bi bi-cash-stack fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold mb-1">{{ __('متوسط الدفعة المقدمة') }}</div>
                                    <div class="fs-4 fw-bold text-dark">
                                        {{ number_format($installments['avg_down_payment'] ?? 0) }}
                                        <span class="fs-6 text-muted">{{ __('ر.س') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card card border bg-light-subtle rounded-4 h-100 shadow-none">
                            <div class="card-body p-3 d-flex align-items-center gap-3">
                                <div class="bg-white text-info rounded-circle d-flex align-items-center justify-content-center border flex-shrink-0" style="width:48px;height:48px;">
                                    <i class="bi bi-calendar3 fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold mb-1">{{ __('متوسط مدة التقسيط') }}</div>
                                    <div class="fs-4 fw-bold text-dark">
                                        {{ round($installments['avg_duration'] ?? 0, 1) }}
                                        <span class="fs-6 text-muted">{{ __('سنوات') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card card border bg-light-subtle rounded-4 h-100 shadow-none">
                            <div class="card-body p-3 d-flex align-items-center gap-3">
                                <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center border flex-shrink-0" style="width:48px;height:48px;">
                                    <i class="bi bi-calendar-event fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold mb-1">{{ __('متوسط القسط الشهري') }}</div>
                                    <div class="fs-4 fw-bold text-dark">
                                        {{ number_format($installments['avg_monthly'] ?? 0) }}
                                        <span class="fs-6 text-muted">{{ __('ر.س') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3 & 4: أداء فريق المبيعات + أكثر السيارات طلباً --}}
            <div class="row g-4 mb-4">
                {{-- 3. تقرير أداء فريق المبيعات --}}
                <div class="col-md-7">
                    <div id="report-employees" class="report-section bg-white p-4 rounded-4 shadow-sm border h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="bi bi-people me-2"></i> {{ __('3. أداء فريق المبيعات') }}
                            </h5>
                            <button type="button" class="btn btn-sm btn-light border d-print-none print-btn-trigger"
                                    onclick="printReport('report-employees', '{{ __('تقرير أداء فريق المبيعات') }}')">
                                <i class="bi bi-printer me-1"></i> {{ __('طباعة A4') }}
                            </button>
                        </div>

                        <div class="chart-box mb-4">
                            @if($employees->isNotEmpty())
                                <div id="employeesChart"></div>
                            @else
                                <div class="py-4 text-center text-muted bg-light-subtle rounded-3 border">
                                    <i class="bi bi-bar-chart fs-2 d-block mb-1 opacity-50"></i>
                                    <span class="small fw-bold">{{ __('لا توجد بيانات للموظفين في هذه الفترة') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 report-table">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2">{{ __('الموظف') }}</th>
                                        <th class="py-2 text-center">{{ __('الحجوزات المسندة') }}</th>
                                        <th class="py-2 text-center">{{ __('المبيعات المغلقة') }}</th>
                                        <th class="py-2 text-center">{{ __('نسبة الإغلاق') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($employees as $emp)
                                        @php $rate = $emp->total_bookings > 0 ? round(($emp->total_sold / $emp->total_bookings) * 100, 1) : 0; @endphp
                                        <tr>
                                            <td class="px-3 fw-bold text-dark">{{ $emp->employee->name ?? __('غير محدد') }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">{{ $emp->total_bookings }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">{{ $emp->total_sold }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <div class="progress flex-grow-1" style="height: 6px; max-width: 70px;">
                                                        <div class="progress-bar bg-{{ $rate > 50 ? 'success' : ($rate > 20 ? 'warning' : 'danger') }}" style="width: {{ $rate }}%"></div>
                                                    </div>
                                                    <span class="small fw-bold text-muted">{{ $rate }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">{{ __('لا توجد بيانات') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- 4. تقرير السيارات الأكثر طلباً ومبيعاً --}}
                <div class="col-md-5">
                    <div id="report-cars" class="report-section bg-white p-4 rounded-4 shadow-sm border h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="bi bi-car-front me-2"></i> {{ __('4. أكثر السيارات طلباً') }}
                            </h5>
                            <button type="button" class="btn btn-sm btn-light border d-print-none print-btn-trigger"
                                    onclick="printReport('report-cars', '{{ __('أكثر السيارات طلباً ومبيعاً') }}')">
                                <i class="bi bi-printer me-1"></i> {{ __('طباعة A4') }}
                            </button>
                        </div>

                        <div class="chart-box mb-4">
                            @if($topCars->isNotEmpty())
                                <div id="carsChart"></div>
                            @else
                                <div class="py-4 text-center text-muted bg-light-subtle rounded-3 border">
                                    <i class="bi bi-car-front fs-2 d-block mb-1 opacity-50"></i>
                                    <span class="small fw-bold">{{ __('لا توجد بيانات سيارات في هذه الفترة') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 report-table">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2">{{ __('السيارة') }}</th>
                                        <th class="py-2 text-center">{{ __('الطلبات') }}</th>
                                        <th class="py-2 text-center">{{ __('المبيعات') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($topCars as $carStat)
                                        <tr>
                                            <td class="px-3">
                                                <div class="fw-bold text-dark">{{ $carStat->car->name ?? __('غير محدد') }}</div>
                                                <div class="small text-muted">{{ $carStat->car->brand->name ?? '' }}</div>
                                            </td>
                                            <td class="text-center fw-bold text-primary">{{ $carStat->total_bookings }}</td>
                                            <td class="text-center fw-bold text-success">{{ $carStat->total_sold }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">{{ __('لا توجد بيانات') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. مصادر العملاء ومسار المبيعات --}}
            <div id="report-sources" class="report-section mb-4 bg-white p-4 rounded-4 shadow-sm border">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-funnel me-2"></i> {{ __('5. مصادر العملاء ومسار المبيعات') }}
                    </h5>
                    <button type="button" class="btn btn-sm btn-light border d-print-none print-btn-trigger"
                            onclick="printReport('report-sources', '{{ __('مصادر العملاء ومسار المبيعات') }}')">
                        <i class="bi bi-printer me-1"></i> {{ __('طباعة A4') }}
                    </button>
                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="chart-box mb-3">
                            @if($sourcesReport->isNotEmpty())
                                <div id="sourcesChart"></div>
                            @else
                                <div class="py-4 text-center text-muted bg-light-subtle rounded-3 border">
                                    <i class="bi bi-diagram-3 fs-2 d-block mb-1 opacity-50"></i>
                                    <span class="small fw-bold">{{ __('لا توجد بيانات مصادر في هذه الفترة') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 report-table">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2">{{ __('مصدر العميل (Source)') }}</th>
                                        <th class="py-2 text-center">{{ __('إجمالي الحجوزات') }}</th>
                                        <th class="py-2 text-center">{{ __('الطلبات المرفوضة') }}</th>
                                        <th class="py-2 text-center">{{ __('مبيعات ناجحة') }}</th>
                                        <th class="py-2 text-center">{{ __('نسبة النجاح') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sourcesReport as $src)
                                        @php $successRate = $src->total_bookings > 0 ? round(($src->total_sold / $src->total_bookings) * 100, 1) : 0; @endphp
                                        <tr>
                                            <td class="px-3 fw-bold text-dark">{{ $src->source }}</td>
                                            <td class="text-center fw-bold text-primary">{{ $src->total_bookings }}</td>
                                            <td class="text-center fw-bold text-danger">{{ $src->total_rejected }}</td>
                                            <td class="text-center fw-bold text-success">{{ $src->total_sold }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ $successRate > 50 ? 'success' : 'secondary' }}-subtle text-{{ $successRate > 50 ? 'success' : 'secondary' }} px-3 py-1 rounded-pill">
                                                    {{ $successRate }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">{{ __('لا توجد بيانات') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 6. جدول بيانات الحجوزات التفصيلي --}}
            <div id="report-bookings-table" class="report-section mb-4 bg-white p-4 rounded-4 shadow-sm border">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-primary">
                            <i class="bi bi-table me-2"></i> {{ __('6. جدول بيانات الحجوزات التفصيلي') }}
                        </h5>
                        <small class="text-muted">{{ __('إجمالي السجلات') }}: {{ $bookingsList->count() }}</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-light border d-print-none print-btn-trigger"
                            onclick="printReport('report-bookings-table', '{{ __('جدول بيانات الحجوزات التفصيلي') }}')">
                        <i class="bi bi-printer me-1"></i> {{ __('طباعة A4') }}
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 report-table">
                        <thead>
                            <tr>
                                <th class="py-2 text-center" style="width: 50px;">#</th>
                                <th class="py-2">{{ __('العميل') }}</th>
                                <th class="py-2">{{ __('السيارة') }}</th>
                                <th class="py-2">{{ __('الموظف') }}</th>
                                <th class="py-2 text-center">{{ __('الدفعة المقدمة') }}</th>
                                <th class="py-2 text-center">{{ __('القسط الشهري') }}</th>
                                <th class="py-2 text-center">{{ __('المصدر') }}</th>
                                <th class="py-2 text-center">{{ __('الحالة') }}</th>
                                <th class="py-2 text-center">{{ __('التاريخ') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookingsList as $index => $booking)
                                @php
                                    $stInfo = $statusMap[$booking->status] ?? ['label' => $booking->status, 'color' => 'secondary'];
                                @endphp
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ $booking->id }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $booking->client_name ?? '—' }}</div>
                                        @if($booking->client_phone)
                                            <div class="small text-muted" dir="ltr" style="text-align: right;">{{ $booking->client_phone }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $booking->car->name ?? __('غير محدد') }}</div>
                                        @if($booking->car?->brand?->name)
                                            <div class="small text-muted">{{ $booking->car->brand->name }}</div>
                                        @endif
                                    </td>
                                    <td class="text-dark">{{ $booking->employee->name ?? __('غير مسند') }}</td>
                                    <td class="text-center fw-bold text-dark">
                                        {{ number_format($booking->down_payment ?? 0) }} <span class="small text-muted">{{ __('ر.س') }}</span>
                                    </td>
                                    <td class="text-center fw-bold text-dark">
                                        {{ number_format($booking->monthly_installment ?? 0) }} <span class="small text-muted">{{ __('ر.س') }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-2 py-1">{{ $booking->source ?? '—' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $stInfo['color'] }}-subtle text-{{ $stInfo['color'] }} px-3 py-1 rounded-pill">
                                            {{ $stInfo['label'] }}
                                        </span>
                                    </td>
                                    <td class="text-center small text-muted">{{ $booking->created_at?->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                        {{ __('لا توجد حجوزات مسجلة في هذه الفترة') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($bookingsList->isNotEmpty())
                            <tfoot>
                                <tr class="table-light fw-bold">
                                    <td colspan="4" class="px-3 py-2 text-dark">{{ __('الإجمالي') }} ({{ $bookingsList->count() }} {{ __('حجز') }})</td>
                                    <td class="text-center py-2 text-primary">
                                        {{ number_format($bookingsList->sum('down_payment')) }} {{ __('ر.س') }}
                                    </td>
                                    <td class="text-center py-2 text-dark">
                                        {{ number_format($bookingsList->sum('monthly_installment')) }} {{ __('ر.س') }}
                                    </td>
                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

        </div>{{-- /#all-reports-container --}}
    </div>{{-- /.container-fluid --}}

    {{-- Print-Only Footer --}}
    <div class="d-none d-print-block print-footer">
        <div class="d-flex justify-content-between align-items-center w-100 border-top pt-2">
            <div class="small text-muted">{{ $footerText }}</div>
            <div class="small text-muted fw-bold">{{ $siteName }} — {{ __('تقرير نظام إدارة المبيعات') }}</div>
        </div>
    </div>

    <style>
        .text-primary { color: var(--crm-red) !important; }
        .btn-primary { background-color: var(--crm-red) !important; border-color: var(--crm-red) !important; color: #fff !important; }
        .btn-primary:hover { background-color: #c40510 !important; border-color: #c40510 !important; }
        .border-primary { border-color: var(--crm-red) !important; }
        .bg-primary { background-color: var(--crm-red) !important; }
        .fw-black { font-weight: 900; }

        .report-logo-box {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fc;
            border: 1px solid var(--crm-border);
            border-radius: 12px;
            padding: 8px 14px;
            min-height: 54px;
        }
        .report-logo-img {
            max-height: 40px;
            width: auto;
            object-fit: contain;
        }
        .print-logo-img {
            max-height: 56px;
            width: auto;
            object-fit: contain;
        }

        .report-table thead th {
            background: #F8F9FC !important;
            color: #4A5068 !important;
            font-weight: 800;
            font-size: 12px;
            border-bottom: 2px solid #E6E8F0 !important;
            white-space: nowrap;
        }
        .report-table tbody td {
            font-size: 13px;
            border-bottom: 1px solid #F0F2F7;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm 12mm 16mm 12mm;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            html, body, body.crm-shell, .crm-main, .crm-content, .container-fluid, #all-reports-container {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 100% !important;
                background: #fff !important;
                overflow: visible !important;
                font-family: 'Cairo', sans-serif !important;
                color: #000 !important;
                font-size: 12px !important;
            }

            .crm-sidebar, .crm-topbar, .crm-mob-overlay, .crm-mob-toggle,
            .d-print-none, .print-btn-trigger, .crm-breadcrumb {
                display: none !important;
            }

            .d-print-block {
                display: block !important;
            }

            .print-letterhead {
                margin-bottom: 16px !important;
            }

            .report-section {
                border: 1px solid #e2e5ec !important;
                border-radius: 10px !important;
                padding: 14px 16px !important;
                margin-bottom: 16px !important;
                box-shadow: none !important;
                background: #fff !important;
                width: 100% !important;
            }

            /* Keep compact sections & cards together, allow long tables to flow across pages */
            #report-financial, #report-installments, .kpi-card, .chart-box, .report-table tr {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .report-table thead {
                display: table-header-group !important;
            }
            .report-table tfoot {
                display: table-row-group !important;
            }
            .report-table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 11px !important;
            }
            .report-table th, .report-table td {
                padding: 6px 8px !important;
                border: 1px solid #e5e7eb !important;
            }

            /* Single-section print mode */
            body.print-single-section .report-section { display: none !important; }
            body.print-single-section .report-section.print-this { display: block !important; }

            /* Force clean A4 grid */
            .row {
                display: flex !important;
                flex-wrap: wrap !important;
                flex-direction: row !important;
                margin-right: -6px !important;
                margin-left: -6px !important;
            }
            .row > [class*="col-"] {
                padding-right: 6px !important;
                padding-left: 6px !important;
                flex-shrink: 0 !important;
            }
            .col-md-4 { width: 33.3333% !important; }
            .col-md-5 { width: 41.6666% !important; }
            .col-md-6 { width: 50% !important; }
            .col-md-7 { width: 58.3333% !important; }
            .col-md-8 { width: 66.6666% !important; }
            .col-md-12 { width: 100% !important; }

            /* Stack employees & cars vertically in print so tables have full A4 width */
            #all-reports-container > .row > .col-md-7,
            #all-reports-container > .row > .col-md-5 {
                width: 100% !important;
                margin-bottom: 14px !important;
            }

            .apexcharts-canvas, .apexcharts-svg {
                max-width: 100% !important;
            }

            .print-footer {
                margin-top: 16px !important;
                padding-top: 8px !important;
                width: 100% !important;
            }
        }
    </style>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const isRtl = document.dir === 'rtl';
        const fontName = isRtl ? 'Cairo' : 'Inter';

        // 1. Financial Chart
        const totalSold = {{ $totalSold }};
        const totalNotSold = {{ $totalNotSold }};
        if (document.querySelector("#financialChart") && (totalSold + totalNotSold) > 0) {
            window.financialChart = new ApexCharts(document.querySelector("#financialChart"), {
                series: [totalSold, totalNotSold],
                labels: ['{{ __("المبيعات الناجحة") }}', '{{ __("الحجوزات المعلقة أو المرفوضة") }}'],
                chart: { type: 'donut', height: 220, fontFamily: fontName, animations: { enabled: false } },
                colors: ['#12B76A', '#8E92A4'],
                legend: { position: 'bottom', fontSize: '12px' },
                plotOptions: { pie: { donut: { size: '68%' } } },
                dataLabels: { enabled: true }
            });
            window.financialChart.render();
        }

        // 2. Employees Chart
        const employeeNames = {!! json_encode($employees->map(fn($e) => $e->employee->name ?? __('غير محدد'))->values()->toArray()) !!};
        const employeeBookings = {!! json_encode($employees->pluck('total_bookings')->values()->toArray()) !!};
        const employeeSold = {!! json_encode($employees->pluck('total_sold')->values()->toArray()) !!};
        if (document.querySelector("#employeesChart") && employeeNames.length > 0) {
            window.employeesChart = new ApexCharts(document.querySelector("#employeesChart"), {
                series: [
                    { name: '{{ __("إجمالي الحجوزات") }}', data: employeeBookings },
                    { name: '{{ __("مبيعات مغلقة") }}', data: employeeSold }
                ],
                chart: { type: 'bar', height: 250, fontFamily: fontName, toolbar: { show: false }, animations: { enabled: false } },
                colors: ['#2E90FA', '#12B76A'],
                plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
                dataLabels: { enabled: false },
                xaxis: { categories: employeeNames }
            });
            window.employeesChart.render();
        }

        // 3. Top Cars Chart
        const carNames = {!! json_encode($topCars->map(fn($c) => $c->car->name ?? __('غير محدد'))->values()->toArray()) !!};
        const carBookings = {!! json_encode($topCars->pluck('total_bookings')->values()->toArray()) !!};
        if (document.querySelector("#carsChart") && carBookings.length > 0) {
            window.carsChart = new ApexCharts(document.querySelector("#carsChart"), {
                series: carBookings,
                labels: carNames,
                chart: { type: 'pie', height: 250, fontFamily: fontName, animations: { enabled: false } },
                legend: { position: 'bottom', fontSize: '12px' }
            });
            window.carsChart.render();
        }

        // 4. Sources Chart
        const sourceNames = {!! json_encode($sourcesReport->pluck('source')->values()->toArray()) !!};
        const sourceBookings = {!! json_encode($sourcesReport->pluck('total_bookings')->values()->toArray()) !!};
        const sourceSold = {!! json_encode($sourcesReport->pluck('total_sold')->values()->toArray()) !!};
        const sourceRejected = {!! json_encode($sourcesReport->pluck('total_rejected')->values()->toArray()) !!};
        if (document.querySelector("#sourcesChart") && sourceNames.length > 0) {
            window.sourcesChart = new ApexCharts(document.querySelector("#sourcesChart"), {
                series: [
                    { name: '{{ __("حجوزات") }}', data: sourceBookings },
                    { name: '{{ __("مبيعات ناجحة") }}', data: sourceSold },
                    { name: '{{ __("طلبات مرفوضة") }}', data: sourceRejected }
                ],
                chart: { type: 'bar', height: 270, fontFamily: fontName, toolbar: { show: false }, animations: { enabled: false } },
                colors: ['#2E90FA', '#12B76A', '#E30613'],
                plotOptions: { bar: { borderRadius: 3, columnWidth: '55%' } },
                xaxis: { categories: sourceNames },
                dataLabels: { enabled: false }
            });
            window.sourcesChart.render();
        }
    });

    function formatDateLocal(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    function setQuickRange(days) {
        const to = new Date();
        const from = new Date();
        from.setDate(to.getDate() - days);
        document.getElementById('filterFrom').value = formatDateLocal(from);
        document.getElementById('filterTo').value = formatDateLocal(to);
        document.getElementById('reportFilterForm').submit();
    }

    function setQuickMonth() {
        const now = new Date();
        const from = new Date(now.getFullYear(), now.getMonth(), 1);
        document.getElementById('filterFrom').value = formatDateLocal(from);
        document.getElementById('filterTo').value = formatDateLocal(now);
        document.getElementById('reportFilterForm').submit();
    }

    function setQuickYear() {
        const now = new Date();
        const from = new Date(now.getFullYear(), 0, 1);
        document.getElementById('filterFrom').value = formatDateLocal(from);
        document.getElementById('filterTo').value = formatDateLocal(now);
        document.getElementById('reportFilterForm').submit();
    }

    function printReport(sectionId, title) {
        document.getElementById('current-print-title').innerText = title;
        document.body.classList.add('print-single-section');
        const section = document.getElementById(sectionId);
        section.classList.add('print-this');

        window.print();

        window.setTimeout(() => {
            document.body.classList.remove('print-single-section');
            section.classList.remove('print-this');
        }, 500);
    }

    function printAllReports() {
        document.getElementById('current-print-title').innerText = "{{ __('تقرير الحجوزات والمبيعات الشامل') }}";
        document.body.classList.remove('print-single-section');
        window.print();
    }
</script>
@endsection
