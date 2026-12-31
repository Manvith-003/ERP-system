@php
    $isYearMonthActive = in_array($activeRange ?? 'today', ['year', 'this_year', 'month', 'this_month', 'custom_year', 'custom_month'], true);
    $hiddenInputs = $hiddenInputs ?? [];
@endphp
<form method="GET" action="{{ $action }}"
    class="inline-flex items-center rounded-lg px-2.5 py-1.5 transition-colors gap-1.5 border {{ $isYearMonthActive ? 'bg-[#0ea5e9] border-[#0ea5e9] text-white' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
    @foreach ($hiddenInputs as $inputName => $inputVal)
        @if ($inputVal !== null && $inputVal !== '')
            <input type="hidden" name="{{ $inputName }}" value="{{ $inputVal }}"
                @if ($inputName === 'tab' && !empty($tabInputId)) id="{{ $tabInputId }}" @endif>
        @elseif ($inputName === 'tab' && !empty($tabInputId))
            <input type="hidden" name="{{ $inputName }}" value="" id="{{ $tabInputId }}">
        @endif
    @endforeach
    <select name="year" onchange="this.form.submit()"
        class="text-xs bg-transparent focus:outline-none cursor-pointer font-semibold {{ $isYearMonthActive ? 'text-white' : 'text-slate-600' }}"
        title="Select Year">
        @if (!$isYearMonthActive)
            <option value="" class="text-slate-800 bg-white" selected>Year</option>
        @endif
        @foreach ($availableYears ?? [now()->year] as $yr)
            <option value="{{ $yr }}" class="text-slate-800 bg-white" {{ $isYearMonthActive && (int) ($selectedYear ?? 0) === (int) $yr ? 'selected' : '' }}>
                {{ $yr }}
            </option>
        @endforeach
    </select>
    <span class="text-xs {{ $isYearMonthActive ? 'text-white/60' : 'text-slate-300' }}">|</span>
    <select name="month" onchange="this.form.submit()"
        class="text-xs bg-transparent focus:outline-none cursor-pointer font-semibold {{ $isYearMonthActive ? 'text-white' : 'text-slate-600' }}"
        title="Select Month">
        <option value="" class="text-slate-800 bg-white">All Months</option>
        @for ($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}" class="text-slate-800 bg-white" {{ (int) ($selectedMonth ?? 0) === $m ? 'selected' : '' }}>
                {{ \Carbon\Carbon::createFromDate(null, $m, 1)->format('F') }}
            </option>
        @endfor
    </select>
</form>
