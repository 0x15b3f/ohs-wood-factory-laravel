<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary":"#00253d","on-secondary-container":"#00587f","secondary-container":"#88ceff","inverse-on-surface":"#e7f2ff","primary-fixed-dim":"#a9caeb","background":"#f7f9ff","inverse-surface":"#213241","tertiary-fixed":"#9af6b8","error-container":"#ffdad6","on-secondary-fixed":"#001e2f","tertiary-fixed-dim":"#7ed99e","surface-container-lowest":"#ffffff","on-secondary-fixed-variant":"#004c6e","on-background":"#0b1d2b","error":"#ba1a1a","surface-container-low":"#ecf4ff","on-error-container":"#93000a","surface-container-high":"#d8eafe","on-tertiary":"#ffffff","on-tertiary-container":"#59b47c","surface-variant":"#d2e4f8","on-surface":"#0b1d2b","surface-bright":"#f7f9ff","outline-variant":"#c2c7ce","on-secondary":"#ffffff","tertiary-container":"#004223","secondary-fixed":"#c8e6ff","outline":"#73777e","primary-container":"#183b56","surface-tint":"#41617e","on-error":"#ffffff","on-primary-fixed":"#001d32","secondary-fixed-dim":"#88ceff","on-tertiary-fixed-variant":"#00522d","secondary":"#006590","on-primary":"#ffffff","on-surface-variant":"#42474d","surface-container-highest":"#d2e4f8","surface-container":"#e2efff","primary-fixed":"#cde5ff","on-primary-container":"#85a5c5","inverse-primary":"#a9caeb","surface-dim":"#cadcef","on-primary-fixed-variant":"#284a65","tertiary":"#002a14","surface":"#f7f9ff","on-tertiary-fixed":"#00210f"},"borderRadius":{"DEFAULT":"0.125rem","lg":"0.25rem","xl":"0.5rem","full":"0.75rem"},"spacing":{"space-xs":"0.25rem","gutter":"1.5rem","space-md":"1rem","margin":"2rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xl":"2.5rem"},"fontFamily":{"headline-lg":["Cairo"],"title-md":["Cairo"],"display-lg":["Cairo"],"body-sm":["Cairo"],"label-sm":["Cairo"],"label-md":["Cairo"],"body-lg":["Cairo"],"label-lg":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"headline-sm":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"headline-lg":["28px",{"lineHeight":"38px","fontWeight":"700"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"display-lg":["36px",{"lineHeight":"48px","fontWeight":"700"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","fontWeight":"500"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"body-lg":["16px",{"lineHeight":"26px","fontWeight":"400"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"body-md":["14px",{"lineHeight":"22px","fontWeight":"400"}],"display-lg-mobile":["28px",{"lineHeight":"38px","fontWeight":"700"}],"headline-sm":["18px",{"lineHeight":"26px","fontWeight":"600"}],"headline-md":["22px",{"lineHeight":"32px","fontWeight":"600"}]}}}}</script></head><body class="bg-surface font-body-md text-on-surface"><aside class="fixed right-0 top-0 h-full w-64 bg-surface-container-lowest z-50 flex flex-col shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 px-gutter flex items-center gap-space-sm bg-surface-container-lowest"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-white text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-label-lg text-label-lg text-primary leading-tight">منصة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant leading-tight">الصحة والبيئة المهنية</span></div></div><div class="px-space-md py-space-sm"><span class="font-label-sm text-label-sm text-outline px-space-sm uppercase tracking-wider">التنقل السريع</span></div><nav class="flex-1 px-space-sm space-y-space-xs" data-active-classes="bg-surface-container text-primary font-bold"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="dashboard" href="{{ route('safety-home') }}"><span class="material-symbols-outlined text-[20px]">home</span><span class="font-body-md text-body-md">الرئيسية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="new-report" href="{{ route('incident-report') }}"><span class="material-symbols-outlined text-[20px]">add_circle</span><span class="font-body-md text-body-md">تسجيل بلاغ جديد</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="reports-history" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">assignment</span><span class="font-body-md text-body-md">سجل البلاغات</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-all bg-surface-container text-primary font-bold" data-path="admin-control" href="{{ route('safety-admin-dashboard') }}"><span class="material-symbols-outlined text-[20px]">admin_panel_settings</span><span class="font-body-md text-body-md">لوحة تحكم المسؤول</span></a></nav><div class="p-space-md bg-surface-container-lowest"><div class="bg-surface-container-low rounded-lg p-space-sm flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[20px]">verified_user</span><div class="flex flex-col"><span class="font-label-sm text-label-sm text-primary">الامتثال القياسي</span><span class="font-body-sm text-body-sm text-on-surface-variant">ISO 45001:2018</span></div></div></div></aside><div class="pr-64"><header class="fixed top-0 right-64 left-0 h-16 bg-surface-container-lowest/95 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-gutter flex items-center justify-between"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-primary">منظومة السلامة الميدانية</span></div><div class="flex items-center gap-space-lg"><button class="relative p-space-xs text-on-surface-variant hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1 left-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="flex flex-col items-start text-right"><span class="font-label-md text-label-md text-on-surface leading-tight">{{ auth()->user()?->full_name ?? 'م. أحمد حسن' }}</span><span class="font-label-sm text-label-sm text-secondary leading-tight">{{ auth()->user()?->display_title ?? 'مسؤول السلامة (مشرف)' }}</span></div></div></div></div></header><main class="relative pt-16 w-full px-gutter py-space-lg bg-surface"><div class="flex flex-col w-full">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md mb-space-xl">
<div>
<div class="flex items-center gap-space-xs text-secondary mb-space-xs">
<span class="material-symbols-outlined text-[18px]">verified</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">منظومة السلامة والصحة المهنية • قسم الهندسة الصناعية</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary">لوحة تحكم مسؤول السلامة</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
        متابعة المؤشرات الميدانية، حصر البلاغات، ومراجعة سجل المخاطر الحالية للمنشأة الصناعية وفق معيار ISO 45001.
      </p>
</div>
<div class="flex items-center gap-space-sm self-start md:self-auto">
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-space-sm rounded-lg text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px] text-secondary">calendar_today</span>
<span>اليوم: 24 أكتوبر 2024</span>
</div>
<button class="bg-primary text-on-primary hover:bg-secondary transition-colors px-space-md py-space-sm rounded-lg font-label-lg text-label-lg flex items-center gap-space-xs shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">file_download</span>
<span>تصدير التقرير (CSV)</span>
</button>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md mb-space-xl">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-secondary"></div>
<div class="flex items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">إجمالي البلاغات</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">assignment</span>
</div>
</div>
<div class="flex items-baseline justify-between">
<span class="font-display-lg text-display-lg text-primary tracking-tight">12</span>
<span class="font-label-sm text-label-sm text-secondary bg-surface-container-low px-space-xs py-0.5 rounded">مجموع الفترة</span>
</div>
<span class="font-body-sm text-body-sm text-outline mt-space-xs">خلال الشهر التشغيلي الحالي</span>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-error"></div>
<div class="flex items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">بلاغات جديدة</span>
<div class="w-10 h-10 rounded-lg bg-error-container flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[20px]">notification_important</span>
</div>
</div>
<div class="flex items-baseline justify-between">
<span class="font-display-lg text-display-lg text-error tracking-tight">2</span>
<span class="font-label-sm text-label-sm text-on-error-container bg-error-container px-space-xs py-0.5 rounded">تتطلب استجابة</span>
</div>
<span class="font-body-sm text-body-sm text-outline mt-space-xs">واردة خلال آخر 24 ساعة</span>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-secondary-container"></div>
<div class="flex items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">قيد المتابعة</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">pending_actions</span>
</div>
</div>
<div class="flex items-baseline justify-between">
<span class="font-display-lg text-display-lg text-primary tracking-tight">3</span>
<span class="font-label-sm text-label-sm text-on-secondary-container bg-surface-container-high px-space-xs py-0.5 rounded">إجراءات جارية</span>
</div>
<span class="font-body-sm text-body-sm text-outline mt-space-xs">تحت إشراف فرق السلامة</span>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 left-0 h-1 bg-tertiary-fixed-dim"></div>
<div class="flex items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">بلاغات مغلقة</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-on-tertiary-container">
<span class="material-symbols-outlined text-[20px]">task_alt</span>
</div>
</div>
<div class="flex items-baseline justify-between">
<span class="font-display-lg text-display-lg text-primary tracking-tight">7</span>
<span class="font-label-sm text-label-sm text-on-tertiary-container bg-surface-container-low px-space-xs py-0.5 rounded">معالجة مكتملة</span>
</div>
<span class="font-body-sm text-body-sm text-outline mt-space-xs">أغلقت بنسبة نجاح 100%</span>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex items-center justify-between mb-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-2.5 h-6 bg-primary rounded-full"></div>
<div>
<h2 class="font-headline-sm text-headline-sm text-primary">آخر 5 بلاغات في المصنع</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">سجل الحوادث والملاحظات المسجلة حديثاً على خطوط الإنتاج</p>
</div>
</div>
<a class="text-secondary hover:text-primary font-label-md text-label-md flex items-center gap-1 transition-colors" data-path="reports-history" href="{{ route('incident-register') }}">
<span>عرض الأرشيف الكامل</span>
<span class="material-symbols-outlined text-[16px]">chevron_left</span>
</a>
</div>
<div class="overflow-x-auto">
<table class="w-full text-right border-collapse">
<thead>
<tr class="bg-surface-container-low text-primary font-label-md text-label-md">
<th class="py-space-sm px-space-md rounded-r-lg">رقم البلاغ</th>
<th class="py-space-sm px-space-md">نوع الحادث</th>
<th class="py-space-sm px-space-md">الموقع</th>
<th class="py-space-sm px-space-md">التاريخ</th>
<th class="py-space-sm px-space-md">مستوى الخطورة</th>
<th class="py-space-sm px-space-md">الحالة</th>
<th class="py-space-sm px-space-md text-center rounded-l-lg">إجراء</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
<tr class="hover:bg-surface-container-low/40 transition-colors">
<td class="py-space-md px-space-md font-label-md text-label-md text-primary font-bold">#REP-1092</td>
<td class="py-space-md px-space-md font-body-md text-body-md text-on-surface">تسرب زيوت هيدروليكية</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">عنبر الكبس الآلي - ب</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">24 أكتوبر 2024</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded text-error bg-error-container font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                  مرتفع جدًا
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-xs py-0.5 rounded text-error font-label-sm text-label-sm bg-error-container">
                  جديد
                </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="text-secondary hover:text-primary hover:bg-surface-container-low font-label-md text-label-md px-space-sm py-1 rounded transition-colors" onclick="openDetailsModal('REP-1092', 'تسرب زيوت هيدروليكية', 'عنبر الكبس الآلي - ب', 'خطر انزلاق ومخاطر حريق محتملة، تم إيقاف المضخة فوراً لتجنب تفاقم التسريب.')" type="button">
                  عرض التفاصيل
                </button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/40 transition-colors">
<td class="py-space-md px-space-md font-label-md text-label-md text-primary font-bold">#REP-1091</td>
<td class="py-space-md px-space-md font-body-md text-body-md text-on-surface">عطل في تهوية الأبخرة</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">مختبر المعالجة الكيميائية</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">23 أكتوبر 2024</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded text-on-secondary-container bg-surface-container-high font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                  متوسط
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-xs py-0.5 rounded text-secondary font-label-sm text-label-sm bg-surface-container-low">
                  قيد المتابعة
                </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="text-secondary hover:text-primary hover:bg-surface-container-low font-label-md text-label-md px-space-sm py-1 rounded transition-colors" onclick="openDetailsModal('REP-1091', 'عطل في تهوية الأبخرة', 'مختبر المعالجة الكيميائية', 'انخفاض سحب مروحة التهوية المركزية؛ جارٍ استبدال مرشح الهواء بواسطة الصيانة.')" type="button">
                  عرض التفاصيل
                </button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/40 transition-colors">
<td class="py-space-md px-space-md font-label-md text-label-md text-primary font-bold">#REP-1090</td>
<td class="py-space-md px-space-md font-body-md text-body-md text-on-surface">انسداد ممر الطوارئ الغربي</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">مخزن الأخشاب الخام</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">22 أكتوبر 2024</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded text-on-secondary-container bg-surface-container-high font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                  متوسط
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-xs py-0.5 rounded text-secondary font-label-sm text-label-sm bg-surface-container-low">
                  قيد المتابعة
                </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="text-secondary hover:text-primary hover:bg-surface-container-low font-label-md text-label-md px-space-sm py-1 rounded transition-colors" onclick="openDetailsModal('REP-1090', 'انسداد ممر الطوارئ الغربي', 'مخزن الأخشاب الخام', 'وجود طبالي خشبية تعيق مسار الإخلاء السريع؛ تم توجيه إنذار لفريق المستودعات لنقلها فوراً.')" type="button">
                  عرض التفاصيل
                </button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/40 transition-colors">
<td class="py-space-md px-space-md font-label-md text-label-md text-primary font-bold">#REP-1089</td>
<td class="py-space-md px-space-md font-body-md text-body-md text-on-surface">تلف غطاء حماية التروس</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">خط تجهيز وتكديس الألواح 1</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">21 أكتوبر 2024</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded text-error bg-error-container font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                  مرتفع
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-xs py-0.5 rounded text-on-tertiary-container font-label-sm text-label-sm bg-surface-container-low">
                  مغلق
                </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="text-secondary hover:text-primary hover:bg-surface-container-low font-label-md text-label-md px-space-sm py-1 rounded transition-colors" onclick="openDetailsModal('REP-1089', 'تلف غطاء حماية التروس', 'خط تجهيز وتكديس الألواح 1', 'تم تثبيت حاجز الحماية المعدني لماكينة الصنفرة واختبار التشغيل بنجاح.')" type="button">
                  عرض التفاصيل
                </button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/40 transition-colors">
<td class="py-space-md px-space-md font-label-md text-label-md text-primary font-bold">#REP-1088</td>
<td class="py-space-md px-space-md font-body-md text-body-md text-on-surface">إضاءة طوارئ غير مستجيبة</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">مبنى الإدارة الفنية</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">19 أكتوبر 2024</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded text-on-surface-variant bg-surface-container font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  منخفض
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-xs py-0.5 rounded text-on-tertiary-container font-label-sm text-label-sm bg-surface-container-low">
                  مغلق
                </span>
</td>
<td class="py-space-md px-space-md text-center">
<button class="text-secondary hover:text-primary hover:bg-surface-container-low font-label-md text-label-md px-space-sm py-1 rounded transition-colors" onclick="openDetailsModal('REP-1088', 'إضاءة طوارئ غير مستجيبة', 'مبنى الإدارة الفنية', 'تم استبدال بطارية الإضاءة الاحتياطية وإعادة فحص دائرة التيار المستمر.')" type="button">
                  عرض التفاصيل
                </button>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[22px]">warning</span>
<h2 class="font-headline-sm text-headline-sm text-primary">المخاطر الملاحظة</h2>
</div>
<span class="font-label-sm text-label-sm bg-surface-container-low text-secondary px-space-xs py-0.5 rounded">أهم 3 مخاطر</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">حالات رصد دوري بحاجة لمعالجة هندسية فورية لتقليل مؤشر الحوادث الوشيكة.</p>
<div class="space-y-space-md">
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-title-md text-title-md text-primary">اهتزاز عالي في ضاغط الهواء 4</span>
<span class="inline-flex items-center px-2 py-0.5 rounded text-error font-label-sm text-label-sm bg-error-container">
                بانتظار الصيانة
              </span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">location_on</span>
<span>محطة المرافق المركزية - بلوك 2</span>
</div>
</div>
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-title-md text-title-md text-primary">تآكل عازل كابل طاقة رئيسي</span>
<span class="inline-flex items-center px-2 py-0.5 rounded text-secondary font-label-sm text-label-sm bg-surface-container-high">
                جارٍ التوريد
              </span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">location_on</span>
<span>مسار التغذية الكهربائية بالورشة رقم 3</span>
</div>
</div>
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-title-md text-title-md text-primary">نقص لوحات الإرشاد والتحذير</span>
<span class="inline-flex items-center px-2 py-0.5 rounded text-on-tertiary-container font-label-sm text-label-sm bg-surface-container-highest">
                مجدول للتنفيذ
              </span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">location_on</span>
<span>منطقة تفريغ وتداول المواد الكيميائية</span>
</div>
</div>
</div>
</div>
<div class="bg-primary text-on-primary rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary-fixed text-[24px]">school</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-primary">حالة النظام</h3>
<p class="font-body-sm text-body-sm text-on-primary-container mt-1">
              تم التحقق من ربط جميع نماذج الإدخال بمعايير السلامة الصناعية (OSHA &amp; ISO 45001) ضمن نطاق تقييم .
            </p>
</div>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between font-label-sm text-label-sm text-on-primary-container">
<span>إصدار النموذج: v1.0.4</span>
<span class="flex items-center gap-1 text-secondary-fixed">
<span class="w-2 h-2 rounded-full bg-tertiary-fixed"></span>
            جاهز للاختبار والعرض
          </span>
</div>
</div>
</div>
</div>
<div class="fixed inset-0 z-50 bg-primary/40 backdrop-blur-sm hidden flex items-center justify-center p-space-md" id="detailsModal">
<div class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-lg shadow-xl relative animate-in fade-in duration-200">
<div class="flex items-center justify-between pb-space-sm mb-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">info</span>
<h3 class="font-headline-sm text-headline-sm text-primary" id="modalTitle">تفاصيل البلاغ</h3>
</div>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface flex items-center justify-center" onclick="closeDetailsModal()" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<div class="space-y-space-md text-right">
<div>
<span class="font-label-sm text-label-sm text-outline block">معرف البلاغ والموقع</span>
<p class="font-label-lg text-label-lg text-primary mt-0.5" id="modalMeta"></p>
</div>
<div>
<span class="font-label-sm text-label-sm text-outline block">الوصف والإجراء المتخذ</span>
<p class="font-body-md text-body-md text-on-surface-variant mt-1 leading-relaxed bg-surface-container-low p-space-md rounded-lg" id="modalBody"></p>
</div>
</div>
<div class="mt-space-lg flex justify-end gap-space-sm">
<button class="px-space-md py-space-sm bg-surface-container-high text-primary hover:bg-surface-container font-label-md text-label-md rounded-lg transition-colors" onclick="closeDetailsModal()" type="button">
          إغلاق
        </button>
</div>
</div>
</div>
</div>
<script>
  function openDetailsModal(id, title, location, desc) {
    var modal = document.getElementById('detailsModal');
    if (!modal) return;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalMeta').textContent = id + ' — ' + location;
    document.getElementById('modalBody').textContent = desc;
    modal.classList.remove('hidden');
  }

  function closeDetailsModal() {
    var modal = document.getElementById('detailsModal');
    if (modal) {
      modal.classList.add('hidden');
    }
  }

  window.addEventListener('click', function(e) {
    var modal = document.getElementById('detailsModal');
    if (modal && e.target === modal) {
      closeDetailsModal();
    }
  });
</script></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/ohs-enhancements.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>