<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ড্যাশবোর্ড') — LP_AI</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #e0e7ff;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --dark: #1e293b;
            --gray: #64748b;
            --light: #f8fafc;
            --border: #e2e8f0;
            --card-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 4px 12px rgba(0, 0, 0, 0.04);
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: var(--dark);
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-width);
            background: #0f172a;
            color: #cbd5e1;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            padding: 24px 20px;
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .sidebar-logo .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: #f1f5f9;
            letter-spacing: -0.5px;
        }

        .sidebar-logo .logo-text span {
            color: var(--primary);
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 0;
            overflow-y: auto;
        }

        .nav-section-title {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #475569;
            padding: 12px 20px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 0;
            transition: all 0.2s;
            position: relative;
            margin: 1px 0;
        }

        .nav-item:hover {
            background: #1e293b;
            color: #e2e8f0;
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1));
            color: #818cf8;
            border-left: 3px solid var(--primary);
        }

        .nav-item i {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid #1e293b;
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: #1e293b;
            border-radius: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 14px;
        }

        .user-info {
            flex: 1;
            min-width: 0;
        }

        .user-info .name {
            font-size: 13px;
            font-weight: 600;
            color: #e2e8f0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-info .email {
            font-size: 11px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOP BAR ===== */
        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
        }

        .topbar-subtitle {
            font-size: 12px;
            color: var(--gray);
            margin-top: 1px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-outline {
            background: white;
            color: var(--dark);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: var(--light);
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content {
            padding: 28px;
            flex: 1;
        }

        /* ===== CARDS ===== */
        .card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border);
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* ===== STAT CARDS ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            border-radius: 0 0 0 80px;
            opacity: 0.08;
        }

        .stat-card.income::before {
            background: var(--success);
        }

        .stat-card.expense::before {
            background: var(--danger);
        }

        .stat-card.saving::before {
            background: var(--info);
        }

        .stat-card.balance::before {
            background: var(--primary);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }

        .stat-card.income .stat-icon {
            background: #d1fae5;
            color: var(--success);
        }

        .stat-card.expense .stat-icon {
            background: #fee2e2;
            color: var(--danger);
        }

        .stat-card.saving .stat-icon {
            background: #dbeafe;
            color: var(--info);
        }

        .stat-card.balance .stat-icon {
            background: var(--primary-light);
            color: var(--primary);
        }

        .stat-label {
            font-size: 12px;
            color: var(--gray);
            font-weight: 500;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-sub {
            font-size: 12px;
            color: var(--gray);
            margin-top: 6px;
        }

        .stat-sub .up {
            color: var(--success);
        }

        .stat-sub .down {
            color: var(--danger);
        }

        /* ===== CHARTS ===== */
        .chart-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        /* ===== TABLES ===== */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            font-size: 11px;
            font-weight: 700;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            border-bottom: 2px solid var(--border);
            text-align: left;
        }

        td {
            padding: 13px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: var(--dark);
            vertical-align: middle;
        }

        tr:hover td {
            background: #f8fafc;
        }

        /* ===== BADGES ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-income {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-expense {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-saving {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid var(--danger);
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid var(--warning);
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid var(--info);
        }

        /* ===== FORMS ===== */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            background: white;
            transition: border-color 0.2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 4px;
        }

        /* ===== FIN SCORE RING ===== */
        .fin-score-container {
            text-align: center;
            padding: 20px;
        }

        .fin-score-ring {
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto 14px;
        }

        /* ===== PROGRESS BAR ===== */
        .progress-bar {
            background: #f1f5f9;
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1s ease;
        }

        /* ===== AI SUGGESTION CARD ===== */
        .ai-card {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            color: white;
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .ai-card::before {
            content: '🤖';
            position: absolute;
            top: -10px;
            right: -10px;
            font-size: 80px;
            opacity: 0.1;
        }

        .ai-card .ai-title {
            font-size: 14px;
            font-weight: 500;
            color: #a5b4fc;
            margin-bottom: 8px;
        }

        .ai-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .ai-tip {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 8px;
            backdrop-filter: blur(4px);
        }

        .ai-tip::before {
            content: '💡 ';
        }

        /* ===== MEAL PLAN ===== */
        .meal-card {
            background: white;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--border);
        }

        .meal-card .meal-time {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 6px;
        }

        .meal-card .meal-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .meal-card .meal-meta {
            font-size: 12px;
            color: var(--gray);
        }

        .meal-card .meal-cost {
            font-weight: 700;
            color: var(--success);
        }

        /* ===== ANOMALY ===== */
        .anomaly-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            background: #fff7ed;
            border-radius: 10px;
            border-left: 4px solid var(--warning);
            margin-bottom: 8px;
        }

        .anomaly-item .anomaly-icon {
            font-size: 20px;
        }

        .anomaly-item .anomaly-msg {
            font-size: 13px;
            color: #92400e;
            font-weight: 500;
        }

        /* ===== TOAST NOTIFICATION ===== */
        #toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .toast {
            background: white;
            border-radius: 12px;
            padding: 14px 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
            border-left: 4px solid var(--success);
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideUp 0.3s ease;
            max-width: 320px;
        }

        @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .chart-grid {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .stat-grid {
            grid-template-columns: 1fr 1fr;
        }
        }

    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">💰</div>
            <div class="logo-text">LP<span>_AI</span></div>
        </div>

        <div class="sidebar-nav">
            <div class="nav-section-title">মূল</div>
            <a href="{{ route('dashboard') }}"
                class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> ড্যাশবোর্ড
            </a>

            <div class="nav-section-title">অর্থ</div>
            <a href="{{ route('transactions.index') }}"
                class="nav-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i> লেনদেন
            </a>
            <a href="{{ route('budget.index') }}"
                class="nav-item {{ request()->routeIs('budget.*') ? 'active' : '' }}">
                <i class="fas fa-wallet"></i> বাজেট
            </a>
            <a href="{{ route('reports.index') }}"
                class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="fas fa-file-chart-line"></i> রিপোর্ট
            </a>

            <div class="nav-section-title">স্বাস্থ্য ও এআই</div>
            <a href="{{ route('health.index') }}"
                class="nav-item {{ request()->routeIs('health.*') ? 'active' : '' }}">
                <i class="fas fa-heartbeat"></i> স্বাস্থ্য প্রোফাইল
            </a>
            <a href="{{ route('ai.index') }}"
                class="nav-item {{ request()->routeIs('ai.*') ? 'active' : '' }}">
                <i class="fas fa-robot"></i> এআই উপদেষ্টা
                <span class="nav-badge">AI</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="email">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit"
                        style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:14px;" title="লগআউট">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOP BAR -->
        <div class="topbar">
            <div>
                <div class="topbar-title">@yield('page-title', 'ড্যাশবোর্ড')</div>
                <div class="topbar-subtitle">{{ now()->translatedFormat('l, F j Y') }}</div>
            </div>
            <div class="topbar-actions">
                @yield('topbar-actions')
                <!-- Realtime AI Status -->
                <div id="ai-status" style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--gray);">
                    <span id="ai-dot"
                        style="width:8px;height:8px;border-radius:50%;background:var(--success);display:inline-block;"></span>
                    এআই সক্রিয়
                </div>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i>
                    {{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info"><i class="fas fa-info-circle"></i> {{ session('info') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i>
                    {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div id="toast-container"></div>

    <!-- PUSHER REAL-TIME -->
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.0/dist/echo.iife.js"></script>

    <script>
        // ===== GLOBAL SETUP =====
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
        const USER_ID = '{{ auth()->id() }}';

        // Axios-like fetch wrapper
        async function apiCall(url, method = 'GET', data = null) {
            const options = {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                }
            };
            if (data) options.body = JSON.stringify(data);
            const res = await fetch(url, options);
            return res.json();
        }

        // Toast notifications
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.style.borderLeftColor = type === 'success' ? 'var(--success)' : type === 'warning' ?
                'var(--warning)' : 'var(--danger)';
            toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'times-circle'}"
           style="color: ${type === 'success' ? 'var(--success)' : type === 'warning' ? 'var(--warning)' : 'var(--danger)'}"></i>
        ${message}
    `;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 5000);
        }

        // ===== PUSHER REAL-TIME SETUP =====
        try {
            const pusherKey = '{{ env("PUSHER_APP_KEY") }}';
            if (pusherKey && pusherKey !== 'your_pusher_app_key' && pusherKey.length > 5) {
                window.Echo = new Echo({
                    broadcaster: 'pusher',
                    key: pusherKey,
                    cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
                    forceTLS: true,
                    authEndpoint: '/broadcasting/auth',
                    auth: {
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        }
                    }
                });

                // Listen for AI suggestions on private channel
                Echo.private(`user.${USER_ID}`)
                    .listen('.ai.suggestion.ready', (data) => {
                        showToast('🤖 এআই আপনার আর্থিক পরামর্শ আপডেট করেছে!', 'success');

                        // Update FinScore if element exists
                        const finScoreEl = document.getElementById('fin-score-value');
                        if (finScoreEl && data.fin_score !== undefined) {
                            finScoreEl.textContent = data.fin_score;
                            animateFinScore(data.fin_score);
                        }

                        // Update daily limit if element exists
                        const dailyLimitEl = document.getElementById('ai-daily-limit');
                        if (dailyLimitEl && data.daily_limit) {
                            dailyLimitEl.textContent = Math.round(parseFloat(data.daily_limit));
                        }

                        // Update anomaly badge
                        if (data.anomalies && data.anomalies.length > 0) {
                            showToast(`⚠️ ${data.anomalies.length} টি ব্যয় অসামঞ্জস্য সনাক্ত হয়েছে!`, 'warning');
                        }
                    });
            } else {
                console.log('Pusher কনফিগার করা হয়নি — রিয়েল-টাইম আপডেট নিষ্ক্রিয়। পোলিং ব্যবহার করা হচ্ছে।');
            }
        } catch (echoErr) {
            console.warn('Echo/Pusher init skipped:', echoErr.message);
        }

        // Animate FinScore ring
        function animateFinScore(score) {
            const canvas = document.getElementById('fin-score-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const W = canvas.width,
                H = canvas.height;
            const cx = W / 2,
                cy = H / 2,
                radius = W / 2 - 12;

            let current = 0;
            const target = score;
            const interval = setInterval(() => {
                ctx.clearRect(0, 0, W, H);
                // Background ring
                ctx.beginPath();
                ctx.arc(cx, cy, radius, 0, 2 * Math.PI);
                ctx.strokeStyle = '#e2e8f0';
                ctx.lineWidth = 12;
                ctx.stroke();
                // Score arc
                const color = current >= 70 ? '#10b981' : current >= 40 ? '#f59e0b' : '#ef4444';
                ctx.beginPath();
                ctx.arc(cx, cy, radius, -Math.PI / 2, -Math.PI / 2 + (2 * Math.PI * current / 100));
                ctx.strokeStyle = color;
                ctx.lineWidth = 12;
                ctx.lineCap = 'round';
                ctx.stroke();

                current = Math.min(current + 2, target);
                if (current >= target) clearInterval(interval);
            }, 20);
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Animate FinScore on load
            const finScoreEl = document.getElementById('fin-score-value');
            if (finScoreEl) animateFinScore(parseInt(finScoreEl.textContent) || 0);

            // Auto-dismiss alerts
            setTimeout(() => {
                document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');
            }, 5000);
        });

    </script>

    @stack('scripts')
</body>

</html>
