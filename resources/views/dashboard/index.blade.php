@extends('layouts.app')

@section('title', 'ড্যাশবোর্ড')
@section('page-title', 'আর্থিক ড্যাশবোর্ড')

@section('topbar-actions')
<a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
    <i class="fas fa-plus"></i> লেনদেন যোগ করুন
</a>
<button onclick="generateAI()" class="btn btn-outline btn-sm" id="ai-generate-btn">
    <i class="fas fa-robot"></i> এআই রিফ্রেশ
</button>
@endsection

@section('content')

{{-- Dashboard-specific styles --}}
<style>
    /* ===== WELCOME HERO ===== */
    .dash-hero {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a78bfa 100%);
        border-radius: 18px;
        padding: 32px 36px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        color: white;
    }
    .dash-hero::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dash-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: 10%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dash-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }
    .dash-hero-greeting {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .dash-hero-sub {
        font-size: 14px;
        color: rgba(255,255,255,0.8);
        margin-bottom: 4px;
    }
    .dash-hero-date {
        font-size: 12px;
        color: rgba(255,255,255,0.6);
        margin-top: 2px;
    }
    .dash-hero-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .dash-hero-actions .dash-btn-glass {
        background: rgba(255,255,255,0.18);
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid rgba(255,255,255,0.25);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .dash-hero-actions .dash-btn-glass:hover {
        background: rgba(255,255,255,0.28);
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    /* ===== PERIOD PILLS ===== */
    .dash-period-bar {
        display: flex;
        gap: 6px;
        margin-bottom: 22px;
        background: white;
        padding: 6px;
        border-radius: 14px;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border);
        width: fit-content;
    }
    .dash-period-pill {
        padding: 8px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        background: transparent;
        color: var(--gray);
        transition: all 0.25s ease;
        font-family: 'Inter', sans-serif;
    }
    .dash-period-pill:hover {
        background: var(--light);
        color: var(--dark);
    }
    .dash-period-pill.active {
        background: var(--primary);
        color: white;
        box-shadow: 0 2px 8px rgba(99,102,241,0.35);
    }

    /* ===== STAT CARD ENHANCEMENTS ===== */
    .dash-stat-card {
        background: white;
        border-radius: 16px;
        padding: 22px;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border);
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .dash-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .dash-stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    .dash-stat-card.income::after { background: linear-gradient(90deg, #10b981, #34d399); }
    .dash-stat-card.expense::after { background: linear-gradient(90deg, #ef4444, #f87171); }
    .dash-stat-card.saving::after { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
    .dash-stat-card.balance::after { background: linear-gradient(90deg, #6366f1, #8b5cf6); }
    .dash-stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .dash-stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }
    .dash-stat-trend.up {
        background: #d1fae5;
        color: #065f46;
    }
    .dash-stat-trend.down {
        background: #fee2e2;
        color: #991b1b;
    }

    /* ===== AI + FINSCORE ROW ===== */
    .dash-advisor-row {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    .dash-ai-card {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #3730a3 100%);
        color: white;
        border-radius: 18px;
        padding: 28px;
        position: relative;
        overflow: hidden;
    }
    .dash-ai-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dash-ai-card::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(99,102,241,0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dash-ai-inner {
        position: relative;
        z-index: 1;
    }
    .dash-ai-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.12);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        color: #a5b4fc;
        margin-bottom: 14px;
        backdrop-filter: blur(4px);
    }
    .dash-ai-limit {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }
    .dash-ai-limit-label {
        font-size: 13px;
        color: #c7d2fe;
        margin-bottom: 18px;
        font-weight: 500;
    }
    .dash-ai-summary {
        font-size: 13px;
        line-height: 1.6;
        color: #e0e7ff;
        margin-bottom: 18px;
        padding: 14px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border-left: 3px solid rgba(165,180,252,0.5);
    }
    .dash-ai-tip {
        background: rgba(255,255,255,0.08);
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 13px;
        margin-bottom: 8px;
        backdrop-filter: blur(4px);
        line-height: 1.5;
        transition: background 0.2s;
    }
    .dash-ai-tip:hover {
        background: rgba(255,255,255,0.14);
    }
    .dash-ai-time {
        font-size: 11px;
        color: #818cf8;
        margin-top: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ===== FINSCORE CARD ===== */
    .dash-finscore-card {
        background: white;
        border-radius: 18px;
        padding: 28px;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .dash-finscore-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 20px;
    }
    .dash-finscore-ring {
        position: relative;
        width: 160px;
        height: 160px;
        margin-bottom: 18px;
    }
    .dash-finscore-value {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }
    .dash-finscore-number {
        font-size: 38px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1;
    }
    .dash-finscore-max {
        font-size: 12px;
        color: var(--gray);
        font-weight: 600;
        margin-top: 2px;
    }
    .dash-finscore-status {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .dash-finscore-label {
        font-size: 12px;
        color: var(--gray);
    }

    /* ===== CHARTS SECTION ===== */
    .dash-charts-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    .dash-chart-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border);
    }
    .dash-chart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .dash-chart-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
    }
    .dash-chart-select {
        font-size: 12px;
        padding: 5px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        cursor: pointer;
        background: var(--light);
        color: var(--dark);
        font-weight: 500;
        outline: none;
        transition: border-color 0.2s;
        font-family: 'Inter', sans-serif;
    }
    .dash-chart-select:focus {
        border-color: var(--primary);
    }

    /* ===== BUDGET SECTION ===== */
    .dash-budget-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
    }
    .dash-budget-item {
        padding: 16px;
        background: var(--light);
        border-radius: 12px;
        border: 1px solid var(--border);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .dash-budget-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .dash-budget-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .dash-budget-cat {
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
    }
    .dash-budget-pct {
        font-size: 12px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
    }
    .dash-budget-amounts {
        font-size: 11px;
        color: var(--gray);
        margin-top: 8px;
        display: flex;
        justify-content: space-between;
    }

    /* ===== ANOMALY CARDS ===== */
    .dash-anomaly-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 18px;
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border-radius: 12px;
        border: 1px solid #fde68a;
        margin-bottom: 10px;
        transition: transform 0.15s;
    }
    .dash-anomaly-card:hover {
        transform: translateX(4px);
    }
    .dash-anomaly-icon {
        font-size: 24px;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .dash-anomaly-msg {
        font-size: 13px;
        color: #92400e;
        font-weight: 600;
        margin-bottom: 4px;
        line-height: 1.4;
    }
    .dash-anomaly-meta {
        font-size: 11px;
        color: #b45309;
        display: flex;
        gap: 12px;
    }

    /* ===== TRANSACTIONS TABLE ENHANCED ===== */
    .dash-table-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border);
    }
    .dash-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .dash-table-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .dash-advisor-row { grid-template-columns: 1fr; }
        .dash-charts-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .dash-hero { padding: 24px 20px; }
        .dash-hero-greeting { font-size: 20px; }
        .dash-hero-inner { flex-direction: column; align-items: flex-start; }
        .dash-period-bar { width: 100%; overflow-x: auto; }
    }
</style>

@php
    $catLabels = array_merge(\App\Models\Transaction::expenseCategories(), \App\Models\Transaction::incomeCategories());
    $typeLabels = ['income'=>'আয়','expense'=>'খরচ','saving'=>'সঞ্চয়'];
    $periodLabels = ['daily'=>'দৈনিক','weekly'=>'সাপ্তাহিক','monthly'=>'মাসিক','annual'=>'বার্ষিক'];
@endphp

{{-- ============================================================ --}}
{{-- 1. WELCOME HERO SECTION                                      --}}
{{-- ============================================================ --}}
<div class="dash-hero">
    <div class="dash-hero-inner">
        <div>
            <div class="dash-hero-greeting">শুভেচ্ছা, {{ $user->name }}! 👋</div>
            <div class="dash-hero-sub">আপনার আর্থিক সারসংক্ষেপ দেখুন</div>
            <div class="dash-hero-date"><i class="far fa-calendar-alt"></i> {{ now()->translatedFormat('l, d F Y') }}</div>
        </div>
        <div class="dash-hero-actions">
            <a href="{{ route('transactions.create') }}" class="dash-btn-glass">
                <i class="fas fa-plus-circle"></i> লেনদেন যোগ করুন
            </a>
            <button onclick="generateAI()" class="dash-btn-glass" id="ai-generate-btn-hero">
                <i class="fas fa-robot"></i> এআই রিফ্রেশ
            </button>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- 2. PERIOD SELECTOR (PILL STYLE)                              --}}
{{-- ============================================================ --}}
<div class="dash-period-bar">
    @foreach(['daily', 'weekly', 'monthly', 'annual'] as $p)
        <button onclick="switchPeriod('{{ $p }}')"
            class="dash-period-pill {{ $p === 'monthly' ? 'active' : '' }}"
            id="period-btn-{{ $p }}">
            {{ $periodLabels[$p] }}
        </button>
    @endforeach
</div>

{{-- ============================================================ --}}
{{-- 3. STAT CARDS GRID                                           --}}
{{-- ============================================================ --}}
<div class="stat-grid" id="stats-grid">

    {{-- আয় --}}
    <div class="dash-stat-card income">
        <div class="dash-stat-header">
            <div class="stat-icon" style="background:#d1fae5;color:var(--success);">
                <i class="fas fa-arrow-down"></i>
            </div>
            <div class="dash-stat-trend up"><i class="fas fa-arrow-up" style="font-size:9px;"></i> এই মাসে</div>
        </div>
        <div class="stat-label">মোট আয়</div>
        <div class="stat-value" id="stat-income">{{ $user->currency }}{{ number_format($monthStats['monthly_income'], 0) }}</div>
        <div class="stat-sub">মাসিক আয়ের হিসাব</div>
    </div>

    {{-- খরচ --}}
    <div class="dash-stat-card expense">
        <div class="dash-stat-header">
            <div class="stat-icon" style="background:#fee2e2;color:var(--danger);">
                <i class="fas fa-arrow-up"></i>
            </div>
            <div class="dash-stat-trend down"><i class="fas fa-arrow-down" style="font-size:9px;"></i> খরচ</div>
        </div>
        <div class="stat-label">মোট খরচ</div>
        <div class="stat-value" id="stat-expense">{{ $user->currency }}{{ number_format($monthStats['monthly_expense'], 0) }}</div>
        <div class="stat-sub">আজ: {{ $user->currency }}<span id="today-expense">{{ number_format($todayStats['monthly_expense'] ?? 0, 0) }}</span></div>
    </div>

    {{-- সঞ্চয় --}}
    <div class="dash-stat-card saving">
        <div class="dash-stat-header">
            <div class="stat-icon" style="background:#dbeafe;color:var(--info);">
                <i class="fas fa-piggy-bank"></i>
            </div>
            <div class="dash-stat-trend up"><i class="fas fa-arrow-up" style="font-size:9px;"></i> সঞ্চয়</div>
        </div>
        <div class="stat-label">মোট সঞ্চয়</div>
        <div class="stat-value" id="stat-saving">{{ $user->currency }}{{ number_format($monthStats['monthly_saving'], 0) }}</div>
        <div class="stat-sub">হার: <span id="savings-rate">{{ $monthStats['savings_rate'] }}%</span></div>
    </div>

    {{-- ব্যালেন্স --}}
    <div class="dash-stat-card balance">
        <div class="dash-stat-header">
            <div class="stat-icon" style="background:var(--primary-light);color:var(--primary);">
                <i class="fas fa-balance-scale"></i>
            </div>
            @if($monthStats['net_balance'] >= 0)
                <div class="dash-stat-trend up"><i class="fas fa-arrow-up" style="font-size:9px;"></i> ইতিবাচক</div>
            @else
                <div class="dash-stat-trend down"><i class="fas fa-arrow-down" style="font-size:9px;"></i> নেতিবাচক</div>
            @endif
        </div>
        <div class="stat-label">নিট ব্যালেন্স</div>
        <div class="stat-value" id="stat-balance"
            style="color:{{ $monthStats['net_balance'] >= 0 ? 'var(--success)' : 'var(--danger)' }}">
            {{ $user->currency }}{{ number_format($monthStats['net_balance'], 0) }}
        </div>
        <div class="stat-sub">আয় − খরচ</div>
    </div>

</div>

{{-- ============================================================ --}}
{{-- 4. FINSCORE + AI ADVISOR COMBINED ROW                        --}}
{{-- ============================================================ --}}
<div class="dash-advisor-row">

    {{-- LEFT: AI Advisor Card --}}
    <div class="dash-ai-card">
        <div class="dash-ai-inner">
            <div class="dash-ai-badge"><i class="fas fa-robot"></i> এআই আর্থিক উপদেষ্টা</div>

            @if($latestAI)
                <div class="dash-ai-limit-label">আজকের দৈনিক সীমা</div>
                <div class="dash-ai-limit">{{ $user->currency }}<span id="ai-daily-limit">{{ number_format($latestAI->daily_limit, 0) }}</span></div>

                <div class="dash-ai-summary">
                    {{ $latestAI->suggestion_data['financial_health_summary'] ?? 'আপনার অর্থ বিশ্লেষণ করা হচ্ছে...' }}
                </div>

                {{-- Category-wise Budget Plan --}}
                @if(!empty($latestAI->suggestion_data['budget_plan']['items']))
                <div style="margin-bottom:16px;">
                    <div style="font-size:14px;font-weight:700;color:#c7d2fe;margin-bottom:10px;">
                        📋 বিভাগ অনুযায়ী মাসিক বাজেট পরিকল্পনা
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                        @foreach($latestAI->suggestion_data['budget_plan']['items'] as $bItem)
                            <div style="background:rgba(255,255,255,0.08);border-radius:8px;padding:10px 12px;display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-size:12px;color:#e0e7ff;">{{ $bItem['label'] }}</span>
                                <span style="font-size:13px;font-weight:700;color:{{ $bItem['status'] === 'over' ? '#fca5a5' : ($bItem['status'] === 'ok' ? '#86efac' : '#e0e7ff') }}">
                                    {{ $user->currency }}{{ number_format($bItem['recommended'], 0) }}
                                </span>
                            </div>
                        @endforeach
                        {{-- Savings row --}}
                        @if(!empty($latestAI->suggestion_data['budget_plan']['savings']))
                            <div style="background:rgba(16,185,129,0.2);border-radius:8px;padding:10px 12px;display:flex;justify-content:space-between;align-items:center;grid-column:span 2;">
                                <span style="font-size:12px;color:#86efac;font-weight:600;">💰 সঞ্চয় ({{ $latestAI->suggestion_data['budget_plan']['savings']['percentage'] }}%)</span>
                                <span style="font-size:14px;font-weight:800;color:#86efac;">
                                    {{ $user->currency }}{{ number_format($latestAI->suggestion_data['budget_plan']['savings']['recommended'], 0) }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div style="font-size:11px;color:#818cf8;margin-top:8px;line-height:1.5;">
                        {{ $latestAI->suggestion_data['budget_plan']['rule_explanation'] ?? '' }}
                    </div>
                </div>
                @endif

                @foreach(($latestAI->tips ?? []) as $tip)
                    <div class="dash-ai-tip">💡 {{ $tip }}</div>
                @endforeach

                <div class="dash-ai-time">
                    <i class="far fa-clock"></i>
                    সর্বশেষ আপডেট: {{ $latestAI->generated_at?->diffForHumans() ?? 'এইমাত্র' }}
                </div>
            @else
                <div class="dash-ai-limit-label">এখনো কোনো পরামর্শ তৈরি হয়নি</div>
                <div class="dash-ai-summary">
                    লেনদেন যোগ করুন এবং "এআই রিফ্রেশ" বাটনে ক্লিক করুন — ব্যক্তিগতকৃত আর্থিক পরামর্শ পেতে।
                </div>
                <button onclick="generateAI()" class="dash-btn-glass" style="margin-top:8px;background:rgba(255,255,255,0.18);color:white;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;border:1px solid rgba(255,255,255,0.25);display:inline-flex;align-items:center;gap:8px;">
                    <i class="fas fa-robot"></i> এখনই তৈরি করুন
                </button>
            @endif
        </div>
    </div>

    {{-- RIGHT: FinScore Ring --}}
    <div class="dash-finscore-card">
        <div class="dash-finscore-title">ফিনস্কোর™</div>

        <div class="dash-finscore-ring">
            <canvas id="fin-score-canvas" width="160" height="160"></canvas>
            <div class="dash-finscore-value">
                <div class="dash-finscore-number" id="fin-score-value">{{ $finScore }}</div>
                <div class="dash-finscore-max">/ ১০০</div>
            </div>
        </div>

        <div class="dash-finscore-status"
            style="color:{{ $finScore >= 70 ? 'var(--success)' : ($finScore >= 40 ? 'var(--warning)' : 'var(--danger)') }}">
            {{ $finScore >= 70 ? '✅ চমৎকার আর্থিক অবস্থা' : ($finScore >= 40 ? '⚠️ উন্নতি প্রয়োজন' : '❌ জটিল অবস্থা') }}
        </div>
        <div class="dash-finscore-label">আপনার আর্থিক স্বাস্থ্য স্কোর</div>
    </div>

</div>

{{-- ============================================================ --}}
{{-- 5. CHARTS SECTION                                            --}}
{{-- ============================================================ --}}
<div class="dash-charts-grid">

    {{-- LEFT: আয় বনাম খরচ Line Chart --}}
    <div class="dash-chart-card">
        <div class="dash-chart-header">
            <div class="dash-chart-title"><i class="fas fa-chart-line" style="color:var(--primary);margin-right:8px;"></i>আয় বনাম খরচ</div>
            <select id="chart-period" onchange="updateChart(this.value)" class="dash-chart-select">
                <option value="6months">গত ৬ মাস</option>
                <option value="12months">গত ১২ মাস</option>
            </select>
        </div>
        <canvas id="mainChart" height="120"></canvas>
    </div>

    {{-- RIGHT: খরচের বিশ্লেষণ Donut Chart --}}
    <div class="dash-chart-card">
        <div class="dash-chart-header">
            <div class="dash-chart-title"><i class="fas fa-chart-pie" style="color:var(--primary);margin-right:8px;"></i>খরচের বিশ্লেষণ</div>
        </div>
        <div style="display:flex;align-items:center;justify-content:center;min-height:240px;">
            <canvas id="categoryChart" height="220"></canvas>
        </div>
    </div>

</div>

{{-- ============================================================ --}}
{{-- 6. BUDGET STATUS                                             --}}
{{-- ============================================================ --}}
@if($budgets->count() > 0)
<div class="card" style="margin-bottom:24px;">
    <div class="card-title">
        <span><i class="fas fa-wallet" style="color:var(--primary);margin-right:8px;"></i>বাজেট অবস্থা</span>
        <a href="{{ route('budget.index') }}" class="btn btn-outline btn-sm">পরিচালনা</a>
    </div>
    <div class="dash-budget-grid">
        @foreach($budgets as $budget)
            @php
                $budgetColor = $budget->percentage >= 100 ? 'var(--danger)' : ($budget->percentage >= 80 ? 'var(--warning)' : 'var(--success)');
                $budgetBg = $budget->percentage >= 100 ? '#fee2e2' : ($budget->percentage >= 80 ? '#fef3c7' : '#d1fae5');
                $budgetText = $budget->percentage >= 100 ? '#991b1b' : ($budget->percentage >= 80 ? '#92400e' : '#065f46');
            @endphp
            <div class="dash-budget-item">
                <div class="dash-budget-top">
                    <span class="dash-budget-cat">{{ $catLabels[$budget->category] ?? ucfirst($budget->category) }}</span>
                    <span class="dash-budget-pct" style="background:{{ $budgetBg }};color:{{ $budgetText }};">
                        {{ $budget->percentage }}%
                    </span>
                </div>
                <div class="progress-bar" style="height:10px;border-radius:5px;">
                    <div class="progress-fill" style="width:{{ min(100, $budget->percentage) }}%;background:{{ $budgetColor }};border-radius:5px;"></div>
                </div>
                <div class="dash-budget-amounts">
                    <span>{{ $user->currency }}{{ number_format($budget->spent, 0) }} খরচ</span>
                    <span>{{ $user->currency }}{{ number_format($budget->limit_amount, 0) }} সীমা</span>
                </div>
                @if($budget->over_limit)
                    <div style="font-size:11px;color:var(--danger);font-weight:600;margin-top:6px;">
                        <i class="fas fa-exclamation-triangle"></i> সীমা ছাড়িয়েছে!
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ============================================================ --}}
{{-- 7. ANOMALY ALERTS                                            --}}
{{-- ============================================================ --}}
@if(count($anomalies) > 0)
<div class="card" style="margin-bottom:24px;">
    <div class="card-title">
        <span><i class="fas fa-exclamation-triangle" style="color:var(--warning);margin-right:8px;"></i>অসামঞ্জস্য সনাক্ত</span>
        <span class="badge badge-warning">{{ count($anomalies) }} টি</span>
    </div>
    @foreach($anomalies as $a)
        <div class="dash-anomaly-card">
            <div class="dash-anomaly-icon">📊</div>
            <div>
                <div class="dash-anomaly-msg">{{ $a['message'] }}</div>
                <div class="dash-anomaly-meta">
                    <span><i class="fas fa-calendar-day"></i> এই মাস: {{ $user->currency }}{{ number_format($a['this_month'], 0) }}</span>
                    <span><i class="fas fa-chart-bar"></i> ৩ মাসের গড়: {{ $user->currency }}{{ number_format($a['avg_3months'], 0) }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif

{{-- ============================================================ --}}
{{-- 8. RECENT TRANSACTIONS TABLE                                 --}}
{{-- ============================================================ --}}
<div class="dash-table-card">
    <div class="dash-table-header">
        <div class="dash-table-title"><i class="fas fa-exchange-alt" style="color:var(--primary);margin-right:8px;"></i>সাম্প্রতিক লেনদেন</div>
        <a href="{{ route('transactions.index') }}" class="btn btn-outline btn-sm">সব দেখুন <i class="fas fa-arrow-right" style="font-size:10px;margin-left:4px;"></i></a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>বিবরণ</th>
                    <th>বিভাগ</th>
                    <th>ধরন</th>
                    <th style="text-align:right;">পরিমাণ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $t)
                    <tr>
                        <td style="color:var(--gray);white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($t->date)->translatedFormat('d M, Y') }}
                        </td>
                        <td style="font-weight:500;">{{ $t->description }}</td>
                        <td>
                            <span style="font-size:12px;">{{ $catLabels[$t->category] ?? ucfirst($t->category) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $t->type }}">{{ $typeLabels[$t->type] ?? ucfirst($t->type) }}</span>
                        </td>
                        <td style="text-align:right;font-weight:700;color:{{ $t->type === 'income' ? 'var(--success)' : ($t->type === 'expense' ? 'var(--danger)' : 'var(--info)') }}">
                            {{ $t->type === 'income' ? '+' : '-' }}{{ $user->currency }}{{ number_format($t->amount, 0) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--gray);padding:40px 30px;">
                            <i class="fas fa-inbox" style="font-size:32px;display:block;margin-bottom:12px;color:var(--border);"></i>
                            এখনো কোনো লেনদেন নেই।
                            <a href="{{ route('transactions.create') }}" style="color:var(--primary);font-weight:600;">আপনার প্রথমটি যোগ করুন!</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ===== CHART DATA FROM BLADE =====
    const chartData = @json($chartData);
    const categoryData = @json($categoryBreakdown);

    // ===== MAIN LINE CHART =====
    let mainChart;

    function initMainChart(data) {
        const ctx = document.getElementById('mainChart').getContext('2d');
        if (mainChart) mainChart.destroy();

        const incomeGrad = ctx.createLinearGradient(0, 0, 0, 300);
        incomeGrad.addColorStop(0, 'rgba(16,185,129,0.15)');
        incomeGrad.addColorStop(1, 'rgba(16,185,129,0.01)');

        const expenseGrad = ctx.createLinearGradient(0, 0, 0, 300);
        expenseGrad.addColorStop(0, 'rgba(239,68,68,0.15)');
        expenseGrad.addColorStop(1, 'rgba(239,68,68,0.01)');

        const savingGrad = ctx.createLinearGradient(0, 0, 0, 300);
        savingGrad.addColorStop(0, 'rgba(59,130,246,0.15)');
        savingGrad.addColorStop(1, 'rgba(59,130,246,0.01)');

        mainChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'আয়',
                        data: data.income,
                        borderColor: '#10b981',
                        backgroundColor: incomeGrad,
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'খরচ',
                        data: data.expense,
                        borderColor: '#ef4444',
                        backgroundColor: expenseGrad,
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#ef4444',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'সঞ্চয়',
                        data: data.saving,
                        borderColor: '#3b82f6',
                        backgroundColor: savingGrad,
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { size: 12, family: 'Inter', weight: '500' },
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20,
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#1e293b',
                        titleFont: { size: 13, family: 'Inter' },
                        bodyFont: { size: 12, family: 'Inter' },
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(ctx) {
                                return ctx.dataset.label + ': {{ $user->currency }}' + Math.round(ctx.raw).toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9', drawBorder: false },
                        ticks: {
                            callback: v => '{{ $user->currency }}' + Math.round(v).toLocaleString(),
                            font: { size: 11, family: 'Inter' },
                            color: '#94a3b8',
                        },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 11, family: 'Inter' },
                            color: '#94a3b8',
                        },
                        border: { display: false }
                    }
                }
            }
        });
    }

    // ===== CATEGORY DONUT CHART =====
    function initCategoryChart(data) {
        const ctx = document.getElementById('categoryChart').getContext('2d');
        const labels = Object.keys(data);
        const values = Object.values(data);
        const colors = [
            '#6366f1', '#10b981', '#ef4444', '#f59e0b',
            '#3b82f6', '#8b5cf6', '#14b8a6', '#f97316',
            '#ec4899', '#06b6d4'
        ];

        if (labels.length === 0) return;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors.slice(0, labels.length),
                    borderWidth: 0,
                    hoverOffset: 8,
                    spacing: 2,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 11, family: 'Inter', weight: '500' },
                            boxWidth: 12,
                            boxHeight: 12,
                            padding: 14,
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { size: 13, family: 'Inter' },
                        bodyFont: { size: 12, family: 'Inter' },
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: ctx => `${ctx.label}: {{ $user->currency }}${Math.round(ctx.raw).toLocaleString()}`
                        }
                    }
                }
            }
        });
    }

    // ===== FIN SCORE RING (Canvas) =====
    function drawFinScoreRing(score) {
        const canvas = document.getElementById('fin-score-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const size = canvas.width;
        const center = size / 2;
        const radius = center - 14;
        const lineWidth = 12;
        const startAngle = -Math.PI / 2;
        const endAngle = startAngle + (2 * Math.PI * score / 100);

        // Determine color
        let color;
        if (score >= 70) color = '#10b981';
        else if (score >= 40) color = '#f59e0b';
        else color = '#ef4444';

        ctx.clearRect(0, 0, size, size);

        // Background ring
        ctx.beginPath();
        ctx.arc(center, center, radius, 0, 2 * Math.PI);
        ctx.strokeStyle = '#f1f5f9';
        ctx.lineWidth = lineWidth;
        ctx.lineCap = 'round';
        ctx.stroke();

        // Score ring
        if (score > 0) {
            ctx.beginPath();
            ctx.arc(center, center, radius, startAngle, endAngle);
            ctx.strokeStyle = color;
            ctx.lineWidth = lineWidth;
            ctx.lineCap = 'round';
            ctx.stroke();
        }

        // Glow effect
        if (score > 0) {
            ctx.beginPath();
            ctx.arc(center, center, radius, startAngle, endAngle);
            ctx.strokeStyle = color;
            ctx.lineWidth = lineWidth + 6;
            ctx.lineCap = 'round';
            ctx.globalAlpha = 0.15;
            ctx.stroke();
            ctx.globalAlpha = 1;
        }
    }

    // ===== PERIOD SWITCHER =====
    async function switchPeriod(period) {
        document.querySelectorAll('.dash-period-pill').forEach(btn => {
            btn.classList.remove('active');
        });
        document.getElementById(`period-btn-${period}`).classList.add('active');

        try {
            const res = await apiCall(`/transactions/summary/${period}`);
            if (res) {
                const currency = '{{ $user->currency }}';
                document.getElementById('stat-income').textContent = currency + Math.round(res.income).toLocaleString('en-US');
                document.getElementById('stat-expense').textContent = currency + Math.round(res.expense).toLocaleString('en-US');
                document.getElementById('stat-saving').textContent = currency + Math.round(res.saving).toLocaleString('en-US');
                document.getElementById('stat-balance').textContent = currency + Math.round(res.balance).toLocaleString('en-US');
            }
        } catch (e) {
            console.error(e);
        }
    }

    // ===== UPDATE CHART =====
    async function updateChart(type) {
        try {
            const res = await apiCall(`/dashboard/chart-data?type=${type}`);
            if (res.data) initMainChart(res.data);
        } catch (e) {
            console.error(e);
        }
    }

    // ===== GENERATE AI =====
    async function generateAI() {
        const btn = document.getElementById('ai-generate-btn');
        const heroBtn = document.getElementById('ai-generate-btn-hero');
        if (btn) {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> বিশ্লেষণ হচ্ছে...';
            btn.disabled = true;
        }
        if (heroBtn) {
            heroBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> বিশ্লেষণ হচ্ছে...';
            heroBtn.disabled = true;
        }

        try {
            const res = await apiCall('/ai/generate', 'POST');
            showToast(res.message || 'এআই বিশ্লেষণ শুরু হয়েছে!', 'success');

            setTimeout(async () => {
                try {
                    const suggestion = await apiCall('/ai/suggestions');
                    if (suggestion && suggestion.success && suggestion.data) {
                        showToast('এআই বিশ্লেষণ সম্পন্ন! পৃষ্ঠা রিফ্রেশ হচ্ছে...', 'success');
                        setTimeout(() => window.location.reload(), 1000);
                    }
                } catch (pollErr) {
                    console.log('Polling for AI result...', pollErr);
                }
            }, 2000);
        } catch (e) {
            showToast('এআই তৈরি ব্যর্থ হয়েছে। আবার চেষ্টা করুন।', 'danger');
        }

        setTimeout(() => {
            if (btn) {
                btn.innerHTML = '<i class="fas fa-robot"></i> এআই রিফ্রেশ';
                btn.disabled = false;
            }
            if (heroBtn) {
                heroBtn.innerHTML = '<i class="fas fa-robot"></i> এআই রিফ্রেশ';
                heroBtn.disabled = false;
            }
        }, 5000);
    }

    // ===== INIT =====
    document.addEventListener('DOMContentLoaded', () => {
        initMainChart(chartData);
        initCategoryChart(categoryData);
        drawFinScoreRing({{ $finScore }});
    });
</script>
@endpush
