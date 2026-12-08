<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-error-container": "#93000a", "surface-bright": "#f7f9ff", "tertiary-fixed-dim": "#7ed99e", "primary-fixed": "#cde5ff", "surface-container-highest": "#d2e4f8", "inverse-surface": "#213241", "secondary": "#006590", "error": "#ba1a1a", "on-background": "#0b1d2b", "surface-container-lowest": "#ffffff", "primary-fixed-dim": "#a9caeb", "secondary-container": "#88ceff", "outline-variant": "#c2c7ce", "on-tertiary": "#ffffff", "tertiary-container": "#004223", "on-tertiary-fixed-variant": "#00522d", "surface-container": "#e2efff", "background": "#f7f9ff", "surface-container-low": "#ecf4ff", "secondary-fixed-dim": "#88ceff", "on-primary-fixed-variant": "#284a65", "primary": "#00253d", "on-secondary-fixed-variant": "#004c6e", "on-error": "#ffffff", "surface-dim": "#cadcef", "tertiary-fixed": "#9af6b8", "on-tertiary-container": "#59b47c", "surface": "#f7f9ff", "on-primary-container": "#85a5c5", "on-primary-fixed": "#001d32", "secondary-fixed": "#c8e6ff", "outline": "#73777e", "primary-container": "#183b56", "on-surface-variant": "#42474d", "error-container": "#ffdad6", "tertiary": "#002a14", "on-secondary-fixed": "#001e2f", "on-primary": "#ffffff", "surface-container-high": "#d8eafe", "on-secondary-container": "#00587f", "on-secondary": "#ffffff", "surface-tint": "#41617e", "on-surface": "#0b1d2b", "inverse-primary": "#a9caeb", "on-tertiary-fixed": "#00210f", "surface-variant": "#d2e4f8", "inverse-on-surface": "#e7f2ff" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "space-md": "1rem", "space-xs": "0.25rem", "space-xl": "2.5rem", "margin": "2rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "gutter": "1.5rem" }, "fontFamily": { "body-md": ["Cairo"], "label-sm": ["Cairo"], "headline-sm": ["Cairo"], "headline-md": ["Cairo"], "title-md": ["Cairo"], "body-lg": ["Cairo"], "headline-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "label-md": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"] }, "fontSize": { "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }], "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "32px", "fontWeight": "600" }], "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "body-lg": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "headline-lg": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "display-lg-mobile": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["36px", { "lineHeight": "48px", "fontWeight": "700" }] } } } };</script></head><body class="bg-surface font-body-md text-body-md text-on-surface antialiased"><aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-surface-container-low"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface">منظومة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant">السلامة والصحة المهنية OHS</span></div></div><div class="p-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant px-space-sm block mb-space-xs">القوائم التشغيلية</span><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-title-md"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="main-dashboard" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-body-md text-body-md">الرئيسية ولوحات التحكم</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="my-reports-and-guidelines" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment_turned_in</span><span class="font-body-md text-body-md">سجل بلاغاتي والإرشادات</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-title-md" data-path="incident-management" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">warning</span><span class="font-body-md text-body-md">إدارة بلاغات الحوادث</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="risk-assessment" href="{{ route('risk-assessment') }}"><span class="material-symbols-outlined text-[20px]">security</span><span class="font-body-md text-body-md">تقييم المخاطر والوقاية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-officer-panel" href="{{ route('field-safety-dashboard') }}"><span class="material-symbols-outlined text-[20px]">verified_user</span><span class="font-body-md text-body-md">لوحة متابعة السلامة الميدانية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="reports-and-kpis" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">monitoring</span><span class="font-body-md text-body-md">مؤشرات وتقارير الإدارة</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="users-and-permissions" href="{{ route('users-permissions') }}"><span class="material-symbols-outlined text-[20px]">manage_accounts</span><span class="font-body-md text-body-md">المستخدمين والصلاحيات</span></a></nav></div></div><div class="p-space-md bg-surface-container-low"><div class="flex items-center justify-between text-on-surface-variant"><div class="flex flex-col"><span class="font-label-md text-label-md text-on-surface">مصنع الأخشاب - منطقة النشر والتجهيز</span><span class="font-label-sm text-label-sm">معايير ISO 45001</span></div><span class="material-symbols-outlined text-[18px] text-tertiary-container">verified</span></div></div></aside><div class="pr-72"><header class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-on-surface">منظومة السلامة الميدانية</span><span class="inline-flex items-center px-space-sm py-space-xs rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">القطاع الصناعي</span></div><div class="flex items-center gap-space-md"><button class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors relative" type="button"><span class="material-symbols-outlined text-[20px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-error"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface">{{ auth()->user()?->full_name ?? 'م. رامي السيد' }}</span><span class="font-label-sm text-label-sm text-secondary">{{ auth()->user()?->display_title ?? 'مشرف السلامة المهنية' }}</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-16 px-space-lg pb-space-xl bg-surface"><div class="flex flex-col w-full gap-space-lg">
<!-- Operational Header & Controls -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-headline-lg text-headline-lg text-on-surface">إدارة بلاغات الحوادث والإصابات الميدانية</span>
<span class="inline-flex items-center justify-center px-space-sm py-0.5 rounded bg-surface-container text-secondary font-label-sm text-label-sm font-semibold">
          مُحدّث آنياً
        </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
        سجل الرصد المركزي والتحقيق في وقائع السلامة والصحة المهنية وفقاً لمتطلبات ISO 45001
      </p>
</div>
<!-- Global Actions -->
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-secondary shadow-sm hover:bg-surface-container-low transition-colors font-label-lg text-label-lg" type="button">
<span class="material-symbols-outlined text-[18px]">file_download</span>
<span>تصدير السجل اليومي (CSV)</span>
</button>
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary shadow-sm hover:bg-secondary transition-colors font-label-lg text-label-lg" type="button">
<span class="material-symbols-outlined text-[18px]">add_alert</span>
<span>تسجيل واقعة جديدة</span>
</button>
</div>
</div>
<!-- KPI Metric Overview (Industrial Clarity Cards) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Metric 1: Total -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden flex flex-col justify-between">
<div class="absolute top-0 right-0 w-1.5 h-full bg-secondary"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">إجمالي البلاغات المسجلة</span>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">assignment</span>
</div>
</div>
<div class="flex items-baseline justify-between mt-space-md">
<span class="font-display-lg text-display-lg text-primary">24</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">شهرياً - المنشأة ٤</span>
</div>
</div>
<!-- Metric 2: Urgent / New -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden flex flex-col justify-between">
<div class="absolute top-0 right-0 w-1.5 h-full bg-error"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">بلاغات جديدة تتطلب إجراء</span>
<div class="w-8 h-8 rounded-lg bg-error-container flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[20px]">notification_important</span>
</div>
</div>
<div class="flex items-baseline justify-between mt-space-md">
<span class="font-display-lg text-display-lg text-error">3</span>
<span class="font-label-sm text-label-sm text-error font-medium">استجابة فورية مطلوبة</span>
</div>
</div>
<!-- Metric 3: Under Investigation -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden flex flex-col justify-between">
<div class="absolute top-0 right-0 w-1.5 h-full bg-secondary-container"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">قيد التحقيق والمتابعة</span>
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">pending_actions</span>
</div>
</div>
<div class="flex items-baseline justify-between mt-space-md">
<span class="font-display-lg text-display-lg text-primary">6</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">تحليل الأسباب الجذرية</span>
</div>
</div>
<!-- Metric 4: Closed / Resolved -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden flex flex-col justify-between">
<div class="absolute top-0 right-0 w-1.5 h-full bg-tertiary-container"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">بلاغات مغلقة ومعالجة</span>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-tertiary-container">
<span class="material-symbols-outlined text-[20px]">task_alt</span>
</div>
</div>
<div class="flex items-baseline justify-between mt-space-md">
<span class="font-display-lg text-display-lg text-tertiary-container">15</span>
<span class="font-label-sm text-label-sm text-on-tertiary-container">نسبة إغلاق ٦٢.٥٪</span>
</div>
</div>
</div>
<!-- Filtration & Search Toolset -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col lg:flex-row gap-space-md items-center justify-between">
<!-- Search Input -->
<div class="relative w-full lg:w-96">
<span class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant text-[20px]">search</span>
<input class="w-full h-10 pr-10 pl-space-md rounded-lg bg-surface text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest shadow-sm transition-all" id="incidentSearchInput" placeholder="البحث برقم البلاغ، الموقع، أو نوع الواقعة..." type="text"/>
</div>
<!-- Dropdowns Filter Cluster -->
<div class="flex flex-wrap items-center gap-space-sm w-full lg:w-auto">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-on-surface-variant text-[18px]">filter_alt</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">تصفية حسب:</span>
</div>
<!-- Severity Filter -->
<select class="h-10 px-space-md rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none cursor-pointer shadow-sm" id="severityFilter">
<option value="all">كافة مستويات الخطورة</option>
<option value="high">عالي الخطورة (حرجة)</option>
<option value="medium">متوسط الخطورة</option>
<option value="low">منخفض الخطورة (طفيفة)</option>
</select>
<!-- Status Filter -->
<select class="h-10 px-space-md rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none cursor-pointer shadow-sm" id="statusFilter">
<option value="all">جميع الحالات التشغيلية</option>
<option value="new">جديد (بانتظار الإجراء)</option>
<option value="investigating">قيد التحقيق</option>
<option value="closed">مغلق ومُعالج</option>
</select>
<button class="h-10 px-space-sm rounded-lg text-secondary hover:bg-surface-container transition-colors font-label-md text-label-md" id="resetFilters" type="button">
        إعادة الضبط
      </button>
</div>
</div>
<!-- Operational Incidents Table & Interactive Quick-Update Panel -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
<!-- Table Container (8 Cols in Wide Screens) -->
<div class="xl:col-span-8 bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
<div class="px-space-lg py-space-md bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">view_list</span>
<span class="font-title-md text-title-md text-on-surface">سجل الوقائع الميدانية المسجلة</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">عرض ٥ من أصل ٢٤ بلاغ</span>
</div>
<div class="overflow-x-auto w-full">
<table class="w-full text-right" id="incidentsTable">
<thead>
<tr class="bg-surface font-label-md text-label-md text-primary">
<th class="py-space-md px-space-md font-semibold">رقم البلاغ</th>
<th class="py-space-md px-space-md font-semibold">نوع الحادث</th>
<th class="py-space-md px-space-md font-semibold">الموقع الصناعي</th>
<th class="py-space-md px-space-md font-semibold">التاريخ والتوقيت</th>
<th class="py-space-md px-space-md font-semibold">مستوى الخطورة</th>
<th class="py-space-md px-space-md font-semibold">الحالة</th>
<th class="py-space-md px-space-md font-semibold">المُبلّغ</th>
<th class="py-space-md px-space-md font-semibold text-center">الإجراء</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-on-surface">
<!-- Row 1: High Severity / New -->
<tr class="hover:bg-surface-container-low/60 transition-colors cursor-pointer group" onclick="selectIncident('ح-2024-089', 'انسكاب مادة لاصقة أثناء الاستخدام', 'منطقة تجهيز الألواح - الخط ب', 'م. محمود الجبالي', 'جديد', 'عالي', 'تسرب طفيف من عبوة المادة اللاصقة تم إيقافه يدوياً')">
<td class="py-space-md px-space-md font-semibold text-primary font-mono text-body-sm">ح-2024-089</td>
<td class="py-space-md px-space-md">انسكاب مادة لاصقة أثناء الاستخدام</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">منطقة تجهيز الألواح - الخط ب</td>
<td class="py-space-md px-space-md text-on-surface-variant font-mono text-body-sm">2024/11/04 - 09:15 ص</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                  عالي الخطورة
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded bg-surface-container-highest text-secondary font-label-sm text-label-sm">
                  جديد
                </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">م. محمود الجبالي</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-sm py-1 rounded bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-secondary transition-colors" type="button">
                  معاينة وتحديث
                </button>
</td>
</tr>
<!-- Row 2: Medium Severity / Investigating -->
<tr class="hover:bg-surface-container-low/60 transition-colors cursor-pointer" onclick="selectIncident('ح-2024-088', 'تعثر وانزلاق أرضي', 'مخزن الألواح الجاهزة رقم ٢', 'سعد الشامي', 'قيد التحقيق', 'متوسط', 'انزلاق عامل صيانة أثناء نقل مواد تشحيم، كدمة طفيفة في الساعد')">
<td class="py-space-md px-space-md font-semibold text-primary font-mono text-body-sm">ح-2024-088</td>
<td class="py-space-md px-space-md">تعثر وانزلاق أرضي</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">مخزن الألواح الجاهزة رقم ٢</td>
<td class="py-space-md px-space-md text-on-surface-variant font-mono text-body-sm">2024/11/03 - 02:40 م</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded bg-surface-container text-secondary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                  متوسط
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded bg-surface-container-high text-on-surface font-label-sm text-label-sm">
                  قيد التحقيق
                </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">سعد الشامي</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-sm py-1 rounded bg-surface-container text-secondary font-label-sm text-label-sm hover:bg-surface-container-high transition-colors" type="button">
                  معاينة وتحديث
                </button>
</td>
</tr>
<!-- Row 3: Low Severity / Investigating -->
<tr class="hover:bg-surface-container-low/60 transition-colors cursor-pointer" onclick="selectIncident('ح-2024-087', 'ماس كهربائي في لوحة تحكم', 'محطة التبريد المركزية', 'عبدالله الدوسري', 'قيد التحقيق', 'منخفض', 'انبعاث شرر كهربائي دون اشتعال، تم فصل القاطع الآلي فوراً')">
<td class="py-space-md px-space-md font-semibold text-primary font-mono text-body-sm">ح-2024-087</td>
<td class="py-space-md px-space-md">ماس كهربائي في لوحة تحكم</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">محطة التبريد المركزية</td>
<td class="py-space-md px-space-md text-on-surface-variant font-mono text-body-sm">2024/11/02 - 11:20 ص</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  منخفض
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded bg-surface-container-high text-on-surface font-label-sm text-label-sm">
                  قيد التحقيق
                </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">عبدالله الدوسري</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-sm py-1 rounded bg-surface-container text-secondary font-label-sm text-label-sm hover:bg-surface-container-high transition-colors" type="button">
                  معاينة وتحديث
                </button>
</td>
</tr>
<!-- Row 4: Closed / Resolved -->
<tr class="hover:bg-surface-container-low/60 transition-colors cursor-pointer" onclick="selectIncident('ح-2024-086', 'سقوط عبوة غير خطرة', 'منطقة تحميل الألواح الخشبية', 'عمر الجندي', 'مغلق', 'منخفض', 'سقوط لوح خشبي فارغ من رافعة شوكية أثناء الاصطفاف')">
<td class="py-space-md px-space-md font-semibold text-primary font-mono text-body-sm">ح-2024-086</td>
<td class="py-space-md px-space-md">سقوط عبوة غير خطرة</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">منطقة تحميل الألواح الخشبية</td>
<td class="py-space-md px-space-md text-on-surface-variant font-mono text-body-sm">2024/10/31 - 04:10 م</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  منخفض
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded bg-surface-container text-tertiary-container font-label-sm text-label-sm font-semibold">
                  مغلق ومُعالج
                </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">عمر الجندي</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-sm py-1 rounded bg-surface-container text-secondary font-label-sm text-label-sm hover:bg-surface-container-high transition-colors" type="button">
                  عرض التقرير
                </button>
</td>
</tr>
<!-- Row 5: Closed / High -->
<tr class="hover:bg-surface-container-low/60 transition-colors cursor-pointer" onclick="selectIncident('ح-2024-085', 'ارتفاع حرارة سير النقل', 'خط فرز وتصنيف الأخشاب', 'محمد الزهيري', 'مغلق', 'عالي', 'إيقاف طارئ للخط بعد تحذير حراري واستبدال المحمل التالف')">
<td class="py-space-md px-space-md font-semibold text-primary font-mono text-body-sm">ح-2024-085</td>
<td class="py-space-md px-space-md">ارتفاع حرارة سير النقل</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">خط فرز وتصنيف الأخشاب</td>
<td class="py-space-md px-space-md text-on-surface-variant font-mono text-body-sm">2024/10/28 - 08:05 ص</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                  عالي الخطورة
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded bg-surface-container text-tertiary-container font-label-sm text-label-sm font-semibold">
                  مغلق ومُعالج
                </span>
</td>
<td class="py-space-md px-space-md text-on-surface-variant font-body-sm">محمد الزهيري</td>
<td class="py-space-md px-space-md text-center">
<button class="px-space-sm py-1 rounded bg-surface-container text-secondary font-label-sm text-label-sm hover:bg-surface-container-high transition-colors" type="button">
                  عرض التقرير
                </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="px-space-lg py-space-sm bg-surface flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface-variant">الصفحة ١ من ٥</span>
<div class="flex items-center gap-space-xs">
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-on-surface-variant hover:text-on-surface disabled:opacity-40" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-on-surface hover:bg-surface-container-low" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
</div>
</div>
</div>
<!-- Quick Incident Action / Safety Officer Assessment Panel (4 Cols) -->
<div class="xl:col-span-4 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm bg-surface-container-low -mx-space-lg -mt-space-lg p-space-md rounded-t-xl">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[22px]">fact_check</span>
<span class="font-title-md text-title-md text-on-surface">تحديث حالة البلاغ الميداني</span>
</div>
<span class="font-mono font-semibold text-body-sm text-primary px-space-sm py-0.5 rounded bg-surface-container" id="activeIncidentBadge">
          ح-2024-089
        </span>
</div>
<!-- Incident Quick Details Preview -->
<div class="bg-surface rounded-lg p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">نوع الواقعة</span>
<span class="font-title-md text-title-md text-on-surface font-semibold" id="previewTitle">انسكاب مادة لاصقة أثناء الاستخدام</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">الموقع الميداني</span>
<span class="font-body-sm text-body-sm text-on-surface" id="previewLocation">منطقة تجهيز الألواح - الخط ب</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">المبلّغ المباشر</span>
<span class="font-body-sm text-body-sm text-on-surface" id="previewReporter">م. محمود الجبالي</span>
</div>
</div>
<!-- Form Elements -->
<form class="flex flex-col gap-space-md" id="actionForm" onsubmit="handleActionSubmit(event)">
<!-- Status Transition Radio / Dropdown -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold">تغيير الحالة التشغيلية للبلاغ</label>
<div class="grid grid-cols-3 gap-space-xs">
<label class="cursor-pointer">
<input checked="" class="peer sr-only" name="incidentStatus" type="radio" value="investigating"/>
<div class="h-9 flex items-center justify-center rounded-lg bg-surface text-on-surface-variant text-label-sm font-semibold peer-checked:bg-primary-container peer-checked:text-on-primary transition-all text-center">
                قيد التحقيق
              </div>
</label>
<label class="cursor-pointer">
<input class="peer sr-only" name="incidentStatus" type="radio" value="corrective"/>
<div class="h-9 flex items-center justify-center rounded-lg bg-surface text-on-surface-variant text-label-sm font-semibold peer-checked:bg-secondary peer-checked:text-on-secondary transition-all text-center">
                إجراء تصحيحي
              </div>
</label>
<label class="cursor-pointer">
<input class="peer sr-only" name="incidentStatus" type="radio" value="closed"/>
<div class="h-9 flex items-center justify-center rounded-lg bg-surface text-on-surface-variant text-label-sm font-semibold peer-checked:bg-tertiary-container peer-checked:text-on-tertiary transition-all text-center">
                إغلاق نهائي
              </div>
</label>
</div>
</div>
<!-- Corrective Action Category -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold" for="actionCategory">نوع الإجراء المتبع</label>
<select class="h-10 px-space-md rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none shadow-sm" id="actionCategory">
<option value="isolate">عزل فوري وإيقاف تشغيلي مؤقت</option>
<option value="maintenance">إشعار أمر صيانة طارئة</option>
<option value="training">إعادة توجيه وتدريب الفريق الميداني</option>
<option value="ppe">استبدال معدات الحماية الشخصية (PPE)</option>
<option value="none">متابعة روتينية وإغلاق</option>
</select>
</div>
<!-- Safety Officer Field Notes -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold" for="officerNotes">ملاحظات وقرار مسؤول السلامة</label>
<textarea class="w-full p-space-md rounded-lg bg-surface text-on-surface placeholder:text-on-surface-variant font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest shadow-sm resize-none" id="officerNotes" placeholder="دوّن نتائج المعاينة الأولية، الإجراءات الوقائية الفورية، وتوصيات منع التكرار..." rows="4"></textarea>
</div>
<!-- Verification Checklist -->
<div class="flex flex-col gap-space-xs bg-surface-container-low p-space-md rounded-lg">
<span class="font-label-md text-label-md text-on-surface font-semibold mb-space-xs">إقرار التحقق المهني</span>
<label class="flex items-center gap-space-xs cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-secondary focus:ring-0" id="checkCleared" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface">تم تحييد الخطر وتأمين منطقة العمل</span>
</label>
<label class="flex items-center gap-space-xs cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-secondary focus:ring-0" id="checkNotified" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface">تم إبلاغ مدير العمليات ورئيس الوردية</span>
</label>
</div>
<!-- Actions Buttons -->
<div class="flex items-center gap-space-sm pt-space-xs">
<button class="flex-1 h-10 rounded-lg bg-primary-container text-on-primary hover:bg-secondary font-label-lg text-label-lg transition-colors shadow-sm flex items-center justify-center gap-space-xs" type="submit">
<span class="material-symbols-outlined text-[18px]">verified</span>
<span>حفظ واعتماد الإجراء</span>
</button>
<button class="px-space-md h-10 rounded-lg bg-surface text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-colors" type="reset">
            إلغاء
          </button>
</div>
<!-- Feedback Banner (Hidden by default) -->
<div class="hidden p-space-sm rounded-lg bg-surface-container text-secondary text-center font-label-md text-label-md" id="saveFeedback">
          تم تحديث سجل الواقعة واعتماد الإجراء بنجاح.
        </div>
</form>
</div>
</div>
<!-- Incident Verification & Context Script -->
<script>
    function selectIncident(id, title, location, reporter, status, severity, notes) {
      document.getElementById('activeIncidentBadge').innerText = id;
      document.getElementById('previewTitle').innerText = title;
      document.getElementById('previewLocation').innerText = location;
      document.getElementById('previewReporter').innerText = reporter;
      document.getElementById('officerNotes').value = notes || '';
      
      // Auto-set radio button matching status
      const radios = document.getElementsByName('incidentStatus');
      for (const r of radios) {
        if (status.includes('جديد') && r.value === 'investigating') r.checked = true;
        if (status.includes('تحقيق') && r.value === 'corrective') r.checked = true;
        if (status.includes('مغلق') && r.value === 'closed') r.checked = true;
      }

      // Smooth scroll into focus on small screens
      if (window.innerWidth < 1280) {
        document.getElementById('actionForm').scrollIntoView({ behavior: 'smooth' });
      }
    }

    function handleActionSubmit(e) {
      e.preventDefault();
      const feedback = document.getElementById('saveFeedback');
      feedback.classList.remove('hidden');
      setTimeout(() => {
        feedback.classList.add('hidden');
      }, 3500);
    }

    // Interactive simple client-side search simulation
    document.getElementById('incidentSearchInput').addEventListener('input', function(e) {
      const term = e.target.value.toLowerCase().trim();
      const rows = document.querySelectorAll('#incidentsTable tbody tr');
      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
      });
    });

    // Reset Filters trigger
    document.getElementById('resetFilters').addEventListener('click', function() {
      document.getElementById('incidentSearchInput').value = '';
      document.getElementById('severityFilter').value = 'all';
      document.getElementById('statusFilter').value = 'all';
      const rows = document.querySelectorAll('#incidentsTable tbody tr');
      rows.forEach(row => row.style.display = '');
    });
  </script>
</div></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/ohs-enhancements.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>