@extends('layouts.app')
@section('title','লেনদেন সম্পাদনা')
@section('page-title','লেনদেন সম্পাদনা')

@section('topbar-actions')
<a href="{{ route('transactions.index') }}" class="btn btn-outline btn-sm">
    <i class="fas fa-arrow-left"></i> পিছনে
</a>
@endsection

@section('content')
<div style="max-width:640px;">
    <div class="card">
        <div class="card-title">লেনদেন সম্পাদনা</div>

        {{-- TYPE SELECTOR --}}
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:24px;" id="type-selector">
            @foreach(['income'=>['💰','#10b981'],'expense'=>['💸','#ef4444'],'saving'=>['🏦','#3b82f6']] as $type=>[$icon,$color])
                <button type="button" onclick="selectType('{{ $type }}')" id="type-btn-{{ $type }}"
                    style="padding:14px;border-radius:12px;border:2px solid {{ $transaction->type === $type ? $color : '#e2e8f0' }};background:{{ $transaction->type === $type ? $color.'15' : 'white' }};cursor:pointer;font-family:Inter,sans-serif;font-size:13px;font-weight:700;color:{{ $transaction->type === $type ? $color : 'var(--gray)' }};transition:all 0.2s;">
                    <div style="font-size:22px;margin-bottom:4px;">{{ $icon }}</div>
                    @php $typeLabels = ['income'=>'আয়','expense'=>'খরচ','saving'=>'সঞ্চয়']; @endphp
                    {{ $typeLabels[$type] ?? ucfirst($type) }}
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('transactions.update', $transaction->_id) }}"
            id="transaction-form">
            @csrf
            @method('PUT')
            <input type="hidden" name="type" id="type-input" value="{{ $transaction->type }}">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">বিভাগ</label>
                    <select name="category" class="form-control" id="category-select" required>
                        <option value="">বিভাগ নির্বাচন করুন</option>
                        <optgroup label="আয়" id="income-categories"
                            style="{{ $transaction->type !== 'income' ? 'display:none' : '' }}">
                            @foreach($incomeCategories as $key=>$label)
                                <option value="{{ $key }}"
                                    {{ $transaction->category === $key ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="খরচ" id="expense-categories"
                            style="{{ $transaction->type === 'income' ? 'display:none' : '' }}">
                            @foreach($expenseCategories as $key=>$label)
                                <option value="{{ $key }}"
                                    {{ $transaction->category === $key ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">পরিমাণ</label>
                    <input type="number" name="amount" class="form-control" value="{{ $transaction->amount }}"
                        step="0.01" min="0.01" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">বিবরণ</label>
                <input type="text" name="description" class="form-control" value="{{ $transaction->description }}"
                    required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">তারিখ</label>
                    <input type="date" name="date" class="form-control"
                        value="{{ \Carbon\Carbon::parse($transaction->date)->format('Y-m-d') }}"
                        required>
                </div>
                <div class="form-group">
                    <label class="form-label">সময়কাল</label>
                    <select name="period" class="form-control" required>
                        <option value="daily"
                            {{ $transaction->period === 'daily' ? 'selected' : '' }}>
                            দৈনিক</option>
                        <option value="weekly"
                            {{ $transaction->period === 'weekly' ? 'selected' : '' }}>
                            সাপ্তাহিক</option>
                        <option value="monthly"
                            {{ $transaction->period === 'monthly' ? 'selected' : '' }}>
                            মাসিক</option>
                        <option value="annual"
                            {{ $transaction->period === 'annual' ? 'selected' : '' }}>
                            বার্ষিক</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">পেমেন্ট পদ্ধতি</label>
                    <select name="payment_method" class="form-control">
                        <option value="cash"
                            {{ $transaction->payment_method === 'cash' ? 'selected' : '' }}>
                            💵 নগদ</option>
                        <option value="card"
                            {{ $transaction->payment_method === 'card' ? 'selected' : '' }}>
                            💳 কার্ড</option>
                        <option value="bank"
                            {{ $transaction->payment_method === 'bank' ? 'selected' : '' }}>
                            🏦 ব্যাংক ট্রান্সফার</option>
                        <option value="mobile"
                            {{ $transaction->payment_method === 'mobile' ? 'selected' : '' }}>
                            📱 মোবাইল ব্যাংকিং</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ট্যাগ (কমা দিয়ে আলাদা)</label>
                    <input type="text" name="tags" class="form-control"
                        value="{{ is_array($transaction->tags) ? implode(', ', $transaction->tags) : $transaction->tags }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">নোট (ঐচ্ছিক)</label>
                <textarea name="notes" class="form-control" rows="2">{{ $transaction->notes }}</textarea>
            </div>

            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
                <input type="checkbox" name="is_recurring" id="is_recurring" value="1"
                    {{ $transaction->is_recurring ? 'checked' : '' }}>
                <label for="is_recurring" style="font-size:13px;cursor:pointer;font-weight:500;">এটি একটি পুনরাবৃত্তি লেনদেন</label>
            </div>

            <div id="recurring-options"
                style="display:{{ $transaction->is_recurring ? 'block' : 'none' }};margin-bottom:18px;">
                <label class="form-label">প্রতি পুনরাবৃত্তি</label>
                <select name="recurring_interval" class="form-control">
                    <option value="daily"
                        {{ $transaction->recurring_interval === 'daily' ? 'selected' : '' }}>
                        দৈনিক</option>
                    <option value="weekly"
                        {{ $transaction->recurring_interval === 'weekly' ? 'selected' : '' }}>
                        সাপ্তাহিক</option>
                    <option value="monthly"
                        {{ $transaction->recurring_interval === 'monthly' ? 'selected' : '' }}>
                        মাসিক</option>
                </select>
            </div>

            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">
                    <i class="fas fa-save"></i> লেনদেন আপডেট করুন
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

            ['income', 'expense', 'saving'].forEach(t => {
                const btn = document.getElementById(`type-btn-${t}`);
                btn.style.borderColor = t === type ? typeColors[t] : '#e2e8f0';
                btn.style.background = t === type ? typeColors[t] + '15' : 'white';
                btn.style.color = t === type ? typeColors[t] : 'var(--gray)';
            });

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
