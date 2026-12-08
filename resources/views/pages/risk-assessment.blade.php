<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-error-container": "#93000a", "surface-bright": "#f7f9ff", "tertiary-fixed-dim": "#7ed99e", "primary-fixed": "#cde5ff", "surface-container-highest": "#d2e4f8", "inverse-surface": "#213241", "secondary": "#006590", "error": "#ba1a1a", "on-background": "#0b1d2b", "surface-container-lowest": "#ffffff", "primary-fixed-dim": "#a9caeb", "secondary-container": "#88ceff", "outline-variant": "#c2c7ce", "on-tertiary": "#ffffff", "tertiary-container": "#004223", "on-tertiary-fixed-variant": "#00522d", "surface-container": "#e2efff", "background": "#f7f9ff", "surface-container-low": "#ecf4ff", "secondary-fixed-dim": "#88ceff", "on-primary-fixed-variant": "#284a65", "primary": "#00253d", "on-secondary-fixed-variant": "#004c6e", "on-error": "#ffffff", "surface-dim": "#cadcef", "tertiary-fixed": "#9af6b8", "on-tertiary-container": "#59b47c", "surface": "#f7f9ff", "on-primary-container": "#85a5c5", "on-primary-fixed": "#001d32", "secondary-fixed": "#c8e6ff", "outline": "#73777e", "primary-container": "#183b56", "on-surface-variant": "#42474d", "error-container": "#ffdad6", "tertiary": "#002a14", "on-secondary-fixed": "#001e2f", "on-primary": "#ffffff", "surface-container-high": "#d8eafe", "on-secondary-container": "#00587f", "on-secondary": "#ffffff", "surface-tint": "#41617e", "on-surface": "#0b1d2b", "inverse-primary": "#a9caeb", "on-tertiary-fixed": "#00210f", "surface-variant": "#d2e4f8", "inverse-on-surface": "#e7f2ff" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "space-md": "1rem", "space-xs": "0.25rem", "space-xl": "2.5rem", "margin": "2rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "gutter": "1.5rem" }, "fontFamily": { "body-md": ["Cairo"], "label-sm": ["Cairo"], "headline-sm": ["Cairo"], "headline-md": ["Cairo"], "title-md": ["Cairo"], "body-lg": ["Cairo"], "headline-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "label-md": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"] }, "fontSize": { "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }], "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "32px", "fontWeight": "600" }], "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "body-lg": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "headline-lg": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "display-lg-mobile": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["36px", { "lineHeight": "48px", "fontWeight": "700" }] } } } };</script></head><body class="bg-surface font-body-md text-body-md text-on-surface antialiased"><aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-surface-container-low"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface">منظومة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant">السلامة والصحة المهنية OHS</span></div></div><div class="p-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant px-space-sm block mb-space-xs">القوائم التشغيلية</span><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-title-md"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="main-dashboard" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-body-md text-body-md">الرئيسية ولوحات التحكم</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="my-reports-and-guidelines" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment_turned_in</span><span class="font-body-md text-body-md">سجل بلاغاتي والإرشادات</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="incident-management" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">warning</span><span class="font-body-md text-body-md">إدارة بلاغات الحوادث</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-title-md" data-path="risk-assessment" href="{{ route('risk-assessment') }}"><span class="material-symbols-outlined text-[20px]">security</span><span class="font-body-md text-body-md">تقييم المخاطر والوقاية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-officer-panel" href="{{ route('field-safety-dashboard') }}"><span class="material-symbols-outlined text-[20px]">verified_user</span><span class="font-body-md text-body-md">لوحة متابعة السلامة الميدانية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="reports-and-kpis" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">monitoring</span><span class="font-body-md text-body-md">مؤشرات وتقارير الإدارة</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="users-and-permissions" href="{{ route('users-permissions') }}"><span class="material-symbols-outlined text-[20px]">manage_accounts</span><span class="font-body-md text-body-md">المستخدمين والصلاحيات</span></a></nav></div></div><div class="p-space-md bg-surface-container-low"><div class="flex items-center justify-between text-on-surface-variant"><div class="flex flex-col"><span class="font-label-md text-label-md text-on-surface">مصنع الأخشاب - منطقة النشر والتجهيز</span><span class="font-label-sm text-label-sm">معايير ISO 45001</span></div><span class="material-symbols-outlined text-[18px] text-tertiary-container">verified</span></div></div></aside><div class="pr-72"><header class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-on-surface">منظومة السلامة الميدانية</span><span class="inline-flex items-center px-space-sm py-space-xs rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">القطاع الصناعي</span></div><div class="flex items-center gap-space-md"><button class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors relative" type="button"><span class="material-symbols-outlined text-[20px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-error"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface">{{ auth()->user()?->full_name ?? 'م. رامي السيد' }}</span><span class="font-label-sm text-label-sm text-secondary">{{ auth()->user()?->display_title ?? 'مشرف السلامة المهنية' }}</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-16 px-space-lg pb-space-xl bg-surface"><div class="flex flex-col w-full gap-space-lg">
<!-- Header Action Row -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">verified_user</span>
<h1 class="font-headline-md text-headline-md text-on-surface">سجل وتقييم المخاطر والإجراءات الوقائية</h1>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">مصفوفة التحكم الميداني وحصر المخاطر التشغيلية - وحدة الإنتاج الصناعي</p>
</div>
<button class="inline-flex items-center gap-space-xs bg-primary-container hover:bg-secondary text-on-primary px-space-md py-space-sm rounded-lg font-label-lg text-label-lg transition-colors shadow-sm" onclick="document.getElementById('risk-evaluation-form').scrollIntoView({ behavior: 'smooth' })" type="button">
<span class="material-symbols-outlined text-[20px]">add</span>
<span>تسجيل خطر جديد</span>
</button>
</div>
<!-- Metric Overview Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Total Risks -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-secondary"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-on-surface-variant">إجمالي المخاطر المرصودة</span>
<span class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[18px]">inventory_2</span>
</span>
</div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-on-surface">17</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">حالة مسجلة</span>
</div>
<div class="mt-space-xs text-secondary font-label-sm text-label-sm">
        محدّثة وفق آخر جولة تفتيش
      </div>
</div>
<!-- Critical / High Risks -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-error"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-on-surface-variant">مخاطر عالية / حرجة</span>
<span class="w-8 h-8 rounded-lg bg-error-container flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[18px]">warning</span>
</span>
</div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-error">02</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">تتطلب تدخلاً فورياً</span>
</div>
<div class="mt-space-xs text-error font-label-sm text-label-sm">
        قيد خطة العزل الفوري
      </div>
</div>
<!-- Medium Risks -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-secondary-container"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-on-surface-variant">مخاطر متوسطة الأولوية</span>
<span class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[18px]">pending_actions</span>
</span>
</div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-on-surface">07</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">مجدولة للمراجعة</span>
</div>
<div class="mt-space-xs text-secondary font-label-sm text-label-sm">
        مهلة التنفيذ: ٤٨ ساعة
      </div>
</div>
<!-- Low / Controlled Risks -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-tertiary-container"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-on-surface-variant">مخاطر تحت السيطرة</span>
<span class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-tertiary-container">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
</span>
</div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-tertiary-container">08</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">مستقرة ومؤمنة</span>
</div>
<div class="mt-space-xs text-tertiary-container font-label-sm text-label-sm">
        متابعة دورية أسبوعية
      </div>
</div>
</div>
<!-- Operational Context and Matrix Table Section -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 bg-primary-container rounded-sm"></span>
<h2 class="font-title-md text-title-md text-on-surface">مصفوفة سجل المخاطر الميدانية النشطة</h2>
</div>
<div class="flex items-center gap-space-sm text-on-surface-variant">
<span class="font-body-sm text-body-sm">تصفية حسب المستوى:</span>
<select class="bg-surface-container-low text-on-surface font-body-sm text-body-sm rounded-lg px-space-sm py-1 focus:outline-none" id="severityFilter" onchange="filterTable()">
<option value="all">كافة المستويات</option>
<option value="عالية">عالية / حرجة</option>
<option value="متوسطة">متوسطة</option>
<option value="منخفضة">منخفضة</option>
</select>
</div>
</div>
<!-- Table Container -->
<div class="overflow-x-auto">
<table class="w-full text-right align-middle" id="riskTable">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-lg text-label-lg">
<th class="py-space-sm px-space-md font-semibold">المعرف</th>
<th class="py-space-sm px-space-md font-semibold">مصدر الخطر المحتمل</th>
<th class="py-space-sm px-space-md font-semibold">الموقع بالمصنع</th>
<th class="py-space-sm px-space-md font-semibold">مستوى الخطورة</th>
<th class="py-space-sm px-space-md font-semibold">الإجراء الوقائي المعتمد</th>
<th class="py-space-sm px-space-md font-semibold">المسؤول</th>
<th class="py-space-sm px-space-md font-semibold">الحالة</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high font-body-md text-body-md text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low transition-colors" data-severity="عالية">
<td class="py-space-md px-space-md font-semibold text-primary">RSK-101</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-medium text-on-surface">تأريض خزانات السوائل القابلة للاشتعال</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">احتمالية حدوث تفريغ شحنة إلكتروستاتيكية</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">factory</span>
                عنبر التخزين الكيميائي (C-2)
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                عالية (حرجة)
              </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant">
              فحص دورة التأريض النحاسية واستبدال الكابل المتآكل فوراً
            </td>
<td class="py-space-md px-space-md">
<span class="font-medium">م. طارق مصطفى</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant">فريق الصيانة</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-high text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">bolt</span>
                قيد المعالجة
              </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low transition-colors" data-severity="متوسطة">
<td class="py-space-md px-space-md font-semibold text-primary">RSK-102</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-medium text-on-surface">تراكم غبار المواد العضوية</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">انسداد فلاتر الشفط وزيادة خطورة الاحتراق السحابي</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">precision_manufacturing</span>
                وحدة النشر والتقطيع رقم ١
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                متوسطة
              </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant">
              تنظيف الفلاتر وتفعيل منظومة السحب التفريغي المعياري
            </td>
<td class="py-space-md px-space-md">
<span class="font-medium">سالم الدوسي</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant">مشغل الخط</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-low text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                مجدولة غداً
              </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low transition-colors" data-severity="متوسطة">
<td class="py-space-md px-space-md font-semibold text-primary">RSK-103</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-medium text-on-surface">اهتزاز غير طبيعي في ضاغط الهواء</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">خروج مستوى الضوضاء عن المعيار المسموح (85 ديسيبل)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">power</span>
                محطة الطاقة والخدمات المساعدة
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                متوسطة
              </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant">
              تركيب عوازل تخميد الاهتزاز وفحص قواعد التثبيت
            </td>
<td class="py-space-md px-space-md">
<span class="font-medium">محمود الشمري</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant">فني ميكانيكا</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-low text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">tune</span>
                قيد الفحص
              </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low transition-colors" data-severity="منخفضة">
<td class="py-space-md px-space-md font-semibold text-primary">RSK-104</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-medium text-on-surface">تآكل دهان مسارات الرافعات الشوكية</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">احتمالية تداخل مسار المشاة مع المعدات المتحركة</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">warehouse</span>
                مستودع الشحن النهائي (بوابة ٤)
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-tertiary-fixed text-on-tertiary-fixed-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span>
                منخفضة (تحت السيطرة)
              </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant">
              إعادة دهان المسارات بالطلاء الفوسفوري العاكس
            </td>
<td class="py-space-md px-space-md">
<span class="font-medium">عبدالله النجار</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant">الخدمات العامة</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-low text-tertiary-container font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">done_all</span>
                مكتمل
              </span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Simple Footer Summary -->
<div class="flex flex-col sm:flex-row items-center justify-between pt-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span>عرض ٤ من أصل ١٧ خطراً مسجلاً في السجل الميداني</span>
<div class="flex items-center gap-space-xs mt-space-xs sm:mt-0">
<button class="px-space-sm py-1 rounded bg-surface-container-low hover:bg-surface-container-high transition-colors" type="button">السابق</button>
<span class="px-2 font-medium text-on-surface">١</span>
<button class="px-space-sm py-1 rounded bg-surface-container-low hover:bg-surface-container-high transition-colors" type="button">التالي</button>
</div>
</div>
</div>
<!-- Form: Add or Evaluate New Risk -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md" id="risk-evaluation-form">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 bg-secondary rounded-sm"></span>
<div class="flex flex-col">
<h2 class="font-title-md text-title-md text-on-surface">نموذج تقييم ورصد خطر ميداني جديد</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant">إدخال البيانات الأولية لتقدير درجة الخطورة وتحديد الإجراء التصحيحي</span>
</div>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-space-sm py-0.5 rounded">
        نموذج ISO 45001 - F-04
      </span>
</div>
<form class="flex flex-col gap-space-md" onsubmit="handleRiskSubmit(event)">
<!-- Top Row: Source and Location -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="riskSource">
            مصدر الخطر المحتمل
            <span class="text-error">*</span>
</label>
<input class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-secondary transition-all" id="riskSource" placeholder="مثال: تسرب زيت هيدروليكي حول خط التجميع" required="" type="text"/>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="riskLocation">
            الموقع في المصنع
            <span class="text-error">*</span>
</label>
<select class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-secondary transition-all" id="riskLocation" required="">
<option disabled="" selected="" value="">اختر منطقة العمل أو العنبر الميداني</option>
<option value="عنبر التخزين الكيميائي">عنبر التخزين الكيميائي (C-2)</option>
<option value="صالة الإنتاج الرئيسية">صالة الإنتاج الرئيسية (الخط أ)</option>
<option value="وحدة النشر والتقطيع">وحدة النشر والتقطيع</option>
<option value="محطة الطاقة والمحولات">محطة الطاقة والمحولات</option>
<option value="مستودع الشحن النهائي">مستودع الشحن النهائي</option>
</select>
</div>
</div>
<!-- Second Row: Probability and Severity Calculation -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md bg-surface-container-low p-space-md rounded-xl">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="riskProb">تقدير احتمالية الحدوث</label>
<select class="w-full h-10 px-space-md bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary" id="riskProb" onchange="calculateCalculatedSeverity()">
<option value="1">١ - نادرة جداً (سنوياً)</option>
<option selected="" value="2">٢ - محتملة (شهرياً)</option>
<option value="3">٣ - متكررة ومستمرة (يومياً)</option>
</select>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="riskImpact">تقدير شدة الأثر والضرر</label>
<select class="w-full h-10 px-space-md bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary" id="riskImpact" onchange="calculateCalculatedSeverity()">
<option value="1">١ - طفيفة (إسعاف أولي بدون توقف)</option>
<option selected="" value="2">٢ - متوسطة (إصابة علاجية / توقف جزئي)</option>
<option value="3">٣ - حرجة (عجز جسيم / تلف معدة كبرى)</option>
</select>
</div>
<div class="flex flex-col justify-center">
<span class="font-label-sm text-label-sm text-on-surface-variant mb-1">التقييم التلقائي المحسوب:</span>
<div class="flex items-center gap-space-xs p-space-sm rounded-lg bg-surface-container-lowest" id="severityResult">
<span class="material-symbols-outlined text-secondary text-[20px]">info</span>
<span class="font-label-lg text-label-lg text-secondary">درجة الخطورة: متوسطة (٤)</span>
</div>
</div>
</div>
<!-- Third Row: Action, Responsible, and Due Date -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="flex flex-col gap-space-xs md:col-span-2">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="correctiveAction">
            الإجراء الوقائي / التصحيحي المقترح
            <span class="text-error">*</span>
</label>
<input class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-secondary transition-all" id="correctiveAction" placeholder="مثال: وضع حواجز أمان واستخدام مانعات الانزلاق" required="" type="text"/>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="dueDate">
            تاريخ الإنجاز المطلوب
            <span class="text-error">*</span>
</label>
<input class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-secondary transition-all" id="dueDate" required="" type="date"/>
</div>
</div>
<!-- Form Action Buttons -->
<div class="flex items-center justify-end gap-space-sm pt-space-xs">
<button class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low transition-colors" type="reset">
          إلغاء التعبئة
        </button>
<button class="inline-flex items-center gap-space-xs bg-primary-container hover:bg-secondary text-on-primary px-space-lg py-space-sm rounded-lg font-label-lg text-label-lg transition-colors shadow-sm" type="submit">
<span class="material-symbols-outlined text-[18px]">save</span>
<span>حفظ واعتماد في السجل الميداني</span>
</button>
</div>
</form>
</div>
<!-- Notification Banner (Appears on form submit) -->
<div class="hidden items-center justify-between p-space-md bg-tertiary-fixed text-on-tertiary-fixed rounded-xl transition-all shadow-sm" id="successNotice">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-tertiary-container text-[24px]">check_circle</span>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-tertiary-fixed">تم اعتماد تسجيل الخطر بنجاح</span>
<span class="font-body-sm text-body-sm text-on-tertiary-fixed-variant">تم إرسال إشعار فوري لمسؤول الصيانة الميداني ودمجه في جدول الرقابة.</span>
</div>
</div>
<button class="text-on-tertiary-fixed hover:opacity-75" onclick="document.getElementById('successNotice').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
</div>
<script>
  function calculateCalculatedSeverity() {
    const prob = parseInt(document.getElementById('riskProb').value, 10);
    const impact = parseInt(document.getElementById('riskImpact').value, 10);
    const score = prob * impact;
    const container = document.getElementById('severityResult');

    if (score >= 6) {
      container.innerHTML = `
        <span class="material-symbols-outlined text-error text-[20px]">error</span>
        <span class="font-label-lg text-label-lg text-error">درجة الخطورة: عالية / حرجة (${score})</span>
      `;
    } else if (score >= 3) {
      container.innerHTML = `
        <span class="material-symbols-outlined text-secondary text-[20px]">warning</span>
        <span class="font-label-lg text-label-lg text-secondary">درجة الخطورة: متوسطة (${score})</span>
      `;
    } else {
      container.innerHTML = `
        <span class="material-symbols-outlined text-tertiary-container text-[20px]">check_circle</span>
        <span class="font-label-lg text-label-lg text-tertiary-container">درجة الخطورة: منخفضة (${score})</span>
      `;
    }
  }

  function filterTable() {
    const filterValue = document.getElementById('severityFilter').value;
    const rows = document.querySelectorAll('#riskTable tbody tr');

    rows.forEach(row => {
      const severity = row.getAttribute('data-severity');
      if (filterValue === 'all' || severity === filterValue) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  function handleRiskSubmit(e) {
    e.preventDefault();
    const notice = document.getElementById('successNotice');
    notice.classList.remove('hidden');
    notice.classList.add('flex');
    
    // Smooth scroll to notice
    notice.scrollIntoView({ behavior: 'smooth' });

    // Reset input fields
    e.target.reset();
    calculateCalculatedSeverity();
  }
</script></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>