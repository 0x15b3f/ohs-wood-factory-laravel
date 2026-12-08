<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-error-container": "#93000a", "surface-bright": "#f7f9ff", "tertiary-fixed-dim": "#7ed99e", "primary-fixed": "#cde5ff", "surface-container-highest": "#d2e4f8", "inverse-surface": "#213241", "secondary": "#006590", "error": "#ba1a1a", "on-background": "#0b1d2b", "surface-container-lowest": "#ffffff", "primary-fixed-dim": "#a9caeb", "secondary-container": "#88ceff", "outline-variant": "#c2c7ce", "on-tertiary": "#ffffff", "tertiary-container": "#004223", "on-tertiary-fixed-variant": "#00522d", "surface-container": "#e2efff", "background": "#f7f9ff", "surface-container-low": "#ecf4ff", "secondary-fixed-dim": "#88ceff", "on-primary-fixed-variant": "#284a65", "primary": "#00253d", "on-secondary-fixed-variant": "#004c6e", "on-error": "#ffffff", "surface-dim": "#cadcef", "tertiary-fixed": "#9af6b8", "on-tertiary-container": "#59b47c", "surface": "#f7f9ff", "on-primary-container": "#85a5c5", "on-primary-fixed": "#001d32", "secondary-fixed": "#c8e6ff", "outline": "#73777e", "primary-container": "#183b56", "on-surface-variant": "#42474d", "error-container": "#ffdad6", "tertiary": "#002a14", "on-secondary-fixed": "#001e2f", "on-primary": "#ffffff", "surface-container-high": "#d8eafe", "on-secondary-container": "#00587f", "on-secondary": "#ffffff", "surface-tint": "#41617e", "on-surface": "#0b1d2b", "inverse-primary": "#a9caeb", "on-tertiary-fixed": "#00210f", "surface-variant": "#d2e4f8", "inverse-on-surface": "#e7f2ff" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "space-md": "1rem", "space-xs": "0.25rem", "space-xl": "2.5rem", "margin": "2rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "gutter": "1.5rem" }, "fontFamily": { "body-md": ["Cairo"], "label-sm": ["Cairo"], "headline-sm": ["Cairo"], "headline-md": ["Cairo"], "title-md": ["Cairo"], "body-lg": ["Cairo"], "headline-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "label-md": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"] }, "fontSize": { "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }], "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "32px", "fontWeight": "600" }], "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "body-lg": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "headline-lg": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "display-lg-mobile": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["36px", { "lineHeight": "48px", "fontWeight": "700" }] } } } };</script></head><body class="bg-surface font-body-md text-body-md text-on-surface antialiased"><aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-surface-container-low"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface">منظومة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant">السلامة والصحة المهنية OHS</span></div></div><div class="p-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant px-space-sm block mb-space-xs">القوائم التشغيلية</span><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-title-md"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="main-dashboard" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-body-md text-body-md">الرئيسية ولوحات التحكم</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-title-md" data-path="my-reports-and-guidelines" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment_turned_in</span><span class="font-body-md text-body-md">سجل بلاغاتي والإرشادات</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="incident-management" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">warning</span><span class="font-body-md text-body-md">إدارة بلاغات الحوادث</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="risk-assessment" href="{{ route('risk-assessment') }}"><span class="material-symbols-outlined text-[20px]">security</span><span class="font-body-md text-body-md">تقييم المخاطر والوقاية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-officer-panel" href="{{ route('field-safety-dashboard') }}"><span class="material-symbols-outlined text-[20px]">verified_user</span><span class="font-body-md text-body-md">لوحة متابعة السلامة الميدانية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="reports-and-kpis" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">monitoring</span><span class="font-body-md text-body-md">مؤشرات وتقارير الإدارة</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="users-and-permissions" href="{{ route('users-permissions') }}"><span class="material-symbols-outlined text-[20px]">manage_accounts</span><span class="font-body-md text-body-md">المستخدمين والصلاحيات</span></a></nav></div></div><div class="p-space-md bg-surface-container-low"><div class="flex items-center justify-between text-on-surface-variant"><div class="flex flex-col"><span class="font-label-md text-label-md text-on-surface">مصنع الأخشاب - منطقة النشر والتجهيز</span><span class="font-label-sm text-label-sm">معايير ISO 45001</span></div><span class="material-symbols-outlined text-[18px] text-tertiary-container">verified</span></div></div></aside><div class="pr-72"><header class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-on-surface">منظومة السلامة الميدانية</span><span class="inline-flex items-center px-space-sm py-space-xs rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">القطاع الصناعي</span></div><div class="flex items-center gap-space-md"><button class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors relative" type="button"><span class="material-symbols-outlined text-[20px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-error"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface">{{ auth()->user()?->full_name ?? 'م. رامي السيد' }}</span><span class="font-label-sm text-label-sm text-secondary">{{ auth()->user()?->display_title ?? 'مشرف السلامة المهنية' }}</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-16 px-space-lg pb-space-xl bg-surface"><div class="flex flex-col w-full">
<!-- Top Operational Banner & User Context -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md py-space-md mb-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span>بوابة الموظف الميداني</span>
<span>/</span>
<span class="text-secondary font-label-md">إدارة السلامة والصحة المهنية</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary">سجل بلاغاتي وإرشادات السلامة</h1>
<p class="font-body-md text-body-md text-on-surface-variant">متابعة دقيقة لحالة البلاغات المسجلة من قبلك والاطلاع على تعليمات السلامة الصناعية المعتمدة (ISO 45001).</p>
</div>
<div class="flex items-center gap-space-sm self-start md:self-auto">
<button class="bg-primary hover:bg-secondary text-on-primary font-label-lg text-label-lg px-space-lg py-space-sm rounded-lg flex items-center gap-space-xs transition-colors shadow-sm" onclick="document.getElementById('new-incident-modal').classList.remove('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span>تسجيل بلاغ جديد</span>
</button>
</div>
</div>
<!-- Operational Alert Box -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm mb-space-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">campaign</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-primary">تنبيه فني تشغيلي مجدول لليوم</span>
<span class="px-space-xs py-0.5 rounded-lg bg-surface-container-high text-secondary font-label-sm text-label-sm">الوردية الصباحية</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">تجري اليوم فرق الصيانة الدورية فحصاً شاملاً لطفايات الحريق وأجراس الإنذار في قطاع الإنتاج رقم ٤ من الساعة ١٠:٠٠ صباحاً وحتى ١٢:٠٠ ظهراً. يرجى إبقاء المسارات خالية.</p>
</div>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant text-label-sm font-label-sm shrink-0 self-end md:self-auto bg-surface-container-low px-space-sm py-space-xs rounded-lg">
<span class="material-symbols-outlined text-[16px] text-secondary">schedule</span>
<span>محدث اليوم ٠٨:١٥ ص</span>
</div>
</div>
<!-- Industrial Metric Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-space-xl">
<!-- Total Reports -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between transition-colors">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-title-md text-title-md text-on-surface">إجمالي بلاغاتي المرفوعة</span>
<div class="w-8 h-8 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">assignment</span>
</div>
</div>
<div class="flex items-baseline justify-between pt-space-xs">
<span class="font-display-lg text-display-lg text-primary">٤</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">خلال هذا العام التشغيلي</span>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-sm flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">الامتثال لرفع الملاحظات</span>
<span class="font-label-md text-label-md text-secondary font-bold">١٠٠٪ مكتمل</span>
</div>
</div>
<!-- Under Review -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between transition-colors">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-title-md text-title-md text-on-surface">قيد المراجعة والمعاينة</span>
<div class="w-8 h-8 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">pending_actions</span>
</div>
</div>
<div class="flex items-baseline justify-between pt-space-xs">
<span class="font-display-lg text-display-lg text-primary">١</span>
<span class="font-label-sm text-label-sm px-space-xs py-0.5 rounded-lg bg-surface-container-high text-primary font-semibold">بانتظار المعاينة الفنية</span>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-sm flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">مشرف الموقع المكلف</span>
<span class="font-label-md text-label-md text-primary font-medium">م. رامي السيد</span>
</div>
</div>
<!-- Closed / Resolved -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between transition-colors">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-title-md text-title-md text-on-surface">تمت المعالجة والإغلاق</span>
<div class="w-8 h-8 rounded-lg bg-surface-container-high text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
</div>
</div>
<div class="flex items-baseline justify-between pt-space-xs">
<span class="font-display-lg text-display-lg text-primary">٣</span>
<span class="font-label-sm text-label-sm text-secondary font-semibold">تم اتخاذ الإجراء الوقائي</span>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-sm flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">متوسط وقت المعالجة</span>
<span class="font-label-md text-label-md text-primary font-medium">٢٤ ساعة</span>
</div>
</div>
</div>
<!-- Incident Reports Ledger Table Section -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm mb-space-xl">
<div class="flex flex-col md:flex-row md:items-center justify-between pb-space-md gap-space-sm">
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-primary">سجل البلاغات الميدانية الخاصة بي</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant">قائمة بجميع البلاغات والحوادث العارضة المسجلة لتوثيق إجراءات السلامة بالمصنع</span>
</div>
<div class="flex items-center gap-space-sm">
<div class="relative">
<span class="material-symbols-outlined absolute right-space-sm top-2.5 text-[18px] text-on-surface-variant">search</span>
<input class="h-10 pr-9 pl-space-md bg-surface text-on-surface font-body-sm text-body-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary w-64 placeholder:text-on-surface-variant" placeholder="البحث برقم البلاغ أو الموقع..." type="text"/>
</div>
<button class="h-10 px-space-md bg-surface hover:bg-surface-container-high text-on-surface-variant rounded-lg flex items-center gap-space-xs font-label-md text-label-md transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
<span>تصفية</span>
</button>
</div>
</div>
<!-- Table Container -->
<div class="overflow-x-auto w-full">
<table class="w-full text-right">
<thead>
<tr class="bg-surface text-primary font-title-md text-title-md">
<th class="py-space-sm px-space-md">رقم البلاغ</th>
<th class="py-space-sm px-space-md">نوع الحادث / الملاحظة</th>
<th class="py-space-sm px-space-md">الموقع الميداني</th>
<th class="py-space-sm px-space-md">تاريخ التسجيل</th>
<th class="py-space-sm px-space-md">مستوى الخطورة</th>
<th class="py-space-sm px-space-md">الحالة التشغيلية</th>
<th class="py-space-sm px-space-md text-center">الإجراء</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<!-- Row 1: Active Under Review -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md font-label-lg text-label-lg text-primary">
              ح-٢٠٢٤-٠٨٦
            </td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">التواء معصم طفيف أثناء الرفع اليدوي</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">إصابة عمل عارضة أثناء مناولة ألواح خشبية</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">خط صنفرة وتجهيز الألواح - المحطة ب</span>
</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">
              ١٤ أكتوبر ٢٠٢٤
            </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-high text-primary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                متوسط
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px]">autorenew</span>
                قيد المراجعة والمعاينة
              </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-md py-space-xs bg-surface-container text-secondary hover:bg-secondary hover:text-on-secondary rounded-lg font-label-sm text-label-sm font-semibold transition-colors" onclick="showDetailsModal('ح-٢٠٢٤-٠٨٦', 'التواء معصم أثناء الرفع', 'خط صنفرة وتجهيز الألواح - المحطة ب', '١٤ أكتوبر ٢٠٢٤', 'قيد التحقق من تطبيق وضعيات الرفع السليمة وتوفير عربات هيدروليكية إضافية.')" type="button">
                عرض التفاصيل
              </button>
</td>
</tr>
<!-- Row 2: Closed Near Miss -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md font-label-lg text-label-lg text-primary">
              ح-٢٠٢٤-٠٧٩
            </td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">تسريب زيت هيدروليكي بأرضية الممر</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">حادث وشيك (Near Miss) - خطر انزلاق</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">مستودع الخامات - البوابة ٤</span>
</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">
              ٠٢ أكتوبر ٢٠٢٤
            </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                مرتفع
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-high text-secondary font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px]">task_alt</span>
                تمت المعالجة والإغلاق
              </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-md py-space-xs bg-surface-container text-secondary hover:bg-secondary hover:text-on-secondary rounded-lg font-label-sm text-label-sm font-semibold transition-colors" onclick="showDetailsModal('ح-٢٠٢٤-٠٧٩', 'تسريب زيت هيدروليكي', 'مستودع الخامات - البوابة ٤', '٠٢ أكتوبر ٢٠٢٤', 'تم تنظيف الموقع فوراً بواسطة مادة ماصة وفحص خرطوم الرافعة الشوكية رقم ١٢ وتغيير الحشوات.')" type="button">
                عرض التفاصيل
              </button>
</td>
</tr>
<!-- Row 3: Closed Minor -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md font-label-lg text-label-lg text-primary">
              ح-٢٠٢٤-٠٥١
            </td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">تلف زر التوقف الاضطراري (E-Stop)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">ملاحظة صيانة وسلامة معدات صناعية</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">ورشة تقطيع الألواح رقم ٣</span>
</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">
              ١٨ أغسطس ٢٠٢٤
            </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                منخفض
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-high text-secondary font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px]">task_alt</span>
                تمت المعالجة والإغلاق
              </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-md py-space-xs bg-surface-container text-secondary hover:bg-secondary hover:text-on-secondary rounded-lg font-label-sm text-label-sm font-semibold transition-colors" onclick="showDetailsModal('ح-٢٠٢٤-٠٥١', 'تلف زر التوقف الاضطراري', 'ورشة تقطيع الألواح رقم ٣', '١٨ أغسطس ٢٠٢٤', 'قام فريق الصيانة الكهربائية باستبدال المفتاح بالكامل وإعادة معايرة الحساسات خلال ساعتين.')" type="button">
                عرض التفاصيل
              </button>
</td>
</tr>
<!-- Row 4: Closed PPE -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md font-label-lg text-label-lg text-primary">
              ح-٢٠٢٤-٠٢٢
            </td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">نقص قفازات حرارية عازلة بالموقع</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">طلب توفير معدات وقاية شخصية معتمدة</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">منطقة التجفيف الحراري للأخشاب</span>
</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">
              ٠٥ مايو ٢٠٢٤
            </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                منخفض
              </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-high text-secondary font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px]">task_alt</span>
                تمت المعالجة والإغلاق
              </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-md py-space-xs bg-surface-container text-secondary hover:bg-secondary hover:text-on-secondary rounded-lg font-label-sm text-label-sm font-semibold transition-colors" onclick="showDetailsModal('ح-٢٠٢٤-٠٢٢', 'نقص قفازات حرارية عازلة', 'منطقة التجفيف الحراري للأخشاب', '٠٥ مايو ٢٠٢٤', 'تم صرف دفعة جديدة من القفازات ذات المواصفات القياسية وتحديث سجل مخزون معدات السلامة.')" type="button">
                عرض التفاصيل
              </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Pagination & Counter -->
<div class="flex items-center justify-between pt-space-lg text-on-surface-variant font-label-sm text-label-sm">
<span>عرض ٤ من أصل ٤ بلاغات مسجلة</span>
<div class="flex items-center gap-space-xs">
<button class="w-8 h-8 rounded-lg bg-surface-container text-outline flex items-center justify-center cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
<span class="w-8 h-8 rounded-lg bg-primary text-on-primary flex items-center justify-center font-bold">١</span>
<button class="w-8 h-8 rounded-lg bg-surface-container text-outline flex items-center justify-center cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[16px]">chevron_left</span>
</button>
</div>
</div>
</div>
<!-- General Safety Protocols & Guidelines Section -->
<div class="mb-space-xl">
<div class="flex flex-col gap-space-xs mb-space-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[22px]">health_and_safety</span>
<h2 class="font-headline-sm text-headline-sm text-primary">إرشادات وقواعد السلامة المهنية العامة</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">الالتزام الصارم بهذه المعايير يضمن بيئة عمل تقلل الحوادث والإصابات المهنية إلى أدنى حد ممكن.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Card 1: PPE -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-secondary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[28px]">hardware</span>
</div>
<h3 class="font-title-md text-title-md text-primary mb-space-xs">مهمات الوقاية الشخصية (PPE)</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">ارتداء خوذة الأمان، الحذاء المقاوم للصدمات، النظارات الواقية، وسدادات الأذن إلزامي قبل الدخول لأي منطقة تشغيلية.</p>
</div>
<ul class="space-y-space-xs pt-space-sm bg-surface rounded-lg p-space-sm">
<li class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
<span>تأكد من سلامة الخوذة وخلوها من الشقوق</span>
</li>
<li class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
<span>استبدل القفازات الممزقة فوراً من المشرف</span>
</li>
</ul>
</div>
<!-- Card 2: Evacuation Protocol -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-secondary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[28px]">exit_to_app</span>
</div>
<h3 class="font-title-md text-title-md text-primary mb-space-xs">بروتوكول الإخلاء والطوارئ</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">عند سماع جرس الإنذار المستمر، أوقف الآلة فوراً وتوجه بهدوء عبر مخارج الطوارئ المضيئة إلى نقطة التجمع الخارجية رقم ٢.</p>
</div>
<ul class="space-y-space-xs pt-space-sm bg-surface rounded-lg p-space-sm">
<li class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
<span>لا تستخدم المصاعد أثناء حالات الطوارئ</span>
</li>
<li class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
<span>انتظر النداء بالأسماء في نقطة التجمع المحددة</span>
</li>
</ul>
</div>
<!-- Card 3: Workplace Pathways -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-secondary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[28px]">forklift</span>
</div>
<h3 class="font-title-md text-title-md text-primary mb-space-xs">سلامة مسارات العمل والمشاة</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">التزم دائماً بالممرات المحددة بالخطوط الصفراء. يحظر تماماً تخزين البضائع في مسارات الرافعات الشوكية أو أمام لوحات الكهرباء.</p>
</div>
<ul class="space-y-space-xs pt-space-sm bg-surface rounded-lg p-space-sm">
<li class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
<span>احذر النقاط العمياء عند تقاطعات المستودعات</span>
</li>
<li class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
<span>تأكد من نظافة الممر من أي سوائل أو عوائق</span>
</li>
</ul>
</div>
</div>
</div>
<!-- Safety Contact Footer Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-full bg-surface-container-high text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
</div>
<div>
<h4 class="font-title-md text-title-md text-primary">هل تحتاج استشارة فورية بشأن السلامة؟</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">غرفة التحكم المركزية ومسؤولو السلامة جاهزون للرد على مدار الـ ٢٤ ساعة عبر التحويلة الداخلية ٤٠٤</p>
</div>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<a class="px-space-md py-space-xs bg-primary text-on-primary hover:bg-secondary rounded-lg font-label-md text-label-md flex items-center gap-space-xs transition-colors" href="tel:404">
<span class="material-symbols-outlined text-[18px]">call</span>
<span>اتصال مباشر بالطوارئ</span>
</a>
</div>
</div>
<!-- Modal: Incident Details Dialog -->
<div class="fixed inset-0 z-50 bg-primary/40 backdrop-blur-sm hidden flex items-center justify-center p-space-md" id="incident-details-modal">
<div class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-xl shadow-xl flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">description</span>
<h3 class="font-headline-sm text-headline-sm text-primary" id="modal-incident-id">تفاصيل البلاغ</h3>
</div>
<button class="w-8 h-8 rounded-lg bg-surface text-on-surface-variant hover:bg-surface-container-high flex items-center justify-center" onclick="closeDetailsModal()" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<div class="space-y-space-sm py-space-xs">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">عنوان البلاغ والنوع</span>
<p class="font-title-md text-title-md text-on-surface" id="modal-incident-title"></p>
</div>
<div class="grid grid-cols-2 gap-space-md">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">الموقع الميداني</span>
<p class="font-body-md text-body-md text-on-surface" id="modal-incident-location"></p>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">تاريخ التسجيل</span>
<p class="font-body-md text-body-md text-on-surface" id="modal-incident-date"></p>
</div>
</div>
<div class="bg-surface p-space-md rounded-lg">
<span class="font-label-md text-label-md text-primary block mb-space-xs">الإجراءات التصحيحية المتخذة / المخططة:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant" id="modal-incident-actions"></p>
</div>
</div>
<div class="flex justify-end pt-space-xs">
<button class="px-space-lg py-space-xs bg-primary text-on-primary hover:bg-secondary rounded-lg font-label-md text-label-md transition-colors" onclick="closeDetailsModal()" type="button">
          إغلاق النافذة
        </button>
</div>
</div>
</div>
<!-- Modal: New Incident Form Dialog -->
<div class="fixed inset-0 z-50 bg-primary/40 backdrop-blur-sm hidden flex items-center justify-center p-space-md" id="new-incident-modal">
<div class="bg-surface-container-lowest rounded-xl max-w-xl w-full p-space-xl shadow-xl flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">add_alert</span>
<h3 class="font-headline-sm text-headline-sm text-primary">تسجيل بلاغ أو ملاحظة سلامة جديدة</h3>
</div>
<button class="w-8 h-8 rounded-lg bg-surface text-on-surface-variant hover:bg-surface-container-high flex items-center justify-center" onclick="document.getElementById('new-incident-modal').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<form class="space-y-space-md" onsubmit="handleNewReport(event)">
<div>
<label class="block font-label-lg text-label-lg text-on-surface mb-space-xs">عنوان الملاحظة أو نوع الحادث</label>
<input class="w-full h-10 px-space-md bg-surface text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary placeholder:text-on-surface-variant" placeholder="مثال: تسرب مياه، خلل في واقي جهاز التشغيل، إصابة طفيفة" required="" type="text"/>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div>
<label class="block font-label-lg text-label-lg text-on-surface mb-space-xs">الموقع الصناعي بالتحديد</label>
<select class="w-full h-10 px-space-md bg-surface text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary" required="">
<option value="">اختر الموقع...</option>
<option value="loc1">خط نشر الألواح - المحطة أ</option>
<option value="loc2">خط صنفرة وتجهيز الألواح - المحطة ب</option>
<option value="loc3">مخزن الأخشاب الخام والألواح</option>
<option value="loc4">ورشة تقطيع الألواح رقم ٣</option>
<option value="loc5">قسم الشحن والتحميل اللوجستي</option>
<option value="loc6">منطقة التجفيف الحراري للأخشاب</option>
</select>
</div>
<div>
<label class="block font-label-lg text-label-lg text-on-surface mb-space-xs">مستوى الخطورة التقديري</label>
<select class="w-full h-10 px-space-md bg-surface text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary" required="">
<option value="low">منخفض (ملاحظة دورية / نظافة)</option>
<option value="medium">متوسط (إصابة طفيفة / خلل بالمعدة)</option>
<option value="high">مرتفع (خطر وشيك يتطلب إيقاف فوري)</option>
</select>
</div>
</div>
<div>
<label class="block font-label-lg text-label-lg text-on-surface mb-space-xs">وصف المشكلة بالتفصيل</label>
<textarea class="w-full p-space-md bg-surface text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary placeholder:text-on-surface-variant" placeholder="اشرح ما حدث بدقة لتمكين فريق السلامة من التدخل الفوري..." required="" rows="3"></textarea>
</div>
<div class="p-space-sm bg-surface rounded-lg flex items-center gap-space-sm text-on-surface-variant text-body-sm font-body-sm">
<span class="material-symbols-outlined text-[20px] text-secondary">verified_user</span>
<span>وفقاً لنظام العمل، يتم إرسال البلاغ فوراً لمسؤول السلامة مع الحفاظ على سرية الهوية إن لزم.</span>
</div>
<div class="flex items-center justify-end gap-space-sm pt-space-xs">
<button class="px-space-md py-space-sm bg-surface text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md transition-colors" onclick="document.getElementById('new-incident-modal').classList.add('hidden')" type="button">
            إلغاء
          </button>
<button class="px-space-lg py-space-sm bg-primary text-on-primary hover:bg-secondary rounded-lg font-label-lg text-label-lg transition-colors flex items-center gap-space-xs shadow-sm" type="submit">
<span class="material-symbols-outlined text-[18px]">send</span>
<span>إرسال البلاغ</span>
</button>
</div>
</form>
</div>
</div>
</div>
<script>
  function showDetailsModal(id, title, location, date, actions) {
    document.getElementById('modal-incident-id').textContent = 'تفاصيل البلاغ: ' + id;
    document.getElementById('modal-incident-title').textContent = title;
    document.getElementById('modal-incident-location').textContent = location;
    document.getElementById('modal-incident-date').textContent = date;
    document.getElementById('modal-incident-actions').textContent = actions;
    document.getElementById('incident-details-modal').classList.remove('hidden');
  }

  function closeDetailsModal() {
    document.getElementById('incident-details-modal').classList.add('hidden');
  }

  function handleNewReport(e) {
    e.preventDefault();
    document.getElementById('new-incident-modal').classList.add('hidden');
    alert('تم إرسال بلاغ السلامة بنجاح، وسيقوم مشرف السلامة بمعاينته خلال ۳۰ دقيقة.');
  }
</script></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>