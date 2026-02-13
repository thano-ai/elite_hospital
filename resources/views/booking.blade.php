@extends('layouts.app')

@section('title', 'حجز موعد')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/ar.css"/>
<style>
/* ----- Calendar: tight spacing, clear hover/select ----- */
.flatpickr-calendar {
    direction: rtl;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    padding: 0;
    overflow: hidden;
    min-width: 280px;
}
.flatpickr-calendar.arrowTop:before,
.flatpickr-calendar.arrowTop:after { border-bottom-color: #e5e7eb; }
.flatpickr-calendar.arrowTop:after {
    border-bottom-color: #fff;
    top: -9px;
}
/* Month row: compact */
.flatpickr-months { background: transparent; }
.flatpickr-month {
    background: transparent !important;
    color: #111418;
    height: 44px;
    line-height: 44px;
    border-bottom: 1px solid #e5e7eb;
    margin: 0;
}
.flatpickr-current-month {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #111418;
    padding: 0 40px;
    line-height: 44px;
}
.flatpickr-prev-month,
.flatpickr-next-month {
    top: 8px;
    width: 32px;
    height: 32px;
    border-radius: 0.5rem;
    fill: #60758a;
    transition: background 0.15s ease, fill 0.15s ease;
}
.flatpickr-prev-month:hover,
.flatpickr-next-month:hover {
    background: #eef2f6;
    fill: #0d7ff2;
}
.flatpickr-prev-month svg,
.flatpickr-next-month svg { width: 12px; height: 12px; }
/* Weekdays: one line, no extra space */
.flatpickr-weekdays { background: transparent; }
span.flatpickr-weekday {
    color: #60758a;
    font-size: 0.6875rem;
    font-weight: 600;
    text-align: center;
    line-height: 28px;
}
/* Days: consistent grid, no empty gaps */
.flatpickr-days { border: none; margin: 0; }
.flatpickr-days .dayContainer {
    padding: 8px 12px 12px;
    margin: 0;
    min-width: 0;
    max-width: none;
}
.flatpickr-day {
    box-sizing: border-box;
    border-radius: 0.5rem;
    font-size: 0.8125rem;
    font-weight: 500;
    color: #111418;
    width: 36px;
    max-width: 36px;
    height: 36px;
    line-height: 36px;
    margin: 2px;
    border: 1px solid transparent;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
}
.flatpickr-day:hover {
    background: #eef2f6;
    color: #111418;
    border-color: transparent;
}
.flatpickr-day.selected {
    background: #0d7ff2;
    color: #fff;
    border-color: #0d7ff2;
    box-shadow: 0 1px 3px rgba(13, 127, 242, 0.35);
}
.flatpickr-day.selected:hover {
    background: #0b6bcb;
    border-color: #0b6bcb;
    color: #fff;
    box-shadow: 0 2px 6px rgba(13, 127, 242, 0.4);
}
.flatpickr-day.today {
    border: 1px solid #0d7ff2;
    color: #0d7ff2;
    background: transparent;
}
.flatpickr-day.today:hover {
    background: #eff6ff;
    color: #0d7ff2;
    border-color: #0d7ff2;
}
.flatpickr-day.today.selected {
    background: #0d7ff2;
    color: #fff;
    border-color: #0d7ff2;
}
.flatpickr-day.flatpickr-disabled {
    color: #d1d5db;
    cursor: not-allowed;
}
.flatpickr-day.flatpickr-disabled:hover {
    background: transparent;
    border-color: transparent;
}
/* Time: single compact row, even spacing */
.flatpickr-time {
    border-top: 1px solid #e5e7eb;
    padding: 10px 12px 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 0;
    line-height: 1;
}
.flatpickr-time input {
    width: 52px;
    padding: 6px 10px;
    font-size: 0.9375rem;
    font-weight: 500;
    text-align: center;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background: #fff;
    color: #111418;
    box-shadow: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.flatpickr-time input:hover {
    border-color: #0d7ff2;
}
.flatpickr-time input:focus {
    border-color: #0d7ff2;
    outline: none;
    box-shadow: 0 0 0 2px rgba(13, 127, 242, 0.2);
}
.flatpickr-time .flatpickr-time-separator {
    color: #60758a;
    font-size: 1.125rem;
    font-weight: 600;
    padding: 0 2px;
    line-height: 1;
}
.flatpickr-time .flatpickr-am-pm {
    padding: 6px 10px;
    font-size: 0.8125rem;
    font-weight: 500;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background: #fff;
    color: #60758a;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
.flatpickr-time .flatpickr-am-pm:hover {
    background: #eef2f6;
    color: #111418;
    border-color: #e5e7eb;
}
.flatpickr-time .flatpickr-am-pm:focus {
    border-color: #0d7ff2;
    outline: none;
}
/* Dark mode */
.dark .flatpickr-calendar {
    background: #1c2a36;
    border-color: #2a3b4d;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}
.dark .flatpickr-calendar.arrowTop:after { border-bottom-color: #1c2a36; }
.dark .flatpickr-month {
    color: #f0f2f5;
    border-bottom-color: #2a3b4d;
}
.dark .flatpickr-current-month { color: #f0f2f5; }
.dark .flatpickr-month .flatpickr-current-month .flatpickr-monthDropdown-months { background: #1c2a36; color: #f0f2f5; }
.dark .flatpickr-prev-month:hover,
.dark .flatpickr-next-month:hover {
    background: #2a3b4d;
    fill: #0d7ff2;
}
.dark span.flatpickr-weekday { color: #9ba8b8; }
.dark .flatpickr-days .dayContainer { padding: 8px 12px 12px; }
.dark .flatpickr-day {
    color: #e5e7eb;
}
.dark .flatpickr-day:hover {
    background: #2a3b4d;
    color: #fff;
}
.dark .flatpickr-day.selected {
    background: #0d7ff2;
    color: #fff;
    border-color: #0d7ff2;
}
.dark .flatpickr-day.today {
    border-color: #0d7ff2;
    color: #0d7ff2;
}
.dark .flatpickr-day.today:hover {
    background: #253544;
    color: #0d7ff2;
}
.dark .flatpickr-day.today.selected {
    background: #0d7ff2;
    color: #fff;
}
.dark .flatpickr-day.flatpickr-disabled { color: #35485c; }
.dark .flatpickr-day.flatpickr-disabled:hover { background: transparent; }
.dark .flatpickr-time {
    border-top-color: #2a3b4d;
    padding: 10px 12px 12px;
}
.dark .flatpickr-time input {
    background: #101922;
    border-color: #2a3b4d;
    color: #fff;
}
.dark .flatpickr-time input:hover,
.dark .flatpickr-time input:focus {
    border-color: #0d7ff2;
}
.dark .flatpickr-time .flatpickr-time-separator { color: #9ba8b8; }
.dark .flatpickr-time .flatpickr-am-pm {
    background: #101922;
    border-color: #2a3b4d;
    color: #9ba8b8;
}
.dark .flatpickr-time .flatpickr-am-pm:hover {
    background: #2a3b4d;
    color: #fff;
}
</style>
@endpush

@section('content')
<main class="section-reveal flex-grow flex flex-col items-center py-12 px-4 sm:px-6 lg:px-8 bg-background-light dark:bg-background-dark">
    <div class="w-full max-w-6xl mb-8">
        <h1 class="text-3xl md:text-4xl font-black tracking-tight text-text-main dark:text-white mb-2">حجز موعد جديد</h1>
        <p class="text-text-secondary dark:text-gray-400 text-base">أكمل الخطوتين لتأكيد حجزك.</p>
    </div>
    <div class="w-full max-w-6xl mb-10">
        <div class="flex flex-col gap-3">
            <div class="flex justify-between items-end">
                <p class="text-primary font-bold text-base" id="step-label">الخطوة 1 من 2: بيانات المريض</p>
                <span class="text-xs text-text-secondary dark:text-gray-400" id="step-percent">50% مكتمل</span>
            </div>
            <div class="h-2 w-full bg-[#dbe0e6] dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-primary rounded-full transition-[width] duration-300" id="step-progress" style="width: 50%;"></div>
            </div>
        </div>
    </div>
    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-surface-light dark:bg-surface-dark rounded-3xl border border-[#f0f2f5] dark:border-[#2a3b4d] p-6 md:p-8 shadow-sm">
            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                </ul>
            </div>
            @endif
            <form id="booking-form" action="{{ route('booking.store') }}" method="post">
                @csrf
                <!-- Step 1 -->
                <div id="booking-step-1" class="booking-step space-y-5">
                    <h2 class="text-xl font-bold text-text-main dark:text-white mb-6">بيانات المريض والتخصص</h2>
                    <div>
                        <label class="block text-sm font-medium text-text-main dark:text-white mb-2">الاسم الكامل</label>
                        <input type="text" name="patient_name" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent font-sans" placeholder="أدخل الاسم الكامل" value="{{ old('patient_name') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-main dark:text-white mb-2">رقم الهاتف</label>
                        <input type="tel" name="patient_phone" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent font-sans" placeholder="05xxxxxxxx" value="{{ old('patient_phone') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-main dark:text-white mb-2">الخدمة / التخصص</label>
                        <select name="service_id" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent font-sans">
                            <option value="">اختر التخصص</option>
                            @foreach($services as $s)
                            <option value="{{ $s->id }}" {{ old('service_id') == $s->id ? 'selected' : '' }}>{{ $s->title_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="pt-2">
                        <button type="button" id="btn-next" class="w-full sm:w-auto rounded-xl bg-primary hover:bg-primary-dark text-white font-bold py-3 px-8 transition-colors font-sans">التالي</button>
                    </div>
                </div>
                <!-- Step 2 -->
                <div id="booking-step-2" class="booking-step hidden space-y-5">
                    <h2 class="text-xl font-bold text-text-main dark:text-white mb-6">اختر الطبيب والوقت</h2>
                    <div>
                        <label class="block text-sm font-medium text-text-main dark:text-white mb-2">الطبيب</label>
                        <select name="doctor_id" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent font-sans">
                            <option value="">اختر الطبيب</option>
                            @foreach($doctors as $d)
                            <option value="{{ $d->id }}" {{ old('doctor_id') == $d->id ? 'selected' : '' }}>{{ $d->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-text-main dark:text-white mb-2">التاريخ</label>
                            <div class="relative">
                                <input type="text" name="appointment_date" id="booking-date" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] pl-4 pr-11 py-3 text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent font-sans" placeholder="اختر التاريخ" value="{{ old('appointment_date') }}" readonly>
                                <span class="absolute top-1/2 -translate-y-1/2 right-3 text-text-secondary dark:text-gray-400 pointer-events-none" aria-hidden="true"><i class="bi bi-calendar3 text-lg"></i></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-text-main dark:text-white mb-2">الوقت</label>
                            <div class="relative">
                                <input type="text" name="appointment_time" id="booking-time" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] pl-4 pr-11 py-3 text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent font-sans" placeholder="اختر الوقت" value="{{ old('appointment_time') }}" readonly>
                                <span class="absolute top-1/2 -translate-y-1/2 right-3 text-text-secondary dark:text-gray-400 pointer-events-none" aria-hidden="true"><i class="bi bi-clock text-lg"></i></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-main dark:text-white mb-2">ملاحظات (اختياري)</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-text-main dark:text-white focus:ring-2 focus:ring-primary font-sans" placeholder="أي ملاحظات">{{ old('notes') }}</textarea>
                    </div>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="button" id="btn-back" class="rounded-xl border-2 border-[#e5e7eb] dark:border-gray-600 text-text-main dark:text-white hover:bg-gray-100 dark:hover:bg-[#2a3b4d] font-bold py-3 px-6 transition-colors font-sans">السابق</button>
                        <button type="submit" id="btn-submit" class="rounded-xl bg-primary hover:bg-primary-dark text-white font-bold py-3 px-8 transition-colors font-sans">تأكيد الحجز</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark rounded-3xl border border-[#f0f2f5] dark:border-[#2a3b4d] p-6 shadow-sm h-fit">
            <h2 class="text-xl font-bold text-text-main dark:text-white mb-4">ملخص الحجز</h2>
            <div class="space-y-3 text-sm font-sans">
                <p class="flex justify-between text-text-secondary dark:text-gray-400"><span>الاسم</span><span id="summary-name" class="text-text-main dark:text-white font-medium">—</span></p>
                <p class="flex justify-between text-text-secondary dark:text-gray-400"><span>الهاتف</span><span id="summary-phone" class="text-text-main dark:text-white font-medium">—</span></p>
                <p class="flex justify-between text-text-secondary dark:text-gray-400"><span>التخصص</span><span id="summary-specialty" class="text-text-main dark:text-white font-medium">—</span></p>
                <p class="flex justify-between text-text-secondary dark:text-gray-400"><span>الطبيب</span><span id="summary-doctor" class="text-text-main dark:text-white font-medium">—</span></p>
                <p class="flex justify-between text-text-secondary dark:text-gray-400"><span>التاريخ</span><span id="summary-date" class="text-text-main dark:text-white font-medium">—</span></p>
                <p class="flex justify-between text-text-secondary dark:text-gray-400"><span>الوقت</span><span id="summary-time" class="text-text-main dark:text-white font-medium">—</span></p>
            </div>
        </div>
    </div>
</main>

<!-- Success dialog -->
<div id="booking-success-dialog" class="fixed inset-0 z-50 hidden" aria-modal="true" role="dialog" aria-labelledby="success-dialog-title">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" id="success-dialog-backdrop"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-surface-light dark:bg-surface-dark rounded-3xl shadow-2xl border border-[#f0f2f5] dark:border-[#2a3b4d] max-w-md w-full p-8 text-center" id="success-dialog-box">
            <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                <i class="bi bi-check-circle-fill text-primary text-4xl" aria-hidden="true"></i>
            </div>
            <h2 id="success-dialog-title" class="text-xl font-bold text-text-main dark:text-white mb-2">تم حجز موعدك بنجاح</h2>
            <p class="text-text-secondary dark:text-gray-400 text-sm mb-6">سيتم التواصل معك لتأكيد الموعد.</p>
            <a href="{{ route('home') }}" id="success-dialog-btn" class="inline-flex items-center justify-center rounded-xl bg-primary hover:bg-primary-dark text-white font-bold py-3 px-8 transition-colors font-sans">العودة للرئيسية</a>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/ar.js"></script>
<script>
(function() {
    var form = document.getElementById('booking-form');
    if (!form) return;

    var homeUrl = '{{ route("home") }}';
    var dialog = document.getElementById('booking-success-dialog');
    var dialogBackdrop = document.getElementById('success-dialog-backdrop');
    var successBtn = document.getElementById('success-dialog-btn');

    function showSuccessDialog() {
        if (dialog) {
            dialog.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            successBtn && successBtn.focus();
        }
    }
    function hideSuccessDialog() {
        if (dialog) {
            dialog.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }
    if (dialogBackdrop) dialogBackdrop.addEventListener('click', hideSuccessDialog);
    successBtn && successBtn.addEventListener('click', function() { hideSuccessDialog(); });
    document.addEventListener('keydown', function(ev) {
        if (ev.key === 'Escape' && dialog && !dialog.classList.contains('hidden')) hideSuccessDialog();
    });

    var step1 = document.getElementById('booking-step-1');
    var step2 = document.getElementById('booking-step-2');
    var stepLabel = document.getElementById('step-label');
    var stepPercent = document.getElementById('step-percent');
    var stepProgress = document.getElementById('step-progress');
    var btnNext = document.getElementById('btn-next');
    var btnBack = document.getElementById('btn-back');
    var currentStep = 1;

    function goToStep(step) {
        currentStep = step;
        step1.classList.toggle('hidden', step !== 1);
        step2.classList.toggle('hidden', step !== 2);
        if (step === 1) {
            stepLabel.textContent = 'الخطوة 1 من 2: بيانات المريض';
            stepPercent.textContent = '50% مكتمل';
            stepProgress.style.width = '50%';
        } else {
            stepLabel.textContent = 'الخطوة 2 من 2: اختيار الطبيب والوقت';
            stepPercent.textContent = '100% مكتمل';
            stepProgress.style.width = '100%';
        }
        updateSummary();
    }

    btnNext.addEventListener('click', function() {
        var name = form.querySelector('input[name="patient_name"]');
        var phone = form.querySelector('input[name="patient_phone"]');
        var service = form.querySelector('select[name="service_id"]');
        if (name && !name.value.trim()) { name.focus(); return; }
        if (phone && !phone.value.trim()) { phone.focus(); return; }
        goToStep(2);
    });
    if (btnBack) btnBack.addEventListener('click', function() { goToStep(1); });

    form.addEventListener('submit', function(e) {
        var doctor = form.querySelector('select[name="doctor_id"]');
        var dateInput = document.getElementById('booking-date');
        var timeInput = document.getElementById('booking-time');
        if (doctor && !doctor.value) { e.preventDefault(); goToStep(2); doctor.focus(); return; }
        if (dateInput && !dateInput.value) { e.preventDefault(); goToStep(2); dateInput.focus(); return; }
        if (timeInput && !timeInput.value) { e.preventDefault(); goToStep(2); timeInput.focus(); return; }
        // Allow form to submit to server
    });

    function updateSummary() {
        var getVal = function(el) { return el && el.value ? el.value.trim() : '—'; };
        var getSelectText = function(sel) { return sel && sel.options[sel.selectedIndex] && sel.options[sel.selectedIndex].text ? sel.options[sel.selectedIndex].text : '—'; };
        var nameEl = document.getElementById('summary-name');
        var phoneEl = document.getElementById('summary-phone');
        var specialtyEl = document.getElementById('summary-specialty');
        var doctorEl = document.getElementById('summary-doctor');
        var dateEl = document.getElementById('summary-date');
        var timeEl = document.getElementById('summary-time');
        if (nameEl) nameEl.textContent = getVal(form.querySelector('input[name="patient_name"]'));
        if (phoneEl) phoneEl.textContent = getVal(form.querySelector('input[name="patient_phone"]'));
        if (specialtyEl) specialtyEl.textContent = getSelectText(form.querySelector('select[name="service_id"]'));
        if (doctorEl) doctorEl.textContent = getSelectText(form.querySelector('select[name="doctor_id"]'));
        if (dateEl) dateEl.textContent = getVal(document.getElementById('booking-date'));
        if (timeEl) timeEl.textContent = getVal(document.getElementById('booking-time'));
    }
    form.querySelectorAll('input, select, textarea').forEach(function(el) { el.addEventListener('change', updateSummary); el.addEventListener('input', updateSummary); });
    updateSummary();

    if (typeof flatpickr !== 'undefined') {
        var isDark = document.documentElement.classList.contains('dark');
        flatpickr('#booking-date', {
            locale: 'ar',
            dateFormat: 'Y-m-d',
            altInput: false,
            allowInput: false,
            minDate: 'today',
            position: 'auto'
        });
        flatpickr('#booking-time', {
            locale: 'ar',
            enableTime: true,
            noCalendar: true,
            dateFormat: 'H:i',
            time_24hr: false,
            altInput: false,
            allowInput: false,
            position: 'auto'
        });
    }
    @if(session('booking_success'))
    document.addEventListener('DOMContentLoaded', function() { showSuccessDialog(); });
    @endif
})();
</script>
@endpush
@endsection
