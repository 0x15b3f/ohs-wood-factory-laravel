<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-error-container": "#93000a", "surface-bright": "#f7f9ff", "tertiary-fixed-dim": "#7ed99e", "primary-fixed": "#cde5ff", "surface-container-highest": "#d2e4f8", "inverse-surface": "#213241", "secondary": "#006590", "error": "#ba1a1a", "on-background": "#0b1d2b", "surface-container-lowest": "#ffffff", "primary-fixed-dim": "#a9caeb", "secondary-container": "#88ceff", "outline-variant": "#c2c7ce", "on-tertiary": "#ffffff", "tertiary-container": "#004223", "on-tertiary-fixed-variant": "#00522d", "surface-container": "#e2efff", "background": "#f7f9ff", "surface-container-low": "#ecf4ff", "secondary-fixed-dim": "#88ceff", "on-primary-fixed-variant": "#284a65", "primary": "#00253d", "on-secondary-fixed-variant": "#004c6e", "on-error": "#ffffff", "surface-dim": "#cadcef", "tertiary-fixed": "#9af6b8", "on-tertiary-container": "#59b47c", "surface": "#f7f9ff", "on-primary-container": "#85a5c5", "on-primary-fixed": "#001d32", "secondary-fixed": "#c8e6ff", "outline": "#73777e", "primary-container": "#183b56", "on-surface-variant": "#42474d", "error-container": "#ffdad6", "tertiary": "#002a14", "on-secondary-fixed": "#001e2f", "on-primary": "#ffffff", "surface-container-high": "#d8eafe", "on-secondary-container": "#00587f", "on-secondary": "#ffffff", "surface-tint": "#41617e", "on-surface": "#0b1d2b", "inverse-primary": "#a9caeb", "on-tertiary-fixed": "#00210f", "surface-variant": "#d2e4f8", "inverse-on-surface": "#e7f2ff" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "space-md": "1rem", "space-xs": "0.25rem", "space-xl": "2.5rem", "margin": "2rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "gutter": "1.5rem" }, "fontFamily": { "body-md": ["Cairo"], "label-sm": ["Cairo"], "headline-sm": ["Cairo"], "headline-md": ["Cairo"], "title-md": ["Cairo"], "body-lg": ["Cairo"], "headline-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "label-md": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"] }, "fontSize": { "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }], "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "32px", "fontWeight": "600" }], "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "body-lg": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "headline-lg": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "display-lg-mobile": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["36px", { "lineHeight": "48px", "fontWeight": "700" }] } } } };</script></head><body class="bg-surface font-body-md text-body-md text-on-surface antialiased"><aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-surface-container-low"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface">منظومة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant">السلامة والصحة المهنية OHS</span></div></div><div class="p-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant px-space-sm block mb-space-xs">القوائم التشغيلية</span><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-title-md"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="main-dashboard" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-body-md text-body-md">الرئيسية ولوحات التحكم</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="my-reports-and-guidelines" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment_turned_in</span><span class="font-body-md text-body-md">سجل بلاغاتي والإرشادات</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="incident-management" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">warning</span><span class="font-body-md text-body-md">إدارة بلاغات الحوادث</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="risk-assessment" href="{{ route('risk-assessment') }}"><span class="material-symbols-outlined text-[20px]">security</span><span class="font-body-md text-body-md">تقييم المخاطر والوقاية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-officer-panel" href="{{ route('field-safety-dashboard') }}"><span class="material-symbols-outlined text-[20px]">verified_user</span><span class="font-body-md text-body-md">لوحة متابعة السلامة الميدانية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="reports-and-kpis" href="{{ route('admin-dashboard-overview') }}"><span class="material-symbols-outlined text-[20px]">monitoring</span><span class="font-body-md text-body-md">مؤشرات وتقارير الإدارة</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="users-and-permissions" href="{{ route('users-permissions') }}"><span class="material-symbols-outlined text-[20px]">manage_accounts</span><span class="font-body-md text-body-md">المستخدمين والصلاحيات</span></a></nav></div></div><div class="p-space-md bg-surface-container-low"><div class="flex items-center justify-between text-on-surface-variant"><div class="flex flex-col"><span class="font-label-md text-label-md text-on-surface">مصنع الأخشاب - منطقة النشر والتجهيز</span><span class="font-label-sm text-label-sm">معايير ISO 45001</span></div><span class="material-symbols-outlined text-[18px] text-tertiary-container">verified</span></div></div></aside><div class="pr-72"><header class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-on-surface">منظومة السلامة الميدانية</span><span class="inline-flex items-center px-space-sm py-space-xs rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">القطاع الصناعي</span></div><div class="flex items-center gap-space-md"><button class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors relative" type="button"><span class="material-symbols-outlined text-[20px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-error"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface">{{ auth()->user()?->full_name ?? 'م. رامي السيد' }}</span><span class="font-label-sm text-label-sm text-secondary">{{ auth()->user()?->display_title ?? 'مشرف السلامة المهنية' }}</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-16 px-space-lg pb-space-xl bg-surface"><div class="flex flex-col w-full">
<!-- مسار التصفح والترويسة العلوية -->
<div class="flex flex-col gap-space-sm mb-space-lg">
<div class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<span class="hover:text-primary cursor-pointer transition-colors">الرئيسية</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_left</span>
<span class="hover:text-primary cursor-pointer transition-colors">إدارة المنظومة</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_left</span>
<span class="text-primary font-semibold">إدارة المستخدمين والصلاحيات</span>
</div>
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
<div class="flex flex-col gap-space-xs max-w-3xl">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">manage_accounts</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md text-on-surface">إدارة المستخدمين وتوزيع الصلاحيات</h1>
<p class="font-body-md text-body-md text-on-surface-variant">
              إدارة حسابات العاملين والكوادر الفنية بالمصنع، وضبط مصفوفة الصلاحيات والأدوار التشغيلية وفق معايير السلامة المهنية المعتمدة.
            </p>
</div>
</div>
</div>
<div class="flex items-center gap-space-sm self-start lg:self-center shrink-0">
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-low text-secondary hover:bg-surface-container transition-colors font-label-lg text-label-lg shadow-sm" id="btnExportUsers" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>تصدير سجل المستخدمين</span>
</button>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-colors font-label-lg text-label-lg shadow-sm" id="btnOpenNewUser" type="button">
<span class="material-symbols-outlined text-[18px]">person_add</span>
<span>إضافة مستخدم جديد</span>
</button>
</div>
</div>
</div>
<!-- ملخص إحصائي موجز (4 بطاقات أفقية) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter mb-space-lg">
<!-- إجمالي الحسابات -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="w-1.5 absolute right-0 top-0 bottom-0 bg-primary-container"></div>
<div class="flex flex-col pr-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">إجمالي الحسابات المسجلة</span>
<span class="font-headline-lg text-headline-lg text-on-surface my-space-xs">٤٨</span>
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[14px] text-secondary">domain</span>
<span>مصنع الأخشاب - منطقة النشر والتجهيز</span>
</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[28px]">group</span>
</div>
</div>
<!-- المستخدمين النشطين -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="w-1.5 absolute right-0 top-0 bottom-0 bg-tertiary-container"></div>
<div class="flex flex-col pr-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">المستخدمين النشطين حالياً</span>
<span class="font-headline-lg text-headline-lg text-on-surface my-space-xs">٤٥</span>
<span class="font-label-sm text-label-sm text-tertiary-container flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>٩٣٫٧٪ نسبة الجاهزية التشغيلية</span>
</span>
</div>
<div class="w-12 h-12 rounded-xl bg-tertiary-fixed/30 flex items-center justify-center text-tertiary-container">
<span class="material-symbols-outlined text-[28px]">how_to_reg</span>
</div>
</div>
<!-- مسؤولو السلامة والأمن -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="w-1.5 absolute right-0 top-0 bottom-0 bg-secondary"></div>
<div class="flex flex-col pr-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">مسؤولو السلامة والأمن</span>
<span class="font-headline-lg text-headline-lg text-on-surface my-space-xs">٦</span>
<span class="font-label-sm text-label-sm text-secondary flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[14px]">shield_person</span>
<span>موزعون على ٣ مناوبات عمل</span>
</span>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">security</span>
</div>
</div>
<!-- حسابات بانتظار الاعتماد أو معطلة -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="w-1.5 absolute right-0 top-0 bottom-0 bg-error"></div>
<div class="flex flex-col pr-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">بانتظار الاعتماد أو معطلة</span>
<span class="font-headline-lg text-headline-lg text-on-surface my-space-xs">٣</span>
<span class="font-label-sm text-label-sm text-error flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[14px]">pending_actions</span>
<span>تتطلب مراجعة ضابط الامتثال</span>
</span>
</div>
<div class="w-12 h-12 rounded-xl bg-error-container/60 flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[28px]">lock_clock</span>
</div>
</div>
</div>
<!-- شريط البحث والفلترة السريعة -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm mb-space-lg flex flex-col lg:flex-row gap-space-md items-stretch lg:items-center justify-between">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute right-space-md top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pr-11 pl-space-md bg-surface-container-low rounded-lg text-on-surface placeholder:text-outline text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-secondary transition-all shadow-inner" id="searchInput" placeholder="البحث باسم الموظف، الرقم الوظيفي، أو المسمى المهني..." type="text"/>
</div>
<div class="flex flex-wrap sm:flex-nowrap items-center gap-space-sm">
<!-- تصفية بالدور -->
<div class="flex flex-col min-w-[170px] w-full sm:w-auto">
<select class="h-11 px-space-md bg-surface-container-low rounded-lg text-on-surface text-label-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-1 focus:ring-secondary cursor-pointer" id="roleFilter">
<option value="all">كافة الأدوار الوظيفية</option>
<option value="worker">عامل تشغيل / مستخدم</option>
<option value="safety_officer">مسؤول سلامة مهنية</option>
<option value="security_officer">مشرف أمن صناعي</option>
<option value="plant_manager">مدير المنشأة</option>
</select>
</div>
<!-- تصفية بالقسم الصناعي -->
<div class="flex flex-col min-w-[170px] w-full sm:w-auto">
<select class="h-11 px-space-md bg-surface-container-low rounded-lg text-on-surface text-label-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-1 focus:ring-secondary cursor-pointer" id="deptFilter">
<option value="all">كافة الأقسام الصناعية</option>
<option value="prod">خط الإنتاج والنشر</option>
<option value="warehouse">مخزن الأخشاب الخام</option>
<option value="power">محطة الطاقة والمولدات</option>
<option value="maintenance">الصيانة العامة والورش</option>
<option value="admin">إدارة الإنتاج والسلامة</option>
</select>
</div>
<!-- تصفية بالحالة -->
<div class="flex flex-col min-w-[150px] w-full sm:w-auto">
<select class="h-11 px-space-md bg-surface-container-low rounded-lg text-on-surface text-label-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-1 focus:ring-secondary cursor-pointer" id="statusFilter">
<option value="all">جميع الحالات</option>
<option value="active">نشط ومفعل</option>
<option value="pending">بانتظار الاعتماد</option>
<option value="suspended">معلق مؤقتاً</option>
</select>
</div>
<button class="h-11 w-11 shrink-0 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface-variant flex items-center justify-center transition-colors" id="resetFilters" title="إعادة ضبط الفلاتر" type="button">
<span class="material-symbols-outlined text-[20px]">filter_alt_off</span>
</button>
</div>
</div>
<!-- التخطيط الرئيسي: جدول المستخدمين + نموذج تعديل الصلاحيات المدمج -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter mb-space-xl">
<!-- جدول سجل المستخدمين والأدوار الميدانية (8 أعمدة على الشاشات الكبيرة) -->
<div class="xl:col-span-8 flex flex-col">
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
<div class="p-space-md bg-surface-container-low/70 flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[22px]">badge</span>
<span class="font-title-md text-title-md text-on-surface">سجل الكوادر والمستخدمين الميدانيين</span>
</div>
<span class="font-label-sm text-label-sm px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface-variant" id="tableRecordCount">عرض ٥ من أصل ٤٨ موظف</span>
</div>
<div class="overflow-x-auto w-full">
<table class="w-full text-right border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md">
<th class="py-space-sm px-space-md">المستخدم والرمز</th>
<th class="py-space-sm px-space-md">الدور الوظيفي</th>
<th class="py-space-sm px-space-md">القسم وموقع العمل</th>
<th class="py-space-sm px-space-md">رقم الاتصال</th>
<th class="py-space-sm px-space-md">الحالة</th>
<th class="py-space-sm px-space-md">آخر نشاط</th>
<th class="py-space-sm px-space-md text-center">الإجراءات</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-on-surface" id="usersTableBody">
<!-- مستخدم 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors user-row" data-dept="admin" data-id="1029" data-name="م. رامي السيد" data-role="safety_officer" data-status="active" data-title="مشرف السلامة المهنية">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-[13px]">
                      رس
                    </div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">م. رامي السيد</span>
<span class="font-label-sm text-label-sm text-outline">الرمز: #١٠٢٩</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">verified_user</span>
<span>مسؤول سلامة مهنية</span>
</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-sm text-body-sm text-on-surface block">إدارة السلامة العامة</span>
<span class="font-label-sm text-label-sm text-outline">مكتب الإشراف الميداني</span>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-on-surface-variant" dir="ltr">
                  01012345678
                </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span>
<span>نشط</span>
</span>
</td>
<td class="py-space-md px-space-md font-label-sm text-label-sm text-on-surface-variant">
                  منذ ٨ دقائق
                </td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1">
<button class="btn-edit-user p-1 rounded-lg text-secondary hover:bg-surface-container transition-colors" title="تعديل الصلاحيات والأدوار" type="button">
<span class="material-symbols-outlined text-[18px]">rule_settings</span>
</button>
<button class="btn-toggle-status p-1 rounded-lg text-error hover:bg-error-container/40 transition-colors" title="إيقاف الحساب مؤقتاً" type="button">
<span class="material-symbols-outlined text-[18px]">do_not_disturb_on</span>
</button>
</div>
</td>
</tr>
<!-- مستخدم 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors user-row" data-dept="prod" data-id="3104" data-name="سعد الشامي" data-role="worker" data-status="active" data-title="فني تشغيل آلات">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-surface-container text-on-surface flex items-center justify-center font-bold text-[13px]">
                      سش
                    </div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">سعد الشامي</span>
<span class="font-label-sm text-label-sm text-outline">الرمز: #٣١٠٤</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">engineering</span>
<span>عامل تشغيل / مستخدم</span>
</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-sm text-body-sm text-on-surface block">منطقة تجهيز الألواح - الخط ب</span>
<span class="font-label-sm text-label-sm text-outline">وحدة المعالجة الحرارية</span>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-on-surface-variant" dir="ltr">
                  +20 55 987 6543
                </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span>
<span>نشط</span>
</span>
</td>
<td class="py-space-md px-space-md font-label-sm text-label-sm text-on-surface-variant">
                  اليوم، ٠٨:٢٠ ص
                </td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1">
<button class="btn-edit-user p-1 rounded-lg text-secondary hover:bg-surface-container transition-colors" title="تعديل الصلاحيات والأدوار" type="button">
<span class="material-symbols-outlined text-[18px]">rule_settings</span>
</button>
<button class="btn-toggle-status p-1 rounded-lg text-error hover:bg-error-container/40 transition-colors" title="إيقاف الحساب مؤقتاً" type="button">
<span class="material-symbols-outlined text-[18px]">do_not_disturb_on</span>
</button>
</div>
</td>
</tr>
<!-- مستخدم 3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors user-row" data-dept="power" data-id="4892" data-name="م. محمود الجبالي" data-role="security_officer" data-status="active" data-title="مشرف أمن وسلامة منشآت">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-secondary-fixed-dim text-on-secondary-fixed flex items-center justify-center font-bold text-[13px]">
                      فج
                    </div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">م. محمود الجبالي</span>
<span class="font-label-sm text-label-sm text-outline">الرمز: #٤٨٩٢</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">shield</span>
<span>مشرف أمن صناعي</span>
</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-sm text-body-sm text-on-surface block">محطة الطاقة والمولدات</span>
<span class="font-label-sm text-label-sm text-outline">غرفة التحكم الأمني ٢</span>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-on-surface-variant" dir="ltr">
                  +20 54 443 2211
                </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span>
<span>نشط</span>
</span>
</td>
<td class="py-space-md px-space-md font-label-sm text-label-sm text-on-surface-variant">
                  أمس، ٠٣:٤٥ م
                </td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1">
<button class="btn-edit-user p-1 rounded-lg text-secondary hover:bg-surface-container transition-colors" title="تعديل الصلاحيات والأدوار" type="button">
<span class="material-symbols-outlined text-[18px]">rule_settings</span>
</button>
<button class="btn-toggle-status p-1 rounded-lg text-error hover:bg-error-container/40 transition-colors" title="إيقاف الحساب مؤقتاً" type="button">
<span class="material-symbols-outlined text-[18px]">do_not_disturb_on</span>
</button>
</div>
</td>
</tr>
<!-- مستخدم 4 -->
<tr class="hover:bg-surface-container-low/50 transition-colors user-row" data-dept="admin" data-id="2050" data-name="د. أنس المحمدي" data-role="plant_manager" data-status="active" data-title="مدير عام المنشأة الصناعية">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-[13px]">
                      أخ
                    </div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">د. أنس المحمدي</span>
<span class="font-label-sm text-label-sm text-outline">الرمز: #٢٠٥٠</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">admin_panel_settings</span>
<span>مدير المنشأة</span>
</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-sm text-body-sm text-on-surface block">الإدارة التنفيذية</span>
<span class="font-label-sm text-label-sm text-outline">المبنى الإداري المركزي</span>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-on-surface-variant" dir="ltr">
                  +20 56 777 8899
                </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span>
<span>نشط</span>
</span>
</td>
<td class="py-space-md px-space-md font-label-sm text-label-sm text-on-surface-variant">
                  منذ ساعة
                </td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1">
<button class="btn-edit-user p-1 rounded-lg text-secondary hover:bg-surface-container transition-colors" title="تعديل الصلاحيات والأدوار" type="button">
<span class="material-symbols-outlined text-[18px]">rule_settings</span>
</button>
<button class="btn-toggle-status p-1 rounded-lg text-error hover:bg-error-container/40 transition-colors" title="إيقاف الحساب مؤقتاً" type="button">
<span class="material-symbols-outlined text-[18px]">do_not_disturb_on</span>
</button>
</div>
</td>
</tr>
<!-- مستخدم 5 -->
<tr class="hover:bg-surface-container-low/50 transition-colors user-row" data-dept="warehouse" data-id="5521" data-name="سالم الدوسي" data-role="worker" data-status="suspended" data-title="أمين مخزن الدهانات والمواد اللاصقة">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center font-bold text-[13px]">
                      سد
                    </div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">سالم الدوسي</span>
<span class="font-label-sm text-label-sm text-outline">الرمز: #٥٥٢١</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">warehouse</span>
<span>عامل تشغيل / مستخدم</span>
</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-sm text-body-sm text-on-surface block">مخزن الأخشاب الخام</span>
<span class="font-label-sm text-label-sm text-outline">مخزن الدهانات والمواد اللاصقة</span>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-on-surface-variant" dir="ltr">
                  +20 53 111 2233
                </td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
<span>معلق مؤقتاً</span>
</span>
</td>
<td class="py-space-md px-space-md font-label-sm text-label-sm text-on-surface-variant">
                  منذ ٣ أيام
                </td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1">
<button class="btn-edit-user p-1 rounded-lg text-secondary hover:bg-surface-container transition-colors" title="تعديل الصلاحيات والأدوار" type="button">
<span class="material-symbols-outlined text-[18px]">rule_settings</span>
</button>
<button class="btn-toggle-status p-1 rounded-lg text-tertiary-container hover:bg-tertiary-fixed/40 transition-colors" title="إعادة تنشيط الحساب" type="button">
<span class="material-symbols-outlined text-[18px]">lock_open</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<div class="mt-auto p-space-md bg-surface-container-low/40 flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">الصفحة ١ من أصل ٤ صفحات تدقيق</span>
<div class="inline-flex items-center gap-space-xs">
<button class="px-space-sm py-1 rounded bg-surface-container text-on-surface-variant disabled:opacity-40 font-label-md text-label-md cursor-not-allowed" disabled="" type="button">السابق</button>
<button class="px-space-sm py-1 rounded bg-primary-container text-on-primary font-label-md text-label-md" type="button">١</button>
<button class="px-space-sm py-1 rounded bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">٢</button>
<button class="px-space-sm py-1 rounded bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">٣</button>
<button class="px-space-sm py-1 rounded bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">التالي</button>
</div>
</div>
</div>
</div>
<!-- بطاقة التحكم السريع وتعديل الصلاحيات (4 أعمدة على الشاشات الكبيرة) -->
<div class="xl:col-span-4 flex flex-col">
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col justify-between h-full relative overflow-hidden" id="editCardContainer">
<div>
<!-- ترويسة بطاقة التعديل -->
<div class="flex items-center justify-between pb-space-sm mb-space-md bg-surface-container-low -mx-space-lg -mt-space-lg p-space-md">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[22px]">tune</span>
<span class="font-title-md text-title-md text-on-surface">ضبط صلاحيات المستخدم</span>
</div>
<span class="font-label-sm text-label-sm px-space-sm py-space-xs rounded bg-surface-container text-primary font-mono" id="selectedUserIdBadge">#١٠٢٩</span>
</div>
<!-- تفاصيل المستخدم المختار -->
<div class="p-space-sm bg-surface-container-low rounded-lg mb-space-md flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center font-bold text-title-md" id="panelAvatar">
              رس
            </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface truncate" id="panelUserName">م. رامي السيد</span>
<span class="font-label-sm text-label-sm text-secondary truncate" id="panelUserRole">مشرف السلامة المهنية</span>
</div>
</div>
<!-- نموذج تعديل الدور -->
<div class="flex flex-col gap-space-xs mb-space-md">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">الدور الوظيفي المعتمد:</label>
<select class="h-10 px-space-md bg-surface-container-low rounded-lg text-on-surface text-body-md focus:outline-none focus:ring-1 focus:ring-secondary" id="editRoleSelect">
<option value="worker">عامل تشغيل / مستخدم عادي</option>
<option selected="" value="safety_officer">مسؤول سلامة مهنية (مشرف فحص)</option>
<option value="security_officer">مشرف أمن صناعي وحراسة</option>
<option value="plant_manager">مدير المنشأة / الإدارة العليا</option>
</select>
<span class="font-label-sm text-label-sm text-outline">تغيير الدور يعيد تعيين الصلاحيات القياسية تلقائياً.</span>
</div>
<!-- مربعات اختيار الصلاحيات الحرجة المباشرة -->
<div class="flex flex-col gap-space-sm mb-space-md">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">الصلاحيات والعمليات المصرحة:</span>
<label class="flex items-start gap-space-sm p-space-xs rounded-lg hover:bg-surface-container-low cursor-pointer transition-colors">
<input checked="" class="mt-1 w-4 h-4 rounded text-secondary focus:ring-secondary cursor-pointer" type="checkbox"/>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface leading-snug">اعتماد وإغلاق بلاغات الحوادث</span>
<span class="font-body-sm text-body-sm text-outline">حق توثيق انتهاء الإجراءات التصحيحية الميدانية.</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-xs rounded-lg hover:bg-surface-container-low cursor-pointer transition-colors">
<input checked="" class="mt-1 w-4 h-4 rounded text-secondary focus:ring-secondary cursor-pointer" type="checkbox"/>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface leading-snug">إصدار تصاريح الأعمال الخطرة (الساخنة)</span>
<span class="font-body-sm text-body-sm text-outline">السماح بعمليات القطع والصنفرة والتشغيل في مناطق الخطر.</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-xs rounded-lg hover:bg-surface-container-low cursor-pointer transition-colors">
<input checked="" class="mt-1 w-4 h-4 rounded text-secondary focus:ring-secondary cursor-pointer" type="checkbox"/>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface leading-snug">تصدير التقارير وسجلات الامتثال</span>
<span class="font-body-sm text-body-sm text-outline">تنزيل مستندات التدقيق الداخلي وتقارير هيئة الرقابة.</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-xs rounded-lg hover:bg-surface-container-low cursor-pointer transition-colors">
<input class="mt-1 w-4 h-4 rounded text-secondary focus:ring-secondary cursor-pointer" type="checkbox"/>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface leading-snug">تعديل الإعدادات العامة لمنظومة المنشأة</span>
<span class="font-body-sm text-body-sm text-outline">مقتصرة عادةً على مدراء النظام التنفيذيين.</span>
</div>
</label>
</div>
</div>
<!-- أزرار الحفظ والإلغاء -->
<div class="flex items-center gap-space-sm pt-space-md bg-surface-container-low/40 -mx-space-lg -mb-space-lg p-space-md">
<button class="flex-1 py-space-sm px-space-md bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg rounded-lg transition-colors flex items-center justify-center gap-space-xs shadow-sm" id="btnSavePermissions" type="button">
<span class="material-symbols-outlined text-[18px]">save</span>
<span>حفظ الصلاحيات</span>
</button>
<button class="py-space-sm px-space-md bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg rounded-lg transition-colors" id="btnCancelEdit" type="button">
            إلغاء
          </button>
</div>
</div>
</div>
</div>
<!-- قسم مصفوفة الصلاحيات والأدوار المعتمدة (Role & Permission Matrix) -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col mb-space-xl">
<div class="flex flex-col sm:flex-row sm:items-center justify-between pb-space-md mb-space-lg gap-space-xs">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary">table_chart</span>
<span>مصفوفة حوكمة الأدوار والصلاحيات الميدانية المعتمدة</span>
</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          توزيع واضح للمسؤوليات التشغيلية لضمان الامتثال لمعايير السلامة والصحة المهنية ومنع تضارب الصلاحيات.
        </p>
</div>
<div class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-space-sm py-1 rounded-lg self-start sm:self-auto">
<span class="material-symbols-outlined text-[16px] text-tertiary-container">verified</span>
<span>معتمدة وفق معيار الآيزو ٤٥٠٠١</span>
</div>
</div>
<!-- شبكة الأدوار الأربعة وفق النموذج المعتمد -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- الدور الأول: المستخدم / العامل -->
<div class="bg-surface-container-low/60 rounded-xl p-space-md flex flex-col justify-between hover:bg-surface-container-low transition-colors">
<div>
<div class="flex items-center gap-space-sm mb-space-sm pb-space-xs">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">person</span>
</div>
<div>
<span class="font-title-md text-title-md text-on-surface block">المستخدم / العامل</span>
<span class="font-label-sm text-label-sm text-outline">الكوادر التشغيلية بالميدان</span>
</div>
</div>
<div class="flex flex-col gap-space-xs mb-space-md">
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">تسجيل بلاغات الحوادث والملاحظات الآنية.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">متابعة مسار البلاغات الشخصية المقدمة.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">الاطلاع على تعليمات وإرشادات السلامة.</span>
</div>
</div>
</div>
<div class="pt-space-xs p-space-xs bg-surface-container-lowest rounded-lg flex items-center gap-space-xs text-error">
<span class="material-symbols-outlined text-[16px]">cancel</span>
<span class="font-label-sm text-label-sm font-semibold">لا يملك أي صلاحيات تعديل أو اعتماد</span>
</div>
</div>
<!-- الدور الثاني: مسؤول السلامة -->
<div class="bg-surface-container-low/60 rounded-xl p-space-md flex flex-col justify-between hover:bg-surface-container-low transition-colors">
<div>
<div class="flex items-center gap-space-sm mb-space-sm pb-space-xs">
<div class="w-8 h-8 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
</div>
<div>
<span class="font-title-md text-title-md text-on-surface block">مسؤول السلامة المهنية</span>
<span class="font-label-sm text-label-sm text-secondary">إشراف وتحقيق ميداني</span>
</div>
</div>
<div class="flex flex-col gap-space-xs mb-space-md">
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">فحص وتقييم بلاغات الحوادث والمخاطر.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">إجراء التحقيقات وتحديد الأسباب الجذرية.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">رصد وتحديث الإجراءات التصحيحية (CAPA).</span>
</div>
</div>
</div>
<div class="pt-space-xs p-space-xs bg-surface-container-lowest rounded-lg flex items-center gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[16px]">task_alt</span>
<span class="font-label-sm text-label-sm font-semibold">صلاحية إغلاق البلاغ واعتماد التصاريح</span>
</div>
</div>
<!-- الدور الثالث: مشرف السلامة الصناعي -->
<div class="bg-surface-container-low/60 rounded-xl p-space-md flex flex-col justify-between hover:bg-surface-container-low transition-colors">
<div>
<div class="flex items-center gap-space-sm mb-space-sm pb-space-xs">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[18px]">security</span>
</div>
<div>
<span class="font-title-md text-title-md text-on-surface block">مشرف السلامة الصناعي</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">طوارئ وتأمين المنشأة</span>
</div>
</div>
<div class="flex flex-col gap-space-xs mb-space-md">
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">استلام وقائع الطوارئ وتفعيل خطط الإخلاء.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">تأمين البوابات ونقاط العزل الصناعي.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">مراقبة حظر الدخول للمناطق غير الآمنة.</span>
</div>
</div>
</div>
<div class="pt-space-xs p-space-xs bg-surface-container-lowest rounded-lg flex items-center gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">emergency</span>
<span class="font-label-sm text-label-sm font-semibold">صلاحية التدخل السريع وإطلاق الإنذار</span>
</div>
</div>
<!-- الدور الرابع: مدير المنشأة -->
<div class="bg-surface-container-low/60 rounded-xl p-space-md flex flex-col justify-between hover:bg-surface-container-low transition-colors">
<div>
<div class="flex items-center gap-space-sm mb-space-sm pb-space-xs">
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
<span class="material-symbols-outlined text-[18px]">monitoring</span>
</div>
<div>
<span class="font-title-md text-title-md text-on-surface block">مدير المنشأة</span>
<span class="font-label-sm text-label-sm text-primary">الإدارة والرقابة الاستراتيجية</span>
</div>
</div>
<div class="flex flex-col gap-space-xs mb-space-md">
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">الاطلاع على لوحات ومؤشرات الأداء الكلية.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">مراجعة تقارير التدقيق والحوادث الجسيمة.</span>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary-container shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">تصدير إحصائيات السلامة للإدارات العليا.</span>
</div>
</div>
</div>
<div class="pt-space-xs p-space-xs bg-surface-container-lowest rounded-lg flex items-center gap-space-xs text-primary font-semibold">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span class="font-label-sm text-label-sm">اطلاع رقابي دون تدخل بالإدخال اليومي</span>
</div>
</div>
</div>
</div>
<!-- نافذة منبثقة تفاعلية: إضافة مستخدم جديد (Modal) -->
<div class="fixed inset-0 z-50 bg-inverse-surface/50 backdrop-blur-sm hidden items-center justify-center p-space-md" id="newUserModal">
<div class="bg-surface-container-lowest rounded-xl shadow-xl w-full max-w-xl overflow-hidden flex flex-col">
<div class="p-space-md bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">person_add</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">إضافة موظف جديد للمنظومة</span>
</div>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container flex items-center justify-center text-on-surface-variant transition-colors" id="btnCloseModal" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<form class="p-space-lg flex flex-col gap-space-md" id="newUserForm">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">الاسم الكامل للموظف:</label>
<input class="h-10 px-space-md bg-surface-container-low rounded-lg text-on-surface text-body-md focus:bg-surface-container-lowest focus:ring-1 focus:ring-secondary outline-none" placeholder="مثال: م. أحمد الدوسري" required="" type="text"/>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">الرقم الوظيفي:</label>
<input class="h-10 px-space-md bg-surface-container-low rounded-lg text-on-surface text-body-md focus:bg-surface-container-lowest focus:ring-1 focus:ring-secondary outline-none" placeholder="مثال: 6012" required="" type="text"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">الدور الوظيفي في المنظومة:</label>
<select class="h-10 px-space-md bg-surface-container-low rounded-lg text-on-surface text-body-md focus:ring-1 focus:ring-secondary outline-none">
<option value="worker">عامل تشغيل / مستخدم</option>
<option value="safety_officer">مسؤول سلامة مهنية</option>
<option value="security_officer">مشرف أمن صناعي</option>
<option value="plant_manager">مدير المنشأة</option>
</select>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">القسم وموقع العمل:</label>
<select class="h-10 px-space-md bg-surface-container-low rounded-lg text-on-surface text-body-md focus:ring-1 focus:ring-secondary outline-none">
<option>خط الإنتاج والنشر - ب</option>
<option>مخزن الأخشاب الخام</option>
<option>محطة الطاقة والمولدات</option>
<option>الصيانة الميكانيكية</option>
<option>مبنى الإدارة العامة</option>
</select>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">رقم الهاتف الميداني:</label>
<input class="h-10 px-space-md bg-surface-container-low rounded-lg text-on-surface text-body-md focus:ring-1 focus:ring-secondary outline-none" dir="ltr" placeholder="+20 5x xxx xxxx" type="tel"/>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">البريد الإلكتروني المعتمد:</label>
<input class="h-10 px-space-md bg-surface-container-low rounded-lg text-on-surface text-body-md focus:ring-1 focus:ring-secondary outline-none" dir="ltr" placeholder="user@factory.sa" type="email"/>
</div>
</div>
<div class="flex items-center gap-space-xs mt-space-xs p-space-sm bg-surface-container-low rounded-lg text-secondary">
<span class="material-symbols-outlined text-[18px]">info</span>
<span class="font-label-sm text-label-sm">سيتم إرسال رابط تفعيل الحساب وتعيين كلمة المرور إلى هاتف الموظف مباشرة.</span>
</div>
<div class="flex items-center justify-end gap-space-sm mt-space-sm pt-space-sm">
<button class="py-space-sm px-space-md bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg rounded-lg transition-colors" id="btnCancelModal" type="button">
            إلغاء
          </button>
<button class="py-space-sm px-space-md bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg rounded-lg transition-colors flex items-center gap-space-xs" type="submit">
<span class="material-symbols-outlined text-[18px]">check</span>
<span>تأكيد الإضافة والتفعيل</span>
</button>
</div>
</form>
</div>
</div>
<!-- تنبيه تأكيد تفاعلي صغير أسفل الشاشة (Toast Feedback) -->
<div class="fixed bottom-space-lg left-space-lg bg-inverse-surface text-inverse-on-surface px-space-md py-space-sm rounded-lg shadow-lg flex items-center gap-space-sm z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none" id="toastNotification">
<span class="material-symbols-outlined text-tertiary-fixed text-[20px]">check_circle</span>
<span class="font-label-lg text-label-lg" id="toastMessage">تم تحديث صلاحيات المستخدم بنجاح.</span>
</div>
</div>
<script>
  // التفاعل البرمجي للشاشة
  (function initUserPermissionsManagement() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const deptFilter = document.getElementById('deptFilter');
    const statusFilter = document.getElementById('statusFilter');
    const resetFiltersBtn = document.getElementById('resetFilters');
    const userRows = document.querySelectorAll('.user-row');
    const recordCountBadge = document.getElementById('tableRecordCount');

    // وظيفة الفلترة والبحث المباشر
    function filterTable() {
      const query = (searchInput.value || '').trim().toLowerCase();
      const selectedRole = roleFilter.value;
      const selectedDept = deptFilter.value;
      const selectedStatus = statusFilter.value;

      let visibleCount = 0;

      userRows.forEach(row => {
        const rowText = row.textContent.toLowerCase();
        const rowRole = row.getAttribute('data-role');
        const rowDept = row.getAttribute('data-dept');
        const rowStatus = row.getAttribute('data-status');

        const matchesQuery = !query || rowText.includes(query);
        const matchesRole = selectedRole === 'all' || rowRole === selectedRole;
        const matchesDept = selectedDept === 'all' || rowDept === selectedDept;
        const matchesStatus = selectedStatus === 'all' || rowStatus === selectedStatus;

        if (matchesQuery && matchesRole && matchesDept && matchesStatus) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      if (recordCountBadge) {
        recordCountBadge.textContent = `عرض ${visibleCount} من أصل ٤٨ موظف`;
      }
    }

    searchInput?.addEventListener('input', filterTable);
    roleFilter?.addEventListener('change', filterTable);
    deptFilter?.addEventListener('change', filterTable);
    statusFilter?.addEventListener('change', filterTable);

    resetFiltersBtn?.addEventListener('click', () => {
      searchInput.value = '';
      roleFilter.value = 'all';
      deptFilter.value = 'all';
      statusFilter.value = 'all';
      filterTable();
    });

    // تبديل المستخدم المعروض في بطاقة تعديل الصلاحيات الجانبية
    const editButtons = document.querySelectorAll('.btn-edit-user');
    const panelUserName = document.getElementById('panelUserName');
    const panelUserRole = document.getElementById('panelUserRole');
    const selectedUserIdBadge = document.getElementById('selectedUserIdBadge');
    const panelAvatar = document.getElementById('panelAvatar');
    const editRoleSelect = document.getElementById('editRoleSelect');

    editButtons.forEach(btn => {
      btn.addEventListener('click', (e) => {
        const row = e.target.closest('.user-row');
        if (!row) return;

        const name = row.getAttribute('data-name');
        const title = row.getAttribute('data-title');
        const id = row.getAttribute('data-id');
        const role = row.getAttribute('data-role');

        panelUserName.textContent = name;
        panelUserRole.textContent = title;
        selectedUserIdBadge.textContent = '#' + id;
        panelAvatar.textContent = name.split(' ').slice(0, 2).map(n => n.charAt(0)).join('');
        editRoleSelect.value = role;

        // تأثير وميض خفيف للفت الانتباه
        const editCard = document.getElementById('editCardContainer');
        editCard.classList.add('ring-2', 'ring-secondary');
        setTimeout(() => editCard.classList.remove('ring-2', 'ring-secondary'), 600);
      });
    });

    // تبديل حالة المستخدم (تنشيط / تعليق)
    const toggleStatusButtons = document.querySelectorAll('.btn-toggle-status');
    toggleStatusButtons.forEach(btn => {
      btn.addEventListener('click', (e) => {
        const row = e.target.closest('.user-row');
        if (!row) return;
        const currentStatus = row.getAttribute('data-status');
        const newStatus = currentStatus === 'active' ? 'suspended' : 'active';
        row.setAttribute('data-status', newStatus);

        showToast(newStatus === 'active' ? 'تمت إعادة تنشيط الحساب بنجاح.' : 'تم تعليق الحساب مؤقتاً.');
      });
    });

    // حفظ الصلاحيات
    const btnSavePermissions = document.getElementById('btnSavePermissions');
    btnSavePermissions?.addEventListener('click', () => {
      showToast('تم حفظ الصلاحيات المحدثة للمستخدم بنجاح.');
    });

    // إشعار Toast
    function showToast(message) {
      const toast = document.getElementById('toastNotification');
      const toastMsg = document.getElementById('toastMessage');
      if (!toast || !toastMsg) return;

      toastMsg.textContent = message;
      toast.classList.remove('translate-y-24', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');

      setTimeout(() => {
        toast.classList.add('translate-y-24', 'opacity-0');
        toast.classList.remove('translate-y-0', 'opacity-100');
      }, 3000);
    }

    // نافذة إضافة مستخدم
    const modal = document.getElementById('newUserModal');
    const btnOpenNewUser = document.getElementById('btnOpenNewUser');
    const btnCloseModal = document.getElementById('btnCloseModal');
    const btnCancelModal = document.getElementById('btnCancelModal');
    const newUserForm = document.getElementById('newUserForm');

    function openModal() {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    btnOpenNewUser?.addEventListener('click', openModal);
    btnCloseModal?.addEventListener('click', closeModal);
    btnCancelModal?.addEventListener('click', closeModal);

    modal?.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });

    newUserForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      closeModal();
      showToast('تمت إضافة المستخدم وإرسال بيانات الاعتماد بنجاح.');
      newUserForm.reset();
    });

    // تصدير السجل
    const btnExportUsers = document.getElementById('btnExportUsers');
    btnExportUsers?.addEventListener('click', () => {
      showToast('جاري تصدير وثيقة سجل المستخدمين الميدانيين بصيغة كشف معتمد...');
    });

  })();
</script></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>