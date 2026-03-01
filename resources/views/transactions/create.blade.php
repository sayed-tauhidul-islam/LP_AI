@extends('layouts.app')
@section('title','লেনদেন যোগ করুন')
@section('page-title','লেনদেন যোগ করুন')

@section('topbar-actions')
<a href="{{ route('transactions.index') }}" class="btn btn-outline btn-sm">
    <i class="fas fa-arrow-left"></i> পিছনে
</a>
@endsection

@section('content')
<div style="max-width:640px;">
    <div class="card">
        <div class="card-title">নতুন লেনদেন</div>

        {{-- TYPE SELECTOR --}}
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:24px;" id="type-selector">
            @foreach(['income'=>['💰','#10b981'],'expense'=>['💸','#ef4444'],'saving'=>['🏦','#3b82f6']] as $type=>[$icon,$color])
                <button type="button" onclick="selectType('{{ $type }}')" id="type-btn-{{ $type }}"
                    style="padding:14px;border-radius:12px;border:2px solid {{ $type === 'income' ? $color : '#e2e8f0' }};background:{{ $type === 'income' ? $color.'15' : 'white' }};cursor:pointer;font-family:Inter,sans-serif;font-size:13px;font-weight:700;color:{{ $type === 'income' ? $color : 'var(--gray)' }};transition:all 0.2s;">
                    <div style="font-size:22px;margin-bottom:4px;">{{ $icon }}</div>
                    @php $typeLabels = ['income'=>'আয়','expense'=>'খরচ','saving'=>'সঞ্চয়']; @endphp
                    {{ $typeLabels[$type] ?? ucfirst($type) }}
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('transactions.store') }}" id="transaction-form">
            @csrf
            <input type="hidden" name="type" id="type-input" value="income">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">বিভাগ</label>
                    <select name="category" class="form-control" id="category-select" required>
                        <option value="">বিভাগ নির্বাচন করুন</option>
                        <optgroup label="আয়" id="income-categories">
                            @foreach($incomeCategories as $key=>$label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="খরচ" id="expense-categories" style="display:none">
                            @foreach($expenseCategories as $key=>$label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">পরিমাণ</label>
                    <input type="number" name="amount" class="form-control" placeholder="0.00" step="0.01" min="0.01"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">বিবরণ</label>
                <input type="text" name="description" class="form-control" placeholder="এটি কিসের জন্য ছিল?" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">তারিখ</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}"
                        required>
                </div>
                <div class="form-group">
                    <label class="form-label">সময়কাল</label>
                    <select name="period" class="form-control" required>
                        <option value="daily">দৈনিক</option>
                        <option value="weekly">সাপ্তাহিক</option>
                        <option value="monthly" selected>মাসিক</option>
                        <option value="annual">বার্ষিক</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">পেমেন্ট পদ্ধতি</label>
                    <select name="payment_method" class="form-control">
                        <option value="cash">💵 নগদ</option>
                        <option value="card">💳 কার্ড</option>
                        <option value="bank">🏦 ব্যাংক ট্রান্সফার</option>
                        <option value="mobile">📱 মোবাইল ব্যাংকিং</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ট্যাগ (কমা দিয়ে আলাদা)</label>
                    <input type="text" name="tags" class="form-control" placeholder="খাবার, মুদিখানা, সাপ্তাহিক">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">নোট (ঐচ্ছিক)</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="অতিরিক্ত নোট..."></textarea>
            </div>

            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
                <input type="checkbox" name="is_recurring" id="is_recurring" value="1">
                <label for="is_recurring" style="font-size:13px;cursor:pointer;font-weight:500;">এটি একটি পুনরাবৃত্তি লেনদেন</label>
            </div>

            <div id="recurring-options" style="display:none;margin-bottom:18px;">
                <label class="form-label">প্রতি পুনরাবৃত্তি</label>
                <select name="recurring_interval" class="form-control">
                    <option value="daily">দৈনিক</option>
                    <option value="weekly">সাপ্তাহিক</option>
                    <option value="monthly">মাসিক</option>
                </select>
            </div>

            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">
                    <i class="fas fa-plus"></i> লেনদেন যোগ করুন
                </button>
                <a href="{{ route('transactions.index') }}" class="btn btn-outline">বাতিল</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        const typeColors = {
            income: '#10b981',
            expense: '#ef4444',
            saving: '#3b82f6'
        };

        function selectType(type) {
            document.getElementById('type-input').value = type;

            // Update button styles
            ['income', 'expense', 'saving'].forEach(t => {
                const btn = document.getElementById(`type-btn-${t}`);
                btn.style.borderColor = t === type ? typeColors[t] : '#e2e8f0';
                btn.style.background = t === type ? typeColors[t] + '15' : 'white';
                btn.style.color = t === type ? typeColors[t] : 'var(--gray)';
            });

            // Toggle category options
            const incomeGrp = document.getElementById('income-categories');
            const expenseGrp = document.getElementById('expense-categories');
            if (type === 'income') {
                incomeGrp.style.display = '';
                expenseGrp.style.display = 'none';
            } else {
                incomeGrp.style.display = 'none';
                expenseGrp.style.display = '';
            }
            document.getElementById('category-select').value = '';
        }

        document.getElementById('is_recurring').addEventListener('change', function () {
            document.getElementById('recurring-options').style.display = this.checked ? 'block' : 'none';
        });

    </script>
@endpush
