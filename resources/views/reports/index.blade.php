@extends('layouts.app')
@section('title','রিপোর্ট')
@section('page-title','আর্থিক রিপোর্ট')

@section('topbar-actions')
<a href="{{ route('reports.export.pdf', 'monthly') }}"
    class="btn btn-danger btn-sm">
    <i class="fas fa-file-pdf"></i> পিডিএফ রপ্তানি
</a>
@endsection

@section('content')

{{-- MONTHLY REPORT --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
    <div class="card">
        <div class="card-title">📅 এই মাস — {{ $monthlyReport['label'] }}</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
            <div style="padding:14px;background:#d1fae5;border-radius:10px;text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#065f46;">
                    ${{ number_format($monthlyReport['total_income'],0) }}</div>
                <div style="font-size:11px;color:#065f46;font-weight:600;">মোট আয়</div>
            </div>
            <div style="padding:14px;background:#fee2e2;border-radius:10px;text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#991b1b;">
                    ${{ number_format($monthlyReport['total_expense'],0) }}</div>
                <div style="font-size:11px;color:#991b1b;font-weight:600;">মোট খরচ</div>
            </div>
            <div style="padding:14px;background:#dbeafe;border-radius:10px;text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#1e40af;">
                    ${{ number_format($monthlyReport['total_saving'],0) }}</div>
                <div style="font-size:11px;color:#1e40af;font-weight:600;">মোট সঞ্চয়</div>
            </div>
            <div
                style="padding:14px;background:{{ $monthlyReport['net_balance'] >= 0 ? '#d1fae5' : '#fee2e2' }};border-radius:10px;text-align:center;">
                <div
                    style="font-size:22px;font-weight:800;color:{{ $monthlyReport['net_balance'] >= 0 ? '#065f46' : '#991b1b' }};">
                    ${{ number_format(abs($monthlyReport['net_balance']),0) }}
                </div>
                <div
                    style="font-size:11px;font-weight:600;color:{{ $monthlyReport['net_balance'] >= 0 ? '#065f46' : '#991b1b' }};">
                    নিট
                    {{ $monthlyReport['net_balance'] >= 0 ? 'উদ্বৃত্ত' : 'ঘাটতি' }}
                </div>
            </div>
        </div>
        <div
            style="padding:12px;background:var(--light);border-radius:10px;display:flex;justify-content:space-between;">
            <span style="font-size:13px;">সঞ্চয় হার:</span>
            <span
                style="font-weight:700;color:{{ $monthlyReport['savings_rate'] >= 20 ? 'var(--success)' : 'var(--warning)' }}">{{ $monthlyReport['savings_rate'] }}%</span>
        </div>
        <div
            style="padding:12px;background:var(--light);border-radius:10px;display:flex;justify-content:space-between;margin-top:8px;">
            <span style="font-size:13px;">দৈনিক গড় ব্যয়:</span>
            <span
                style="font-weight:700;">${{ number_format($monthlyReport['daily_avg_spend'],0) }}</span>
        </div>
    </div>

    {{-- ANNUAL REPORT --}}
    <div class="card">
        <div class="card-title">📆 {{ $annualReport['label'] }} সারসংক্ষেপ</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
            <div style="padding:14px;background:#d1fae5;border-radius:10px;text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#065f46;">
                    ${{ number_format($annualReport['total_income'],0) }}</div>
                <div style="font-size:11px;color:#065f46;font-weight:600;">বার্ষিক আয়</div>
            </div>
            <div style="padding:14px;background:#fee2e2;border-radius:10px;text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#991b1b;">
                    ${{ number_format($annualReport['total_expense'],0) }}</div>
                <div style="font-size:11px;color:#991b1b;font-weight:600;">বার্ষিক খরচ</div>
            </div>
            <div style="padding:14px;background:#dbeafe;border-radius:10px;text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#1e40af;">
                    ${{ number_format($annualReport['total_saving'],0) }}</div>
                <div style="font-size:11px;color:#1e40af;font-weight:600;">বার্ষিক সঞ্চয়</div>
            </div>
            <div style="padding:14px;background:var(--light);border-radius:10px;text-align:center;">
                <div style="font-size:22px;font-weight:800;color:var(--dark);">
                    ${{ number_format($annualReport['monthly_avg'],0) }}</div>
                <div style="font-size:11px;font-weight:600;color:var(--gray);">মাসিক গড় ব্যয়</div>
            </div>
        </div>
        <div
            style="padding:12px;background:var(--light);border-radius:10px;display:flex;justify-content:space-between;">
            <span style="font-size:13px;">বার্ষিক সঞ্চয় হার:</span>
            <span
                style="font-weight:700;color:{{ $annualReport['savings_rate'] >= 20 ? 'var(--success)' : 'var(--warning)' }}">{{ $annualReport['savings_rate'] }}%</span>
        </div>
    </div>
</div>

{{-- EXPENSE BREAKDOWN --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
    <div class="card">
        <div class="card-title">🏷️ খরচের বিভাগ বিশ্লেষণ</div>
        @forelse($monthlyReport['category_breakdown'] as $cat => $amount)
            <div
                style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                @php $catLabels = $catLabels ?? array_merge(\App\Models\Transaction::expenseCategories(), \App\Models\Transaction::incomeCategories()); @endphp
                <span style="font-size:13px;font-weight:500;">{{ $catLabels[$cat] ?? ucfirst($cat) }}</span>
                <div style="text-align:right;">
                    <span style="font-weight:700;color:var(--danger)">${{ number_format($amount,0) }}</span>
                    @if($monthlyReport['total_expense'] > 0)
                        <span
                            style="font-size:11px;color:var(--gray);display:block;">{{ round(($amount/$monthlyReport['total_expense'])*100,1) }}%</span>
                    @endif
                </div>
            </div>
        @empty
            <div style="text-align:center;color:var(--gray);padding:20px;">এই মাসে কোনো খরচের তথ্য নেই।</div>
        @endforelse
    </div>

    {{-- FORECAST --}}
    <div class="card">
        <div class="card-title">🔮 ৩ মাসের খরচ পূর্বাভাস</div>
        @foreach($forecast as $f)
            <div
                style="padding:16px;border:1px solid var(--border);border-radius:12px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <div style="font-size:14px;font-weight:700;">{{ $f['month'] }}</div>
                    <div style="font-size:12px;color:var(--gray);">পূর্বাভাসিত খরচ</div>
                </div>
                <div style="font-size:20px;font-weight:800;color:var(--primary);">
                    ${{ number_format($f['predicted_expense'],0) }}</div>
            </div>
        @endforeach
        <div style="padding:12px;background:#fef3c7;border-radius:10px;font-size:12px;color:#92400e;margin-top:8px;">
            ⚠️ পূর্বাভাস আপনার গত ৬ মাসের ব্যয়ের প্রবণতার উপর ভিত্তি করে লিনিয়ার রিগ্রেশন ব্যবহার করে করা হয়েছে।
        </div>
    </div>
</div>

@endsection
