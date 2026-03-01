@extends('layouts.app')
@section('title','স্বাস্থ্য প্রোফাইল')
@section('page-title','স্বাস্থ্য প্রোফাইল')

@section('content')

@php
    $prefLabels = [
        'vegetarian' => 'নিরামিষ',
        'vegan' => 'ভেগান',
        'halal' => 'হালাল',
        'kosher' => 'কোশের',
        'gluten_free' => 'গ্লুটেন মুক্ত',
        'dairy_free' => 'দুগ্ধ মুক্ত',
        'low_carb' => 'কম কার্ব',
        'keto' => 'কিটো',
    ];
    $condLabels = [
        'diabetes' => 'ডায়াবেটিস',
        'hypertension' => 'উচ্চ রক্তচাপ',
        'heart_disease' => 'হৃদরোগ',
        'obesity' => 'স্থূলতা',
        'anemia' => 'রক্তস্বল্পতা',
        'none' => 'কিছু নেই',
    ];
    $goalLabels = [
        'lose_weight' => 'ওজন কমানো',
        'gain_muscle' => 'পেশী বৃদ্ধি',
        'maintain_weight' => 'ওজন বজায় রাখা',
        'improve_energy' => 'শক্তি বৃদ্ধি',
        'better_sleep' => 'ভালো ঘুম',
        'reduce_stress' => 'মানসিক চাপ কমানো',
    ];
    $bmiLabels = [
        'Underweight' => 'কম ওজন',
        'Normal' => 'স্বাভাবিক',
        'Overweight' => 'অতিরিক্ত ওজন',
        'Obese' => 'স্থূল',
    ];
@endphp

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

    {{-- FORM --}}
    <div class="card">
        <div class="card-title">
            <span>💚 আপনার স্বাস্থ্য তথ্য</span>
            @if($health)
                <span class="badge badge-success">প্রোফাইল সক্রিয়</span>
            @endif
        </div>

        <form method="POST"
            action="{{ $health ? route('health.update') : route('health.store') }}">
            @csrf
            @if($health) @method('PUT') @endif

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">বয়স</label>
                        <input type="number" name="age" class="form-control"
                            value="{{ $health->age ?? auth()->user()->age }}" min="13" max="120" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">লিঙ্গ</label>
                        <select name="gender" class="form-control" required>
                            <option value="male"
                                {{ ($health->gender ?? auth()->user()->gender) === 'male' ? 'selected' : '' }}>
                                পুরুষ</option>
                            <option value="female"
                                {{ ($health->gender ?? auth()->user()->gender) === 'female' ? 'selected' : '' }}>
                                মহিলা</option>
                            <option value="other"
                                {{ ($health->gender ?? auth()->user()->gender) === 'other' ? 'selected' : '' }}>
                                অন্যান্য</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">উচ্চতা (সেমি)</label>
                        <input type="number" name="height_cm" class="form-control"
                            value="{{ $health->height_cm ?? '' }}" placeholder="170"
                            step="0.1" min="50" max="300" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ওজন (কেজি)</label>
                        <input type="number" name="weight_kg" class="form-control"
                            value="{{ $health->weight_kg ?? '' }}" placeholder="70"
                            step="0.1" min="10" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">কার্যকলাপের মাত্রা</label>
                    <select name="activity_level" class="form-control" required>
                        <option value="sedentary"
                            {{ ($health->activity_level ?? '') === 'sedentary' ? 'selected' : '' }}>
                            🪑 বসে থাকা (ডেস্ক জব, সামান্য ব্যায়াম)</option>
                        <option value="light"
                            {{ ($health->activity_level ?? '') === 'light' ? 'selected' : '' }}>
                            🚶 হালকা (সপ্তাহে ১-৩ দিন ব্যায়াম)</option>
                        <option value="moderate"
                            {{ ($health->activity_level ?? 'moderate') === 'moderate' ? 'selected' : '' }}>
                            🏃 মাঝারি (সপ্তাহে ৩-৫ দিন)</option>
                        <option value="active"
                            {{ ($health->activity_level ?? '') === 'active' ? 'selected' : '' }}>
                            💪 সক্রিয় (সপ্তাহে ৬-৭ দিন)</option>
                        <option value="very_active"
                            {{ ($health->activity_level ?? '') === 'very_active' ? 'selected' : '' }}>
                            🏋️ খুব সক্রিয় (খেলোয়াড়/শারীরিক কাজ)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">খাদ্যতালিকা পছন্দ</label>
                    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-top:6px;">
                        @foreach(['vegetarian','vegan','halal','kosher','gluten_free','dairy_free','low_carb','keto'] as $pref)
                            <label
                                style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;padding:8px;border:1px solid var(--border);border-radius:8px;">
                                <input type="checkbox" name="dietary_preferences[]" value="{{ $pref }}"
                                    {{ in_array($pref, $health->dietary_preferences ?? []) ? 'checked' : '' }}>
                                {{ $prefLabels[$pref] ?? ucwords(str_replace('_',' ',$pref)) }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">স্বাস্থ্য সমস্যা (যদি থাকে)</label>
                    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-top:6px;">
                        @foreach(['diabetes','hypertension','heart_disease','obesity','anemia','none'] as $cond)
                            <label
                                style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;padding:8px;border:1px solid var(--border);border-radius:8px;">
                                <input type="checkbox" name="health_conditions[]" value="{{ $cond }}"
                                    {{ in_array($cond, $health->health_conditions ?? ['none']) ? 'checked' : '' }}>
                                {{ $condLabels[$cond] ?? ucwords(str_replace('_',' ',$cond)) }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">স্বাস্থ্য লক্ষ্য</label>
                    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-top:6px;">
                        @foreach(['lose_weight','gain_muscle','maintain_weight','improve_energy','better_sleep','reduce_stress'] as $goal)
                            <label
                                style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;padding:8px;border:1px solid var(--border);border-radius:8px;">
                                <input type="checkbox" name="health_goals[]" value="{{ $goal }}"
                                    {{ in_array($goal, $health->health_goals ?? []) ? 'checked' : '' }}>
                                {{ $goalLabels[$goal] ?? ucwords(str_replace('_',' ',$goal)) }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">দৈনিক খাদ্য বাজেট ($)</label>
                    <input type="number" name="daily_food_budget" class="form-control"
                        value="{{ $health->daily_food_budget ?? '' }}"
                        placeholder="যেমন: ১৫" step="0.01" min="0" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">
                    <i class="fas fa-save"></i>
                    {{ $health ? 'স্বাস্থ্য প্রোফাইল আপডেট করুন' : 'স্বাস্থ্য প্রোফাইল সংরক্ষণ করুন' }}
                </button>
        </form>
    </div>

    {{-- HEALTH SUMMARY + MEAL PLAN --}}
    <div>
        @if($health)
            {{-- BMI Card --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-title">📊 স্বাস্থ্য সারসংক্ষেপ</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div style="text-align:center;padding:16px;background:var(--light);border-radius:10px;">
                        <div style="font-size:32px;font-weight:800;color:var(--primary);">{{ $health->bmi }}</div>
                        <div style="font-size:12px;color:var(--gray);font-weight:600;">বিএমআই</div>
                        <div
                            style="font-size:13px;font-weight:700;color:{{ $health->getBMICategory() === 'Normal' ? 'var(--success)' : 'var(--warning)' }};margin-top:4px;">
                            {{ $bmiLabels[$health->getBMICategory()] ?? $health->getBMICategory() }}</div>
                    </div>
                    <div style="text-align:center;padding:16px;background:var(--light);border-radius:10px;">
                        <div style="font-size:32px;font-weight:800;color:var(--success);">
                            {{ $health->calculateDailyCalories() }}</div>
                        <div style="font-size:12px;color:var(--gray);font-weight:600;">দৈনিক ক্যালোরি</div>
                        <div style="font-size:12px;color:var(--gray);margin-top:4px;">সুপারিশকৃত</div>
                    </div>
                </div>
                <div
                    style="margin-top:12px;padding:12px;background:#f0fdf4;border-radius:10px;font-size:13px;color:#166534;">
                    💧 সুপারিশকৃত পানি গ্রহণ: {{ round(($health->weight_kg ?? 70) * 0.033, 1) }}L
                    প্রতিদিন
                </div>
            </div>
        @endif

        {{-- AI Meal Plan --}}
        <div class="card" id="meal-plan-card">
            <div class="card-title">🍽️ এআই খাদ্য পরিকল্পনা</div>
            <div id="meal-plan-content">
                <div style="text-align:center;padding:30px;color:var(--gray);">
                    <i class="fas fa-utensils" style="font-size:36px;margin-bottom:12px;display:block;opacity:0.3;"></i>
                    <div id="meal-loading-msg">
                        @if(!$health)
                            এআই খাদ্য সুপারিশ পেতে আপনার স্বাস্থ্য প্রোফাইল সংরক্ষণ করুন।
                        @else
                            আপনার ব্যক্তিগত খাদ্য পরিকল্পনা লোড হচ্ছে...
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            @if($health)
                try {
                    const res = await apiCall('/health/meal-plan');
                    const container = document.getElementById('meal-plan-content');

                    if (res.success && res.meal_plan) {
                        const mp = res.meal_plan;
                        const meals = ['breakfast', 'lunch', 'dinner', 'snacks'];
                        const icons = {
                            breakfast: '☀️',
                            lunch: '🌤️',
                            dinner: '🌙',
                            snacks: '🍎'
                        };

                        container.innerHTML = meals.map(meal => {
                            if (!mp[meal]) return '';
                            return `
                <div class="meal-card" style="margin-bottom:10px;">
                    <div class="meal-time">${icons[meal]} ${{breakfast:'সকালের নাস্তা',lunch:'দুপুরের খাবার',dinner:'রাতের খাবার',snacks:'স্ন্যাকস'}[meal]||meal}</div>
                    <div class="meal-name">${mp[meal].meal}</div>
                    <div class="meal-meta">
                        🔥 ${mp[meal].calories} cal &nbsp;|&nbsp;
                        <span class="meal-cost">৳${Math.round(mp[meal].cost)}</span> &nbsp;|&nbsp;
                        ${mp[meal].nutrients}
                    </div>
                </div>`;
                        }).join('') + `
            <div style="background:#f0fdf4;border-radius:10px;padding:12px;margin-top:10px;font-size:13px;color:#166534;">
                💧 ${mp.hydration_tip || 'প্রতিদিন ৮ গ্লাস পানি পান করুন'}
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:12px;padding-top:12px;border-top:1px solid var(--border);">
                <span style="font-size:13px;font-weight:700;">মোট: ${mp.total_daily_calories} ক্যাল</span>
                <span style="font-size:13px;font-weight:700;color:var(--success);">দৈনিক খরচ: ৳${ Math.round(parseFloat(mp.total_daily_cost))}</span>
            </div>`;
                    } else {
                        container.innerHTML =
                            `<div style="text-align:center;padding:30px;color:var(--gray);">
                <p>এখনো কোনো খাদ্য পরিকল্পনা নেই। <button onclick="generateAI()" class="btn btn-primary btn-sm">এআই পরিকল্পনা তৈরি করুন</button></p></div>`;
                    }
                } catch (e) {
                    console.error(e);
                }
            @endif
        });

        async function generateAI() {
            await apiCall('/ai/generate', 'POST');
            showToast('এআই আপনার খাদ্য পরিকল্পনা তৈরি করছে। ৩০ সেকেন্ডে রিফ্রেশ করুন!', 'success');
        }

    </script>
@endpush
