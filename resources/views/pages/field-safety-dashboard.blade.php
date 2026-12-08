<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-error-container": "#93000a", "surface-bright": "#f7f9ff", "tertiary-fixed-dim": "#7ed99e", "primary-fixed": "#cde5ff", "surface-container-highest": "#d2e4f8", "inverse-surface": "#213241", "secondary": "#006590", "error": "#ba1a1a", "on-background": "#0b1d2b", "surface-container-lowest": "#ffffff", "primary-fixed-dim": "#a9caeb", "secondary-container": "#88ceff", "outline-variant": "#c2c7ce", "on-tertiary": "#ffffff", "tertiary-container": "#004223", "on-tertiary-fixed-variant": "#00522d", "surface-container": "#e2efff", "background": "#f7f9ff", "surface-container-low": "#ecf4ff", "secondary-fixed-dim": "#88ceff", "on-primary-fixed-variant": "#284a65", "primary": "#00253d", "on-secondary-fixed-variant": "#004c6e", "on-error": "#ffffff", "surface-dim": "#cadcef", "tertiary-fixed": "#9af6b8", "on-tertiary-container": "#59b47c", "surface": "#f7f9ff", "on-primary-container": "#85a5c5", "on-primary-fixed": "#001d32", "secondary-fixed": "#c8e6ff", "outline": "#73777e", "primary-container": "#183b56", "on-surface-variant": "#42474d", "error-container": "#ffdad6", "tertiary": "#002a14", "on-secondary-fixed": "#001e2f", "on-primary": "#ffffff", "surface-container-high": "#d8eafe", "on-secondary-container": "#00587f", "on-secondary": "#ffffff", "surface-tint": "#41617e", "on-surface": "#0b1d2b", "inverse-primary": "#a9caeb", "on-tertiary-fixed": "#00210f", "surface-variant": "#d2e4f8", "inverse-on-surface": "#e7f2ff" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "space-md": "1rem", "space-xs": "0.25rem", "space-xl": "2.5rem", "margin": "2rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "gutter": "1.5rem" }, "fontFamily": { "body-md": ["Cairo"], "label-sm": ["Cairo"], "headline-sm": ["Cairo"], "headline-md": ["Cairo"], "title-md": ["Cairo"], "body-lg": ["Cairo"], "headline-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "label-md": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"] }, "fontSize": { "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }], "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "32px", "fontWeight": "600" }], "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "body-lg": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "headline-lg": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "display-lg-mobile": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["36px", { "lineHeight": "48px", "fontWeight": "700" }] } } } };</script></head><body class="bg-surface font-body-md text-body-md text-on-surface antialiased"><aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-surface-container-low"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface">منظومة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant">السلامة والصحة المهنية OHS</span></div></div><div class="p-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant px-space-sm block mb-space-xs">القوائم التشغيلية</span><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-title-md"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="main-dashboard" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-body-md text-body-md">الرئيسية ولوحات التحكم</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="my-reports-and-guidelines" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment_turned_in</span><span class="font-body-md text-body-md">سجل بلاغاتي والإرشادات</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="incident-management" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">warning</span><span class="font-body-md text-body-md">إدارة بلاغات الحوادث</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="risk-assessment" href="{{ route('risk-assessment') }}"><span class="material-symbols-outlined text-[20px]">security</span><span class="font-body-md text-body-md">تقييم المخاطر والوقاية</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-title-md" data-path="safety-officer-panel" href="{{ route('field-safety-dashboard') }}"><span class="material-symbols-outlined text-[20px]">verified_user</span><span class="font-body-md text-body-md">لوحة متابعة السلامة الميدانية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="reports-and-kpis" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">monitoring</span><span class="font-body-md text-body-md">مؤشرات وتقارير الإدارة</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="users-and-permissions" href="{{ route('users-permissions') }}"><span class="material-symbols-outlined text-[20px]">manage_accounts</span><span class="font-body-md text-body-md">المستخدمين والصلاحيات</span></a></nav></div></div><div class="p-space-md bg-surface-container-low"><div class="flex items-center justify-between text-on-surface-variant"><div class="flex flex-col"><span class="font-label-md text-label-md text-on-surface">مصنع الأخشاب - منطقة النشر والتجهيز</span><span class="font-label-sm text-label-sm">معايير ISO 45001</span></div><span class="material-symbols-outlined text-[18px] text-tertiary-container">verified</span></div></div></aside><div class="pr-72"><header class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-on-surface">منظومة السلامة الميدانية</span><span class="inline-flex items-center px-space-sm py-space-xs rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">القطاع الصناعي</span></div><div class="flex items-center gap-space-md"><button class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors relative" type="button"><span class="material-symbols-outlined text-[20px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-error"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface">{{ auth()->user()?->full_name ?? 'م. رامي السيد' }}</span><span class="font-label-sm text-label-sm text-secondary">{{ auth()->user()?->display_title ?? 'مشرف السلامة المهنية' }}</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-16 px-space-lg pb-space-xl bg-surface"><div class="flex flex-col w-full gap-space-lg">
<!-- Top Operational Banner & Quick Command Bar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">security</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-md text-headline-md text-on-surface">لوحة متابعة السلامة الميدانية</h1>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-secondary-container/40 text-on-secondary-container font-label-sm text-label-sm">المنشأة الصناعية 4</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">مراقبة الطوارئ وعزل النطاقات التشغيلية وتوثيق إجراءات السلامة المباشرة</p>
</div>
</div>
<div class="flex items-center gap-space-sm flex-wrap">
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-error text-on-error font-label-lg text-label-lg transition-colors hover:bg-error/90 shadow-sm cursor-pointer" id="btn-quick-alert" type="button">
<span class="material-symbols-outlined text-[18px]">campaign</span>
<span>إرسال إشعار سلامة سريع</span>
</button>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg transition-colors hover:bg-primary transition-all shadow-sm cursor-pointer" id="btn-add-statement" type="button">
<span class="material-symbols-outlined text-[18px]">note_add</span>
<span>تسجيل إفادة سلامة</span>
</button>
</div>
</div>
<!-- KPI Industrial Metric Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Active Security Events -->
<div class="relative bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between overflow-hidden">
<div class="absolute right-0 top-0 bottom-0 w-1.5 bg-error"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-lg text-label-lg text-on-surface-variant">حالات الطوارئ النشطة</span>
<span class="w-8 h-8 rounded-lg bg-error-container/60 text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">e911_emergency</span>
</span>
</div>
<div class="flex items-baseline justify-between">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-error">2</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">مواقع قيد العزل والتأمين</span>
</div>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm">عالي الاستجابة</span>
</div>
<div class="w-full bg-surface-container-high h-1.5 rounded-full mt-space-md overflow-hidden">
<div class="bg-error h-full rounded-full" style="width: 50%;"></div>
</div>
</div>
<!-- Security Interventions -->
<div class="relative bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between overflow-hidden">
<div class="absolute right-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-lg text-label-lg text-on-surface-variant">بلاغات تم التدخل فيها ميدانياً</span>
<span class="w-8 h-8 rounded-lg bg-secondary-container/40 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">policy</span>
</span>
</div>
<div class="flex items-baseline justify-between">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-on-surface">5</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">بلاغ خلال وردية اليوم</span>
</div>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-surface-container text-secondary font-label-sm text-label-sm">مستقر وموثق</span>
</div>
<div class="w-full bg-surface-container-high h-1.5 rounded-full mt-space-md overflow-hidden">
<div class="bg-secondary h-full rounded-full" style="width: 82%;"></div>
</div>
</div>
<!-- Completed Inspection Patrols -->
<div class="relative bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between overflow-hidden">
<div class="absolute right-0 top-0 bottom-0 w-1.5 bg-tertiary-container"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-lg text-label-lg text-on-surface-variant">جولات التفتيش المكتملة اليوم</span>
<span class="w-8 h-8 rounded-lg bg-surface-container-high text-tertiary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">verified</span>
</span>
</div>
<div class="flex items-baseline justify-between">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-on-surface">3</span>
<span class="font-title-md text-title-md text-on-surface-variant">/ 4</span>
<span class="font-label-sm text-label-sm text-on-surface-variant mr-1">جولات تفتيش دورية</span>
</div>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">باقي جولة المساء</span>
</div>
<div class="w-full bg-surface-container-high h-1.5 rounded-full mt-space-md overflow-hidden">
<div class="bg-tertiary-container h-full rounded-full" style="width: 75%;"></div>
</div>
</div>
</div>
<!-- Industrial Facility Security Operations Visual Insight -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col lg:flex-row items-center gap-space-lg">
<div class="w-full lg:w-1/3 flex flex-col gap-space-xs">
<div class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary">
<span class="material-symbols-outlined text-[18px]">satellite_alt</span>
<span>مراقبة مناطق التخزين وخطوط الإنتاج</span>
</div>
<h2 class="font-title-md text-title-md text-on-surface">حالة مناطق التخزين والإنتاج ومسارات الإخلاء</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">
        يتم التنسيق التلقائي مع حساسات الدخان ودرجة الحرارة، وكاميرات المراقبة المحيطية لنقاط العبور الرئيسية في مصنع الأخشاب على مدار الساعة.
      </p>
<div class="mt-space-sm flex items-center gap-space-md text-body-sm">
<div class="flex items-center gap-space-xs">
<span class="w-2.5 h-2.5 rounded-full bg-tertiary-container"></span>
<span class="text-on-surface-variant">مخارج طوارئ مفتوحة: 9</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="w-2.5 h-2.5 rounded-full bg-error"></span>
<span class="text-on-surface-variant">مناطق موقوفة: 2</span>
</div>
</div>
</div>
<!-- Visual Status Grid -->
<div class="w-full lg:w-2/3 grid grid-cols-2 sm:grid-cols-4 gap-space-sm">
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">منطقة النشر الرئيسية</span>
<span class="font-label-lg text-label-lg text-error flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">lock</span>
          إيقاف تشغيلي لأعمال صيانة
        </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">منطقة مؤمنة بشريط تحذيري</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">منطقة التجفيف وشفط الغبار</span>
<span class="font-label-lg text-label-lg text-on-secondary-fixed-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">do_not_disturb_on</span>
          عزل فني مستمر
        </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">تحت إشراف السلامة</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">مخزن الدهانات والمواد اللاصقة</span>
<span class="font-label-lg text-label-lg text-on-tertiary-container flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
          تصريح دخول نشط
        </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">مراقبة حية بالكاميرات</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">منطقة تحميل الألواح</span>
<span class="font-label-lg text-label-lg text-on-tertiary-container flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
          انسيابية طبيعية
        </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">تدقيق بطاقات التعريف</span>
</div>
</div>
</div>
<!-- Two Column Layout: Main Incident Table & Field Tasks Checklist -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Incident Table: 8 Columns -->
<div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary-container text-[24px]">assignment_late</span>
<h2 class="font-title-md text-title-md text-on-surface">سجل الحوادث والملاحظات الميدانية</h2>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">3 حوادث خاضعة للإجراء</span>
</div>
<!-- Responsive Table Container -->
<div class="w-full overflow-x-auto">
<table class="w-full text-right border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface">
<th class="py-space-sm px-space-md font-label-md text-label-md rounded-r-lg">الواقعة والوصف الإجرائي</th>
<th class="py-space-sm px-space-md font-label-md text-label-md">التاريخ والوقت</th>
<th class="py-space-sm px-space-md font-label-md text-label-md">الموقع الميداني</th>
<th class="py-space-sm px-space-md font-label-md text-label-md">مستوى الخطورة</th>
<th class="py-space-sm px-space-md font-label-md text-label-md">الحالة الميدانية</th>
<th class="py-space-sm px-space-md font-label-md text-label-md rounded-l-lg text-center">إجراء</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high font-body-sm text-body-sm text-on-surface">
<!-- Row 1: Gas Leak -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-md font-label-lg text-label-lg">
<div class="flex flex-col">
<span class="text-on-surface font-title-md text-title-md">تطاير غبار خشب كثيف</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">إخلاء عاجل وتأمين مسار البوابة الشرقية</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant">
                10:15 ص<br/>اليوم
              </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md text-on-surface">عنبر النشر والتقطيع B</span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">warning</span>
                  حرجة / قصوى
                </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-surface-container text-error font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-error animate-ping"></span>
                  منطقة مطوقة ومعزولة
                </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-center">
<button class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" title="استعراض التفاصيل" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_left</span>
</button>
</td>
</tr>
<!-- Row 2: Steam Valve Malfunction -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="text-on-surface font-title-md text-title-md">انسداد مجرى شفط نشارة الخشب</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">تراكم نشارة الخشب داخل مجرى الشفط يتطلب إيقاف الماكينة وعزل المنطقة</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant">
                08:40 ص<br/>اليوم
              </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md text-on-surface">غرفة المولدات 2</span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-surface-container text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">tune</span>
                  متوسطة
                </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">shield</span>
                  تأمين مسار الصيانة
                </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-center">
<button class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" title="استعراض التفاصيل" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_left</span>
</button>
</td>
</tr>
<!-- Row 3: Unauthorized Access Attempt -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="text-on-surface font-title-md text-title-md">دخول بدون تصريح عمل ساخن</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">دخول ورشة الدهانات بدون تصريح عمل ساخن</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant">
                07:10 ص<br/>اليوم
              </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md text-on-surface">ورشة الدهانات والمواد اللاصقة</span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-surface-container text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">priority_high</span>
                  متوسطة - إجرائية
                </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-surface-container text-on-tertiary-container font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">done_all</span>
                  تم التحفظ والتحقق
                </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-center">
<button class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" title="استعراض التفاصيل" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_left</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<div class="flex items-center justify-between pt-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span>عرض الحوادث الحرجة المسجلة وفق معيار السلامة والصحة المهنية ISO 45001</span>
<button class="text-secondary hover:underline flex items-center gap-1 font-label-md text-label-md" type="button">
<span>سجل الأرشيف الكامل</span>
<span class="material-symbols-outlined text-[16px]">arrow_back</span>
</button>
</div>
</div>
<!-- Security Tasks & Procedures Checklist: 4 Columns -->
<div class="lg:col-span-4 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary-container text-[24px]">checklist</span>
<h2 class="font-title-md text-title-md text-on-surface">قائمة المهام والإجراءات الميدانية</h2>
</div>
<span class="font-label-sm text-label-sm px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface-variant" id="task-counter">1 من 3 مكتمل</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
        المهام العاجلة الموكلة لوردية السلامة الحالية:
      </p>
<!-- Checklist Items -->
<div class="flex flex-col gap-space-sm" id="security-tasks-list">
<!-- Task Item 1 -->
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer select-none">
<input checked="" class="task-checkbox mt-1 w-4 h-4 rounded text-primary-container focus:ring-secondary accent-primary-container cursor-pointer" type="checkbox"/>
<div class="flex flex-col">
<span class="task-label font-label-lg text-label-lg text-on-surface line-through text-on-surface-variant/70">تأمين مخارج الطوارئ وإقفال المعابر الفرعية</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">البوابة الشرقية ومنفذ الشاحنات الخارجي</span>
</div>
</label>
<!-- Task Item 2 -->
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer select-none">
<input class="task-checkbox mt-1 w-4 h-4 rounded text-primary-container focus:ring-secondary accent-primary-container cursor-pointer" type="checkbox"/>
<div class="flex flex-col">
<span class="task-label font-label-lg text-label-lg text-on-surface">فحص كاميرات مراقبة مخزن الدهانات والمواد اللاصقة</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">التأكد من زوايا الرؤية ومستشعرات الحركة</span>
</div>
</label>
<!-- Task Item 3 -->
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer select-none">
<input class="task-checkbox mt-1 w-4 h-4 rounded text-primary-container focus:ring-secondary accent-primary-container cursor-pointer" type="checkbox"/>
<div class="flex flex-col">
<span class="task-label font-label-lg text-label-lg text-on-surface">التأكد من خلو ممرات الإخلاء من أي عوائق صناعية</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">الممر المركزي المؤدي إلى نقاط التجمع 1 و 2</span>
</div>
</label>
</div>
<!-- Add New Quick Security Instruction -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-space-xs mt-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">info</span>
<span>إرشاد تشغيلي مباشر</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">
          يُحظر فك الشريط التحذيري الأصفر عن عنبر النشر والتقطيع B إلا بعد صدور تقرير القراءة الصفرية للغبار الخشبي المتراكم من ضابط السلامة.
        </p>
</div>
</div>
</div>
<!-- Interactive Quick Alert Modal (Hidden by default) -->
<div class="fixed inset-0 bg-primary/40 backdrop-blur-sm z-50 flex items-center justify-center p-space-md hidden" id="quick-alert-modal">
<div class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-lg shadow-xl flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm text-error">
<span class="material-symbols-outlined text-[24px]">notification_important</span>
<h3 class="font-title-md text-title-md text-on-surface">بث إشعار سلامة ميداني فوري</h3>
</div>
<button class="text-on-surface-variant hover:text-on-surface p-1 rounded-lg" id="close-modal-btn" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<div class="flex flex-col gap-space-sm">
<label class="font-label-lg text-label-lg text-on-surface">نطاق الإشعار والمستهدفين</label>
<select class="w-full h-10 px-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border-0 focus:ring-2 focus:ring-secondary outline-none">
<option>جميع فرق الطوارئ ومسؤولي السلامة (عام)</option>
<option>فريق حراسة البوابات ومنافذ الدخول</option>
<option>مشرفي خطوط الإنتاج - المنشأة 4</option>
</select>
<label class="font-label-lg text-label-lg text-on-surface mt-space-xs">نص التحذير العاجل</label>
<textarea class="w-full p-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border-0 focus:ring-2 focus:ring-secondary outline-none resize-none" placeholder="اكتب ملخص الإجراء الميداني المطلوب تنفيذه حالاً..." rows="3"></textarea>
</div>
<div class="flex items-center justify-end gap-space-sm pt-space-xs">
<button class="px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors" id="cancel-modal-btn" type="button">
          إلغاء
        </button>
<button class="px-space-md py-space-sm rounded-lg bg-error text-on-error font-label-lg text-label-lg hover:bg-error/90 transition-colors" id="submit-alert-btn" type="button">
          تأكيد وإرسال الإشعار
        </button>
</div>
</div>
</div>
<!-- Interactive Statement Recording Modal (Hidden by default) -->
<div class="fixed inset-0 bg-primary/40 backdrop-blur-sm z-50 flex items-center justify-center p-space-md hidden" id="statement-modal">
<div class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-lg shadow-xl flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm text-primary-container">
<span class="material-symbols-outlined text-[24px]">assignment_turned_in</span>
<h3 class="font-title-md text-title-md text-on-surface">تسجيل إفادة سلامة رسمية</h3>
</div>
<button class="text-on-surface-variant hover:text-on-surface p-1 rounded-lg" id="close-statement-btn" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<div class="flex flex-col gap-space-sm">
<label class="font-label-lg text-label-lg text-on-surface">رقم الحادث أو الواقعة المرتبطة</label>
<select class="w-full h-10 px-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border-0 focus:ring-2 focus:ring-secondary outline-none">
<option>تطاير غبار خشب كثيف - عنبر النشر والتقطيع B</option>
<option>انسداد مجرى شفط النشارة - منطقة الصنفرة 2</option>
<option>دخول بدون تصريح عمل ساخن - ورشة الدهانات</option>
<option>واقعة جديدة غير مدرجة</option>
</select>
<label class="font-label-lg text-label-lg text-on-surface mt-space-xs">اسم الشاهد أو الشخص المدلي بالإفادة</label>
<input class="w-full h-10 px-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border-0 focus:ring-2 focus:ring-secondary outline-none" placeholder="الاسم والرقم الوظيفي" type="text"/>
<label class="font-label-lg text-label-lg text-on-surface mt-space-xs">ملخص الإفادة والتدابير المتخذة</label>
<textarea class="w-full p-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border-0 focus:ring-2 focus:ring-secondary outline-none resize-none" placeholder="تدوين نص الإفادة الميدانية وإجراءات الضبط المتخذة..." rows="3"></textarea>
</div>
<div class="flex items-center justify-end gap-space-sm pt-space-xs">
<button class="px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors" id="cancel-statement-btn" type="button">
          إلغاء
        </button>
<button class="px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-colors" id="save-statement-btn" type="button">
          حفظ وتوثيق الإفادة
        </button>
</div>
</div>
</div>
<!-- Notification Toast feedback container -->
<div class="fixed bottom-6 left-6 z-50 bg-primary-container text-on-primary px-space-md py-space-sm rounded-lg shadow-lg flex items-center gap-space-sm transition-all duration-300 opacity-0 pointer-events-none translate-y-2" id="toast-message">
<span class="material-symbols-outlined text-[20px]" id="toast-icon">check_circle</span>
<span class="font-body-md text-body-md" id="toast-text">تم تنفيذ الإجراء بنجاح</span>
</div>
</div>
<script>
  (function() {
    // Task Checklist Progress Handler
    const checkboxes = document.querySelectorAll('.task-checkbox');
    const counterBadge = document.getElementById('task-counter');

    function updateTaskStatus() {
      let completed = 0;
      checkboxes.forEach(cb => {
        const textSpan = cb.parentElement.querySelector('.task-label');
        if (cb.checked) {
          completed++;
          textSpan.classList.add('line-through', 'text-on-surface-variant/70');
        } else {
          textSpan.classList.remove('line-through', 'text-on-surface-variant/70');
        }
      });
      if (counterBadge) {
        counterBadge.textContent = completed + ' من ' + checkboxes.length + ' مكتمل';
      }
    }

    checkboxes.forEach(cb => {
      cb.addEventListener('change', updateTaskStatus);
    });

    // Toast Notification System
    const toast = document.getElementById('toast-message');
    const toastText = document.getElementById('toast-text');
    const toastIcon = document.getElementById('toast-icon');

    function showToast(message, icon = 'check_circle', isError = false) {
      if (!toast) return;
      toastText.textContent = message;
      toastIcon.textContent = icon;
      if (isError) {
        toast.classList.remove('bg-primary-container');
        toast.classList.add('bg-error');
      } else {
        toast.classList.remove('bg-error');
        toast.classList.add('bg-primary-container');
      }
      toast.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-2');
      setTimeout(() => {
        toast.classList.add('opacity-0', 'pointer-events-none', 'translate-y-2');
      }, 3500);
    }

    // Modal Control: Quick Alert
    const btnQuickAlert = document.getElementById('btn-quick-alert');
    const alertModal = document.getElementById('quick-alert-modal');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const cancelModalBtn = document.getElementById('cancel-modal-btn');
    const submitAlertBtn = document.getElementById('submit-alert-btn');

    if (btnQuickAlert && alertModal) {
      btnQuickAlert.addEventListener('click', () => {
        alertModal.classList.remove('hidden');
      });

      const hideAlertModal = () => {
        alertModal.classList.add('hidden');
      };

      if (closeModalBtn) closeModalBtn.addEventListener('click', hideAlertModal);
      if (cancelModalBtn) cancelModalBtn.addEventListener('click', hideAlertModal);

      if (submitAlertBtn) {
        submitAlertBtn.addEventListener('click', () => {
          hideAlertModal();
          showToast('تم بث الإشعار العاجل إلى جميع نقاط المراقبة', 'campaign', true);
        });
      }
    }

    // Modal Control: Security Statement
    const btnAddStatement = document.getElementById('btn-add-statement');
    const statementModal = document.getElementById('statement-modal');
    const closeStatementBtn = document.getElementById('close-statement-btn');
    const cancelStatementBtn = document.getElementById('cancel-statement-btn');
    const saveStatementBtn = document.getElementById('save-statement-btn');

    if (btnAddStatement && statementModal) {
      btnAddStatement.addEventListener('click', () => {
        statementModal.classList.remove('hidden');
      });

      const hideStatementModal = () => {
        statementModal.classList.add('hidden');
      };

      if (closeStatementBtn) closeStatementBtn.addEventListener('click', hideStatementModal);
      if (cancelStatementBtn) cancelStatementBtn.addEventListener('click', hideStatementModal);

      if (saveStatementBtn) {
        saveStatementBtn.addEventListener('click', () => {
          hideStatementModal();
          showToast('تم تدوين وحفظ الإفادة في السجل الرسمي للمنشأة 4', 'verified_user');
        });
      }
    }
  })();
</script></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>