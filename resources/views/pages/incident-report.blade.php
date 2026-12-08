<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary":"#00253d","on-secondary-container":"#00587f","secondary-container":"#88ceff","inverse-on-surface":"#e7f2ff","primary-fixed-dim":"#a9caeb","background":"#f7f9ff","inverse-surface":"#213241","tertiary-fixed":"#9af6b8","error-container":"#ffdad6","on-secondary-fixed":"#001e2f","tertiary-fixed-dim":"#7ed99e","surface-container-lowest":"#ffffff","on-secondary-fixed-variant":"#004c6e","on-background":"#0b1d2b","error":"#ba1a1a","surface-container-low":"#ecf4ff","on-error-container":"#93000a","surface-container-high":"#d8eafe","on-tertiary":"#ffffff","on-tertiary-container":"#59b47c","surface-variant":"#d2e4f8","on-surface":"#0b1d2b","surface-bright":"#f7f9ff","outline-variant":"#c2c7ce","on-secondary":"#ffffff","tertiary-container":"#004223","secondary-fixed":"#c8e6ff","outline":"#73777e","primary-container":"#183b56","surface-tint":"#41617e","on-error":"#ffffff","on-primary-fixed":"#001d32","secondary-fixed-dim":"#88ceff","on-tertiary-fixed-variant":"#00522d","secondary":"#006590","on-primary":"#ffffff","on-surface-variant":"#42474d","surface-container-highest":"#d2e4f8","surface-container":"#e2efff","primary-fixed":"#cde5ff","on-primary-container":"#85a5c5","inverse-primary":"#a9caeb","surface-dim":"#cadcef","on-primary-fixed-variant":"#284a65","tertiary":"#002a14","surface":"#f7f9ff","on-tertiary-fixed":"#00210f"},"borderRadius":{"DEFAULT":"0.125rem","lg":"0.25rem","xl":"0.5rem","full":"0.75rem"},"spacing":{"space-xs":"0.25rem","gutter":"1.5rem","space-md":"1rem","margin":"2rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xl":"2.5rem"},"fontFamily":{"headline-lg":["Cairo"],"title-md":["Cairo"],"display-lg":["Cairo"],"body-sm":["Cairo"],"label-sm":["Cairo"],"label-md":["Cairo"],"body-lg":["Cairo"],"label-lg":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"headline-sm":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"headline-lg":["28px",{"lineHeight":"38px","fontWeight":"700"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"display-lg":["36px",{"lineHeight":"48px","fontWeight":"700"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","fontWeight":"500"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"body-lg":["16px",{"lineHeight":"26px","fontWeight":"400"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"body-md":["14px",{"lineHeight":"22px","fontWeight":"400"}],"display-lg-mobile":["28px",{"lineHeight":"38px","fontWeight":"700"}],"headline-sm":["18px",{"lineHeight":"26px","fontWeight":"600"}],"headline-md":["22px",{"lineHeight":"32px","fontWeight":"600"}]}}}}</script></head><body class="bg-surface font-body-md text-on-surface"><aside class="fixed right-0 top-0 h-full w-64 bg-surface-container-lowest z-50 flex flex-col shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 px-gutter flex items-center gap-space-sm bg-surface-container-lowest"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-white text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-label-lg text-label-lg text-primary leading-tight">منصة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant leading-tight">الصحة والبيئة المهنية</span></div></div><div class="px-space-md py-space-sm"><span class="font-label-sm text-label-sm text-outline px-space-sm uppercase tracking-wider">التنقل السريع</span></div><nav class="flex-1 px-space-sm space-y-space-xs" data-active-classes="bg-surface-container text-primary font-bold"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="dashboard" href="{{ route('safety-home') }}"><span class="material-symbols-outlined text-[20px]">home</span><span class="font-body-md text-body-md">الرئيسية</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-all bg-surface-container text-primary font-bold" data-path="new-report" href="{{ route('incident-report') }}"><span class="material-symbols-outlined text-[20px]">add_circle</span><span class="font-body-md text-body-md">تسجيل بلاغ جديد</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="reports-history" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">assignment</span><span class="font-body-md text-body-md">سجل البلاغات</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="admin-control" href="{{ route('safety-admin-dashboard') }}"><span class="material-symbols-outlined text-[20px]">admin_panel_settings</span><span class="font-body-md text-body-md">لوحة تحكم المسؤول</span></a></nav><div class="p-space-md bg-surface-container-lowest"><div class="bg-surface-container-low rounded-lg p-space-sm flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[20px]">verified_user</span><div class="flex flex-col"><span class="font-label-sm text-label-sm text-primary">الامتثال القياسي</span><span class="font-body-sm text-body-sm text-on-surface-variant">ISO 45001:2018</span></div></div></div></aside><div class="pr-64"><header class="fixed top-0 right-64 left-0 h-16 bg-surface-container-lowest/95 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-gutter flex items-center justify-between"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-primary">منظومة السلامة الميدانية</span></div><div class="flex items-center gap-space-lg"><button class="relative p-space-xs text-on-surface-variant hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1 left-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="flex flex-col items-start text-right"><span class="font-label-md text-label-md text-on-surface leading-tight">{{ auth()->user()?->full_name ?? 'م. أحمد حسن' }}</span><span class="font-label-sm text-label-sm text-secondary leading-tight">{{ auth()->user()?->display_title ?? 'مسؤول السلامة (مشرف)' }}</span></div></div></div></div></header><main class="relative pt-16 w-full px-gutter py-space-lg bg-surface"><div class="flex flex-col w-full max-w-5xl mx-auto space-y-space-lg pb-space-xl">
<!-- Progress & Context Ribbon -->
<div class="flex items-center justify-between bg-surface-container-low px-space-md py-space-sm rounded-lg shadow-sm">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-primary">نموذج التبليغ الأولي السريع</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">| معتمد حسب إرشادات السلامة الميدانية</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">info</span>
<span>رمز النموذج: OHS-REP-2025</span>
</div>
</div>
<!-- Main Incident Form Card -->
<div class="bg-surface-container-lowest rounded-xl p-gutter lg:p-margin shadow-sm flex flex-col space-y-space-xl relative overflow-hidden">
<!-- Top Accent Bar -->
<div class="absolute top-0 right-0 left-0 h-1.5 bg-gradient-to-l from-primary via-secondary to-primary-container"></div>
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="space-y-space-xs">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">report_problem</span>
</div>
<div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">تسجيل بلاغ جديد</h1>
<p class="font-body-md text-body-md text-on-surface-variant">يرجى تعبئة بيانات الحادث أو الملاحظة للمتابعة السريعة وحماية العاملين</p>
</div>
</div>
</div>
<div class="hidden sm:flex items-center gap-space-xs bg-surface-container px-space-md py-space-xs rounded-full self-start md:self-auto">
<span class="material-symbols-outlined text-[18px] text-primary">verified_user</span>
<span class="font-label-sm text-label-sm text-primary">نظام الاستجابة الفورية</span>
</div>
</div>
<!-- Form Content -->
<form class="space-y-space-lg" id="incidentForm" onsubmit="event.preventDefault(); triggerSubmit();">
<!-- 2-Column Grid for Categorical Information -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<!-- Field 1: Incident Type -->
<div class="space-y-space-xs">
<label class="block font-label-lg text-label-lg text-primary" for="incident_type">
            نوع البلاغ <span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-11 bg-surface-container-low text-on-surface font-body-md text-body-md px-space-md rounded-lg appearance-none focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all" id="incident_type" required="">
<option disabled="" selected="" value="">اختر تصنيف الحادث...</option>
<option value="injury">إصابة عمل (طاقم أو فني)</option>
<option value="machine">تعطل آلة / معدة ثقيلة</option>
<option value="leak">تسرب دهانات أو مواد لاصقة أو زيوت تشغيل</option>
<option value="near_miss">خطر وشيك / ملاحظة بيئية غير آمنة</option>
</select>
<span class="material-symbols-outlined absolute left-3 top-3 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">حدد طبيعة الحدث لتوجيه التدخل الملائم.</p>
</div>
<!-- Field 2: Location Inside Plant -->
<div class="space-y-space-xs">
<label class="block font-label-lg text-label-lg text-primary" for="incident_location">
            موقع الحادث داخل المصنع <span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-11 bg-surface-container-low text-on-surface font-body-md text-body-md px-space-md rounded-lg appearance-none focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all" id="incident_location" required="">
<option disabled="" selected="" value="">حدد النطاق أو الورشة...</option>
<option value="line_1">خط الإنتاج الرئيسي (1)</option>
<option value="line_2">خط الصنفرة والتجهيز (2)</option>
<option value="warehouse">المستودع الرئيسي وتفريغ الشاحنات</option>
<option value="assembly">صالة التجميع والتغليف</option>
<option value="loading_dock">رصيف الشحن والرافعات الشوكية</option>
<option value="other">موقع خارجي / فناء المصنع</option>
</select>
<span class="material-symbols-outlined absolute left-3 top-3 pointer-events-none text-on-surface-variant text-[20px]">location_on</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">الموقع الدقيق يسهل وصول ضابط السلامة.</p>
</div>
</div>
<!-- Field 3: Date & Time -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<div class="space-y-space-xs">
<label class="block font-label-lg text-label-lg text-primary" for="incident_datetime">
            تاريخ ووقت الحادث <span class="text-error">*</span>
</label>
<div class="relative">
<input class="w-full h-11 bg-surface-container-low text-on-surface font-body-md text-body-md px-space-md rounded-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all" id="incident_datetime" required="" type="datetime-local"/>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">التوقيت الفعلي لوقوع الحادث أو رصده.</p>
</div>
<!-- Plant Map Quick Visual Anchor -->
<div class="flex items-center gap-space-md bg-surface-container-low p-space-sm rounded-lg">
<div class="w-14 h-14 rounded-lg bg-surface-container-high flex-shrink-0 flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[28px]">factory</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-primary">المنطقة الصناعية - المجمع أ</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">فريق الإسعافات الأولية ووحدة الإطفاء في وضع الاستعداد الآني.</span>
</div>
</div>
</div>
<!-- Field 4: Severity Level (3 Distinct Impact Options) -->
<div class="space-y-space-sm pt-space-xs">
<label class="block font-label-lg text-label-lg text-primary">
          مستوى الخطورة <span class="text-error">*</span>
</label>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md" id="severityOptions">
<!-- Low Severity (Green) -->
<label class="relative flex items-center p-space-md rounded-lg cursor-pointer bg-surface-container-low hover:bg-surface-container transition-all" id="label-low">
<input checked="" class="sr-only" name="severity" onchange="updateSeverityHighlight(this)" type="radio" value="low"/>
<div class="flex items-center gap-space-sm w-full">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed-dim/40 flex items-center justify-center text-tertiary-container flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-tertiary-container">منخفض</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">لا توجد إصابات أو توقف إنتاج</span>
</div>
</div>
<div class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full border-2 border-outline flex items-center justify-center radio-indicator">
<div class="w-2 h-2 rounded-full bg-tertiary-container"></div>
</div>
</label>
<!-- Medium Severity (Yellow) -->
<label class="relative flex items-center p-space-md rounded-lg cursor-pointer bg-surface-container-low hover:bg-surface-container transition-all" id="label-medium">
<input class="sr-only" name="severity" onchange="updateSeverityHighlight(this)" type="radio" value="medium"/>
<div class="flex items-center gap-space-sm w-full">
<div class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-container flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">warning</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-secondary-container">متوسط</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">إسعافات أولية أو توقف مؤقت</span>
</div>
</div>
<div class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full border-2 border-outline flex items-center justify-center radio-indicator opacity-40">
<div class="w-2 h-2 rounded-full bg-secondary"></div>
</div>
</label>
<!-- High Severity (Red) -->
<label class="relative flex items-center p-space-md rounded-lg cursor-pointer bg-surface-container-low hover:bg-surface-container transition-all" id="label-high">
<input class="sr-only" name="severity" onchange="updateSeverityHighlight(this)" type="radio" value="high"/>
<div class="flex items-center gap-space-sm w-full">
<div class="w-8 h-8 rounded-full bg-error-container flex items-center justify-center text-error flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">dangerous</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-error">عالي</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">إصابة حرجة، حريق، أو توقف تام</span>
</div>
</div>
<div class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full border-2 border-outline flex items-center justify-center radio-indicator opacity-40">
<div class="w-2 h-2 rounded-full bg-error"></div>
</div>
</label>
</div>
</div>
<!-- Field 5: Incident Description -->
<div class="space-y-space-xs pt-space-xs">
<label class="block font-label-lg text-label-lg text-primary" for="incident_desc">
          وصف مختصر للحادث <span class="text-error">*</span>
</label>
<textarea class="w-full bg-surface-container-low text-on-surface font-body-md text-body-md p-space-md rounded-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all resize-none" id="incident_desc" placeholder="اذكر ملخص ما حدث بوضوح (مثال: انسكاب زيت هيدروليكي أمام مدخل المستودع رقم 3 وتفادي انزلاق فني الصيانة)..." required="" rows="4"></textarea>
<div class="flex justify-between items-center text-on-surface-variant font-label-sm text-label-sm">
<span>يرجى كتابة التفاصيل الأساسية دون إطالة غير لازمة.</span>
<span id="charCount">0 / 500 حرف</span>
</div>
</div>
<!-- Field 6: Simple File Upload (Optional) -->
<div class="space-y-space-xs pt-space-xs">
<label class="block font-label-lg text-label-lg text-primary">
          إرفاق صورة <span class="text-outline font-body-sm text-body-sm">(اختياري)</span>
</label>
<div class="group relative flex flex-col items-center justify-center p-space-lg bg-surface-container-low hover:bg-surface-container rounded-lg cursor-pointer transition-all" id="dropZone">
<input accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" id="incident_file" onchange="handleFileSelect(this)" type="file"/>
<div class="flex flex-col items-center text-center space-y-space-xs pointer-events-none">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center text-secondary group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-[26px]">add_a_photo</span>
</div>
<p class="font-label-md text-label-md text-primary mt-space-xs" id="fileNameDisplay">اسحب وأفلت الصورة هنا أو تصفح ملفات جهازك</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">الصور المقبولة: JPG, PNG بحجم أقصى 5 ميجابايت</p>
</div>
</div>
</div>
<!-- Action Buttons Row -->
<div class="pt-space-lg flex flex-col sm:flex-row items-center gap-space-md justify-end">
<button class="w-full sm:w-auto px-space-xl py-space-sm bg-surface-container text-on-surface hover:bg-surface-variant rounded-lg font-label-lg text-label-lg transition-colors flex items-center justify-center gap-space-xs order-2 sm:order-1" onclick="window.history.back()" type="button">
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
<span>إلغاء والعودة</span>
</button>
<button class="w-full sm:w-auto px-space-xl py-space-sm bg-primary-container text-white hover:bg-primary rounded-lg font-label-lg text-label-lg shadow-sm transition-all flex items-center justify-center gap-space-xs order-1 sm:order-2" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
<span>إرسال البلاغ</span>
</button>
</div>
</form>
</div>
<!-- Real-time Confirmation Toast / Modal State (Hidden Initially) -->
<div class="hidden fixed bottom-6 left-6 right-6 md:right-auto md:w-96 bg-primary text-white p-space-md rounded-xl shadow-xl flex items-start gap-space-md z-50" id="successNotice">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed-dim/30 flex items-center justify-center text-tertiary-fixed flex-shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col flex-1">
<span class="font-label-lg text-label-lg">تم تسجيل البلاغ بنجاح!</span>
<span class="font-body-sm text-body-sm text-surface-container-highest">تم إشعار مراقب السلامة في الوردية الحالية، رقم البلاغ ح-2024-091.</span>
</div>
<button class="text-surface-container-highest hover:text-white" onclick="document.getElementById('successNotice').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</div>
<script>
  // Set current date/time by default
  document.addEventListener('DOMContentLoaded', () => {
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    const input = document.getElementById('incident_datetime');
    if (input) {
      input.value = now.toISOString().slice(0, 16);
    }
  });

  // Character Counter for Description
  const descInput = document.getElementById('incident_desc');
  const charDisplay = document.getElementById('charCount');
  if (descInput && charDisplay) {
    descInput.addEventListener('input', (e) => {
      const len = e.target.value.length;
      charDisplay.textContent = `${len} / 500 حرف`;
      if (len > 500) {
        charDisplay.classList.add('text-error');
      } else {
        charDisplay.classList.remove('text-error');
      }
    });
  }

  // Radio selection styling update
  function updateSeverityHighlight(selectedRadio) {
    const labels = document.querySelectorAll('#severityOptions label');
    labels.forEach(lbl => {
      const indicator = lbl.querySelector('.radio-indicator');
      if (indicator) {
        indicator.classList.add('opacity-40');
      }
    });
    const activeLabel = selectedRadio.closest('label');
    const activeIndicator = activeLabel.querySelector('.radio-indicator');
    if (activeIndicator) {
      activeIndicator.classList.remove('opacity-40');
    }
  }

  // File selection feedback
  function handleFileSelect(fileInput) {
    const display = document.getElementById('fileNameDisplay');
    if (fileInput.files && fileInput.files[0]) {
      const file = fileInput.files[0];
      display.textContent = `تم اختيار: ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
      display.classList.add('text-secondary', 'font-bold');
    }
  }

  // Submission handler for  presentation
  function triggerSubmit() {
    const notice = document.getElementById('successNotice');
    if (notice) {
      notice.classList.remove('hidden');
      setTimeout(() => {
        notice.classList.add('hidden');
      }, 5000);
    }
  }
</script></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>