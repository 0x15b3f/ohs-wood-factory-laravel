<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-secondary-fixed": "#001e2f", "outline-variant": "#c2c7ce", "background": "#f7f9ff", "surface-tint": "#41617e", "inverse-surface": "#213241", "outline": "#73777e", "inverse-on-surface": "#e7f2ff", "on-secondary-fixed-variant": "#004c6e", "secondary-fixed-dim": "#88ceff", "surface-container": "#e2efff", "secondary-fixed": "#c8e6ff", "on-error": "#ffffff", "secondary": "#006590", "on-primary": "#ffffff", "on-error-container": "#93000a", "on-primary-fixed-variant": "#284a65", "on-tertiary-fixed": "#00210f", "on-secondary-container": "#00587f", "on-tertiary-fixed-variant": "#00522d", "error-container": "#ffdad6", "surface-container-low": "#ecf4ff", "on-secondary": "#ffffff", "surface-dim": "#cadcef", "surface-container-lowest": "#ffffff", "secondary-container": "#88ceff", "on-tertiary-container": "#59b47c", "on-primary-fixed": "#001d32", "on-surface": "#0b1d2b", "surface-variant": "#d2e4f8", "inverse-primary": "#a9caeb", "primary-container": "#183b56", "on-primary-container": "#85a5c5", "on-background": "#0b1d2b", "primary-fixed": "#cde5ff", "surface-container-high": "#d8eafe", "on-tertiary": "#ffffff", "surface": "#f7f9ff", "surface-bright": "#f7f9ff", "surface-container-highest": "#d2e4f8", "tertiary-fixed-dim": "#7ed99e", "primary-fixed-dim": "#a9caeb", "primary": "#00253d", "tertiary": "#002a14", "error": "#ba1a1a", "tertiary-fixed": "#9af6b8", "tertiary-container": "#004223", "on-surface-variant": "#42474d" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "gutter": "1.5rem", "space-xl": "2.5rem", "space-xs": "0.25rem", "space-lg": "1.5rem", "space-md": "1rem", "margin": "2rem", "space-sm": "0.5rem" }, "fontFamily": { "body-lg": ["Cairo"], "title-md": ["Cairo"], "display-lg-mobile": ["Cairo"], "label-sm": ["Cairo"], "label-lg": ["Cairo"], "body-md": ["Cairo"], "headline-sm": ["Cairo"], "label-md": ["Cairo"], "body-sm": ["Cairo"], "headline-md": ["Cairo"], "display-lg": ["Cairo"], "headline-lg": ["Cairo"] }, "fontSize": { "body-lg": ["16px", {"lineHeight": "26px", "fontWeight": "400"}], "title-md": ["16px", {"lineHeight": "24px", "fontWeight": "600"}], "display-lg-mobile": ["28px", {"lineHeight": "38px", "fontWeight": "700"}], "label-sm": ["11px", {"lineHeight": "14px", "fontWeight": "500"}], "label-lg": ["14px", {"lineHeight": "20px", "fontWeight": "600"}], "body-md": ["14px", {"lineHeight": "22px", "fontWeight": "400"}], "headline-sm": ["18px", {"lineHeight": "26px", "fontWeight": "600"}], "label-md": ["12px", {"lineHeight": "16px", "fontWeight": "600"}], "body-sm": ["12px", {"lineHeight": "18px", "fontWeight": "400"}], "headline-md": ["22px", {"lineHeight": "32px", "fontWeight": "600"}], "display-lg": ["36px", {"lineHeight": "48px", "fontWeight": "700"}], "headline-lg": ["28px", {"lineHeight": "38px", "fontWeight": "700"}] } } } };</script></head><body class="bg-surface font-body-md text-body-md text-on-surface"><aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-primary-container text-on-primary"><span class="material-symbols-outlined text-[28px] text-secondary-fixed-dim">shield</span><div class="flex flex-col"><span class="font-title-md text-title-md leading-none text-on-primary">منصة السلامة المهنية</span><span class="font-label-sm text-label-sm text-on-primary-container">بوابة العامل</span></div></div><div class="p-space-md"><div class="bg-surface-container-low p-space-sm rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[22px]">factory</span><div class="flex flex-col overflow-hidden"><span class="font-label-sm text-label-sm text-on-surface-variant">المنشأة الحالية</span><span class="font-label-lg text-label-lg text-on-surface truncate">مصنع الأخشاب</span></div></div></div><nav class="flex flex-col gap-space-xs px-space-md" data-active-classes="bg-primary text-on-primary font-title-md"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="dashboard-worker" href="{{ route('worker-home') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span>الرئيسية</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary text-on-primary font-title-md" data-path="incident-report" href="{{ route('worker-incident-form') }}"><span class="material-symbols-outlined text-[20px]">add_alert</span><span>تسجيل بلاغ حادث جديد</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="my-reports" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment</span><span>سجل بلاغاتي السابقة</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-guidelines" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">menu_book</span><span>إرشادات وقواعد السلامة الصناعية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-announcements" href="{{ route('admin-dashboard-alerts') }}"><span class="material-symbols-outlined text-[20px]">campaign</span><span>تنبيهات السلامة العامة</span></a></nav></div><div class="p-space-md bg-surface-container-low m-space-md rounded-lg"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[20px]">support_agent</span><div class="flex flex-col"><span class="font-label-lg text-label-lg text-on-surface">غرفة التحكم المركزية</span><span class="font-label-sm text-label-sm text-on-surface-variant">متاحة على مدار الساعة للطوارئ</span></div></div></div></aside><div class="pr-72"><header class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-space-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-xs text-on-surface-variant"><span class="material-symbols-outlined text-[20px] text-secondary">location_on</span><span class="font-label-lg text-label-lg text-on-surface">ورشة التقطيع والتجهيز - خط نشر الألواح</span></div></div><div class="flex items-center gap-space-lg"><button class="relative p-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors flex items-center justify-center" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1 left-1 w-2 h-2 rounded-full bg-error"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface text-right">{{ auth()->user()?->full_name ?? 'عبد الله الرشيدي' }}</span><span class="font-label-sm text-label-sm text-on-surface-variant text-right">{{ auth()->user()?->display_title ?? 'مشغل خط الإنتاج' }}</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 bg-surface min-h-screen px-space-lg py-space-lg"><div class="flex flex-col w-full">
<div class="flex flex-col gap-space-lg max-w-6xl mx-auto w-full pb-space-xl">
<!-- رأس الصفحة التوجيهي والنداء الإجرائي -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-lg bg-error-container text-on-error-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">emergency_home</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-headline-md text-headline-md text-on-surface">تسجيل بلاغ حادث أو إصابة عمل جديدة</span>
<span class="inline-flex items-center px-space-xs py-0.5 rounded-lg bg-surface-container text-on-secondary-container font-label-sm text-label-sm">الاستجابة الصناعية المباشرة</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">يساعد تسجيلك الفوري في الحفاظ على سلامة زملائك وتسريع المعالجة الوقائية والحد من الخسائر الميدانية وفق معايير السلامة المهنية المعتمدة.</p>
</div>
</div>
<div class="flex items-center gap-space-sm w-full md:w-auto justify-end">
<div class="flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-low rounded-lg text-on-surface">
<span class="material-symbols-outlined text-secondary text-[20px]">access_time</span>
<span class="font-label-md text-label-md" id="live-incident-time">توقيت البلاغ الحالي: جاري التحميل...</span>
</div>
</div>
</div>
<!-- شبكة النموذج والأدوات الجانبية -->
<form class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg" id="incident-form" onsubmit="event.preventDefault(); submitIncidentReport();">
<!-- العمود الأساسي لبيانات الحادث -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- القسم الأول: بيانات الحادث الأساسية والموقع -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm bg-surface-container-low -mx-space-lg -mt-space-lg p-space-md rounded-t-xl mb-space-xs">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 bg-primary rounded-full"></span>
<span class="font-headline-sm text-headline-sm text-primary">١. بيانات الحادث الأساسية والبيئة التشغيلية</span>
</div>
<span class="font-label-sm text-label-sm text-outline">حقول إلزامية المراجعة</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md pt-space-xs">
<!-- نوع الحادث -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="incident-type">
<span>تصنيف طبيعة الحادث</span>
<span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all appearance-none cursor-pointer" id="incident-type" required="">
<option disabled="" selected="" value="">حدد نوع الحادث التشغيلي...</option>
<option value="chemical">تسرب مواد لاصقة أو أبخرة الدهانات</option>
<option value="slip">انزلاق وسقوط من مسار أو منصة عمل</option>
<option value="fire">حريق صناعي أو اندلاع تطاير نشارة الخشب أو الشظايا</option>
<option value="electric">تماس كهربائي في ماكينة نشر أو صنفرة</option>
<option value="injury">إصابة بدنية أو إجهاد أثناء المناولة والتشغيل</option>
<option value="mechanical">عطل ميكانيكي حرج وانكسار شفرة منشار أو جزء من ماكينة</option>
<option value="other">أخرى (يتم تفصيلها في الشرح)</option>
</select>
<span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
<!-- موقع الحادث -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="incident-zone">
<span>موقع وقوع الحادث داخل المصنع</span>
<span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all appearance-none cursor-pointer" id="incident-zone" required="">
<option disabled="" selected="" value="">اختر المنطقة أو القسم المعني...</option>
<option value="assembly_b">منطقة تجميع الألواح الرئيسية (ب)</option>
<option value="raw_materials">مخزن الأخشاب الخام والدهانات والمواد اللاصقة</option>
<option value="prod_line_3">خط الإنتاج الثالث - قطاع السحب</option>
<option value="boilers">منطقة تجفيف الأخشاب</option>
<option value="shipping_dock">منطقة تحميل وتفريغ الألواح الخشبية</option>
<option value="maint_workshop">ورشة الصيانة الميكانيكية المركزية</option>
<option value="other_zone">موقع آخر داخل الحرم الصناعي</option>
</select>
<span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
<!-- خانة نصية للموقع الفرعي الدقيق -->
<div class="flex flex-col gap-1.5 md:col-span-2">
<label class="font-label-lg text-label-lg text-on-surface" for="specific-location">
<span>تحديد النقطة المحددة أو رقم الماكينة / العمود (اختياري)</span>
</label>
<div class="relative flex items-center">
<input class="w-full h-10 px-space-md pr-10 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all" id="specific-location" placeholder="مثال: بالقرب من ذراع الرفع الهيدروليكي رقم ٤، العمود الشمالي" type="text"/>
<span class="material-symbols-outlined absolute right-3 text-secondary text-[20px]">pin_drop</span>
</div>
</div>
<!-- التاريخ والوقت -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="incident-date">
<span>تاريخ وقوع الحادث</span>
<span class="text-error">*</span>
</label>
<input class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all" id="incident-date" required="" type="date"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="incident-time">
<span>وقت وقوع الحادث التقريبي</span>
<span class="text-error">*</span>
</label>
<input class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all" id="incident-time" required="" type="time"/>
</div>
</div>
<!-- تقدير مستوى الخطورة -->
<div class="flex flex-col gap-space-xs pt-space-sm">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-1">
<span>مستوى الخطورة التقديري في الميدان</span>
<span class="text-error">*</span>
</span>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-sm pt-1">
<!-- منخفض -->
<label class="cursor-pointer">
<input checked="" class="peer sr-only" name="severity-level" type="radio" value="low"/>
<div class="p-space-md rounded-lg bg-surface-container-low peer-checked:bg-surface-container-lowest peer-checked:shadow-sm transition-all flex items-center gap-space-sm">
<div class="w-4 h-4 rounded-full bg-outline-variant peer-checked:bg-tertiary-container flex items-center justify-center shrink-0">
<span class="w-2 h-2 rounded-full bg-surface-container-lowest"></span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-[#2E8B57]"></span>
<span class="font-title-md text-title-md text-on-surface">منخفض</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">لا توجد إصابات أو أضرار تذكر، الوضع تحت السيطرة</span>
</div>
</div>
</label>
<!-- متوسط -->
<label class="cursor-pointer">
<input class="peer sr-only" name="severity-level" type="radio" value="medium"/>
<div class="p-space-md rounded-lg bg-surface-container-low peer-checked:bg-surface-container-lowest peer-checked:shadow-sm transition-all flex items-center gap-space-sm">
<div class="w-4 h-4 rounded-full bg-outline-variant peer-checked:bg-secondary flex items-center justify-center shrink-0">
<span class="w-2 h-2 rounded-full bg-surface-container-lowest"></span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-[#E5A000]"></span>
<span class="font-title-md text-title-md text-on-surface">متوسط</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">إصابة طفيفة أو توقف جزئي مؤقت للمعدة التشغيلية</span>
</div>
</div>
</label>
<!-- عالي وحرج -->
<label class="cursor-pointer">
<input class="peer sr-only" name="severity-level" type="radio" value="high"/>
<div class="p-space-md rounded-lg bg-surface-container-low peer-checked:bg-surface-container-lowest peer-checked:shadow-sm transition-all flex items-center gap-space-sm">
<div class="w-4 h-4 rounded-full bg-outline-variant peer-checked:bg-error flex items-center justify-center shrink-0">
<span class="w-2 h-2 rounded-full bg-surface-container-lowest"></span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-[#D9534F]"></span>
<span class="font-title-md text-title-md text-on-surface">عالي وحرج</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">إصابة جسدية بليغة، حريق نشط، أو خطر عام على العاملين</span>
</div>
</div>
</label>
</div>
</div>
</div>
<!-- القسم الثاني: تفاصيل ووصف الحادث والأشخاص المتأثرين -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm bg-surface-container-low -mx-space-lg -mt-space-lg p-space-md rounded-t-xl mb-space-xs">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 bg-primary rounded-full"></span>
<span class="font-headline-sm text-headline-sm text-primary">٢. تفاصيل وسيناريو الحادث والمصابين</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">سرد الوقائع الميدانية</span>
</div>
<!-- وصف الحادث -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="incident-description">
<span class="flex items-center gap-1">
<span>سرد ووصف مجريات الحادث بالتفصيل</span>
<span class="text-error">*</span>
</span>
<span class="font-label-sm text-label-sm text-outline">يرجى كتابة ما شاهدته بوضوح</span>
</label>
<textarea class="w-full p-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all leading-relaxed" id="incident-description" placeholder="يرجى كتابة تسلسل الأحداث، ما المعدات التي كانت تعمل؟ ماذا حدث فجأة؟ وكيف تم اكتشاف الخطر لأول مرة؟" required="" rows="4"></textarea>
</div>
<!-- حالة الإصابات البشرية -->
<div class="flex flex-col gap-space-sm p-space-md bg-surface rounded-lg">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-1">
<span>هل نتج عن الحادث إصابات بشرية للعاملين أو الزوار؟</span>
<span class="text-error">*</span>
</span>
<div class="flex items-center gap-space-lg">
<label class="inline-flex items-center gap-2 cursor-pointer">
<input checked="" class="w-4 h-4 text-primary bg-surface focus:ring-0" name="has-casualties" onchange="toggleCasualtyFields(false)" type="radio" value="no"/>
<span class="font-body-md text-body-md text-on-surface">لا توجد إصابات بشرية (أضرار مادية أو وشيكة فقط)</span>
</label>
<label class="inline-flex items-center gap-2 cursor-pointer">
<input class="w-4 h-4 text-error bg-surface focus:ring-0" name="has-casualties" onchange="toggleCasualtyFields(true)" type="radio" value="yes"/>
<span class="font-body-md text-body-md text-error font-semibold">نعم، توجد إصابات عمل مسجلة</span>
</label>
</div>
<!-- تفاصيل المصابين (يظهر تفاعلياً) -->
<div class="hidden flex-col gap-space-sm pt-space-sm bg-surface-container-lowest p-space-md rounded-lg" id="casualty-box">
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface" for="injured-name">اسم المصاب والرقم الوظيفي</label>
<input class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all" id="injured-name" placeholder="مثال: سالم المحمود - ٨٨٤١" type="text"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface" for="injury-nature">طبيعة وموقع الإصابة</label>
<input class="w-full h-10 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:shadow-[0_0_0_2px_rgba(0,101,144,0.3)] transition-all" id="injury-nature" placeholder="مثال: حروق سطحية في الساعد الأيمن، رضة في الكاحل" type="text"/>
</div>
</div>
</div>
</div>
<!-- الإجراءات الأولية المتخذة -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">الإجراءات الأولية الفورية المتخذة في الموقع (حدد كل ما ينطبق):</span>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
<label class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
<input class="w-4 h-4 rounded text-primary focus:ring-0" name="immediate_actions" type="checkbox" value="machine_stop"/>
<span class="font-body-md text-body-md text-on-surface">إيقاف تشغيل الماكينة أو الخط عبر زر الطوارئ</span>
</label>
<label class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
<input class="w-4 h-4 rounded text-primary focus:ring-0" name="immediate_actions" type="checkbox" value="evacuation"/>
<span class="font-body-md text-body-md text-on-surface">إخلاء المنطقة المباشرة وتطويقها بشريط تحذيري</span>
</label>
<label class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
<input class="w-4 h-4 rounded text-primary focus:ring-0" name="immediate_actions" type="checkbox" value="first_aid"/>
<span class="font-body-md text-body-md text-on-surface">تقديم الإسعافات الأولية للمصاب في العيادة</span>
</label>
<label class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
<input class="w-4 h-4 rounded text-primary focus:ring-0" name="immediate_actions" type="checkbox" value="fire_extinguisher"/>
<span class="font-body-md text-body-md text-on-surface">استخدام طفايات الحريق اليدوية ومحاصرة النيران</span>
</label>
<label class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
<input class="w-4 h-4 rounded text-primary focus:ring-0" name="immediate_actions" type="checkbox" value="power_cutoff"/>
<span class="font-body-md text-body-md text-on-surface">فصل القواطع الكهربائية الرئيسية ومصادر الطاقة</span>
</label>
<label class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
<input class="w-4 h-4 rounded text-primary focus:ring-0" name="immediate_actions" type="checkbox" value="control_room_alert"/>
<span class="font-body-md text-body-md text-on-surface">إشعار ضابط السلامة وغرفة التحكم عبر اللاسلكي</span>
</label>
</div>
</div>
</div>
<!-- القسم الثالث: المرفقات والأدلة الميدانية -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm bg-surface-container-low -mx-space-lg -mt-space-lg p-space-md rounded-t-xl mb-space-xs">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 bg-primary rounded-full"></span>
<span class="font-headline-sm text-headline-sm text-primary">٣. توثيق الأدلة الميدانية والصور المرفقة</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">الصور تسرّع تقييم لجنة التحقيق</span>
</div>
<!-- منطقة الرفع الميداني -->
<div class="relative p-space-xl bg-surface-container-low rounded-xl flex flex-col items-center justify-center text-center cursor-pointer hover:bg-surface-container-high transition-colors" id="drop-zone" onclick="document.getElementById('file-input').click()">
<input accept="image/*" class="hidden" id="file-input" multiple="" onchange="handleFiles(this.files)" type="file"/>
<div class="w-14 h-14 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed mb-space-sm">
<span class="material-symbols-outlined text-[32px]">add_a_photo</span>
</div>
<span class="font-title-md text-title-md text-on-surface mb-1">اضغط هنا لاستعراض الصور أو اسحب الملفات إلى هذا النطاق</span>
<p class="font-body-sm text-body-sm text-outline max-w-md">يمكنك رفع حتى ٥ صور للحادث (صيغ الملفات المقبولة: صور عالية الوضوح لآثار الحادث أو الأجزاء المتضررة - الحد الأقصى ١٠ ميجابايت للملف)</p>
</div>
<!-- قائمة المعاينة المصغرة -->
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-space-sm pt-space-xs" id="preview-list">
<div class="relative group rounded-lg overflow-hidden bg-surface-container aspect-video flex flex-col items-center justify-center text-center p-2">
<img class="w-full h-full object-cover rounded" data-alt="Close up view of industrial factory floor machine emergency stop red button activated with slight oil spill nearby, high clarity photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAmKAEZUDsaeVaT7WTCc3ofU6f0ZcdGD9Aygq3lzj5Ui02b-x85WVhSl-Oei-dVS1oeJpunaEJ0999C7LFCbB1A0qv2n2gDgojcT0xXLKeyeI7viVucbKFk4JyHOILZgsn-wBzo1SHTeYafDKbVg79Lguq0zsv3Ywp2lOs4hcgrk9d0C_ikoB1ah3lOxYYN-3pnn17Zrw3lmPd3SrD17Tv1lRVY5PopiTbYKvJYnYX"/>
<span class="absolute bottom-1 right-1 font-label-sm text-label-sm bg-primary/80 text-on-primary px-1.5 py-0.5 rounded">صورة تمهيدية</span>
</div>
<div class="relative group rounded-lg overflow-hidden bg-surface-container aspect-video flex flex-col items-center justify-center text-center p-2">
<img class="w-full h-full object-cover rounded" data-alt="Wood factory workshop with panel saw, timber boards, dust extraction and yellow safety hazard markers" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBC-R0HTg2K-pc38R38QlHuQflJwaU5FrTAYVqc8LS54Ku4UwTJmKtW3rR9iMoMCzCEoJXdcMcpsBNXRfMlo9Hl26dWKZowFj29CLsS6_NG2mseX-m0zDgJ8684LIN3xrrJxNTOafgJFS1aeEaBBjMzF4djFHqVc35OaNtC20X5riG6aVKZ8alLZ6oHddgBMG8XgndaFJ5U1B7qGPj_VO6J9-OIe4kO7JciYhlgujv2"/>
<span class="absolute bottom-1 right-1 font-label-sm text-label-sm bg-primary/80 text-on-primary px-1.5 py-0.5 rounded">محيط الموقع</span>
</div>
</div>
</div>
<!-- أزرار الإجراءات السفلية -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[20px]">security</span>
<span class="font-label-sm text-label-sm">يتم إرسال هذا التقرير تلقائيًا إلى مسؤولي السلامة وإدارة المصنع للتدخل الفوري</span>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto">
<button class="w-full sm:w-auto px-space-lg py-2.5 rounded-lg bg-surface-container-high text-on-surface font-title-md text-title-md hover:bg-surface-container-highest transition-colors text-center" onclick="confirmReset()" type="button">
              إلغاء والعودة للرئيسية
            </button>
<button class="w-full sm:w-auto px-space-xl py-2.5 rounded-lg bg-[#183B56] text-on-primary font-title-md text-title-md hover:bg-secondary transition-colors shadow-sm flex items-center justify-center gap-space-xs" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
<span>إرسال بلاغ الحادث والتدخل الفوري</span>
</button>
</div>
</div>
</div>
<!-- العمود الجانبي للمساندة والتوجيه الميداني -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- بطاقة طوارئ الاتصال السريع -->
<div class="bg-error-container text-on-error-container p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[28px] text-error">phone_in_talk</span>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-error-container font-bold">طوارئ المصنع الفورية</span>
<span class="font-label-sm text-label-sm text-on-error-container opacity-90">في حال وجود خطر داهم يهدد الحياة</span>
</div>
</div>
<p class="font-body-sm text-body-sm leading-relaxed text-on-error-container">
            إذا كان الحادث ينطوي على انتشار دخان أو غبار كثيف، انهيار إنشائي، أو إصابة تتطلب نقل فوري، يرجى التوجه لزر إنذار الحريق أو التواصل المباشر مع غرفة العمليات دون انتظار انتهاء النموذج.
          </p>
<div class="flex flex-col gap-2 pt-space-xs">
<a class="flex items-center justify-between p-space-sm bg-surface-container-lowest text-error rounded-lg font-title-md text-title-md shadow-sm hover:bg-surface-container-low transition-colors" href="tel:998">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]">medical_services</span>
<span>الإسعاف الداخلي والعيادة</span>
</span>
<span class="font-bold tracking-wider">تحويلة: ٥٥٥</span>
</a>
<a class="flex items-center justify-between p-space-sm bg-surface-container-lowest text-error rounded-lg font-title-md text-title-md shadow-sm hover:bg-surface-container-low transition-colors" href="tel:999">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]">fire_truck</span>
<span>فريق الإطفاء الصناعي المباشر</span>
</span>
<span class="font-bold tracking-wider">تحويلة: ٩١١</span>
</a>
</div>
</div>
<!-- بروتوكول التصرف بعد الحادث المباشر -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm pb-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">verified_user</span>
<span class="font-title-md text-title-md text-on-surface font-bold">بروتوكول التصرف الأولي (أيزو ٤٥٠٠١)</span>
</div>
<ul class="flex flex-col gap-space-sm">
<li class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
<span class="w-6 h-6 rounded bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md shrink-0">١</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">تأمين موقع الحدث أولاً</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">لا تعرض نفسك أو الآخرين للخطر في سبيل فحص المعدة.</span>
</div>
</li>
<li class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
<span class="w-6 h-6 rounded bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md shrink-0">٢</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">عدم تحريك الأدلة</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">اترك الأجهزة والأدوات في موقعها لتمكين لجنة التحقيق من دراسة الأسباب الجذرية.</span>
</div>
</li>
<li class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
<span class="w-6 h-6 rounded bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md shrink-0">٣</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">توثيق أقوال الشهود</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">اطلب من الزملاء الحاضرين البقاء بالقرب للإدلاء بشهادتهم الفنية.</span>
</div>
</li>
</ul>
</div>
<!-- بطاقة الإحصائيات التشغيلية التوعوية -->
<div class="bg-surface-container-low p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-bold">مؤشر الاستجابة السريعة</span>
<span class="font-label-sm text-label-sm text-secondary bg-surface-container px-2 py-0.5 rounded-full">اليوم</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">متوسط زمن الاستجابة الميداني لفرق التدخل السريع بعد تسجيل البلاغ الإلكتروني:</p>
<div class="flex items-baseline gap-space-xs mt-1">
<span class="font-display-lg text-display-lg text-primary font-bold">٣.٢</span>
<span class="font-title-md text-title-md text-on-surface">دقائق فقط</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden mt-1">
<div class="bg-secondary h-full rounded-full w-[85%]"></div>
</div>
<span class="font-label-sm text-label-sm text-outline mt-1">نسبة التزام الفرق بنطاق الأمان ٩٦٪</span>
</div>
</div>
</form>
</div>
<!-- نافذة التأكيد المنبثقة (Modal) عند نجاح الإرسال -->
<div class="fixed inset-0 z-50 flex items-center justify-center bg-primary/60 backdrop-blur-sm hidden p-space-md" id="success-modal">
<div class="bg-surface-container-lowest max-w-md w-full rounded-2xl shadow-xl p-space-xl flex flex-col items-center text-center transform transition-all">
<!-- أيقونة النجاح الخضراء المعتمدة -->
<div class="w-20 h-20 rounded-full bg-[#2E8B57]/15 text-[#2E8B57] flex items-center justify-center mb-space-md animate-bounce">
<span class="material-symbols-outlined text-[44px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<span class="font-headline-md text-headline-md text-on-surface font-bold mb-1">تم تسجيل البلاغ بنجاح تام</span>
<!-- رقم البلاغ البارز -->
<div class="my-space-md p-space-sm px-space-lg bg-surface-container-low rounded-xl flex items-center gap-space-sm">
<span class="font-label-md text-label-md text-on-surface-variant">رقم البلاغ الرسمي:</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold tracking-wider" id="report-code">ح-٢٠٢٤-٠٩٠</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-lg leading-relaxed">
        تم إخطار ضباط السلامة الصناعية المناوبين في وحدة الإنتاج الرابعة، وجاري توجيه فريق الدعم والإسعاف إلى الموقع المحدد فوراً.
      </p>
<div class="flex flex-col sm:flex-row gap-space-sm w-full">
<button class="flex-1 py-2.5 px-space-md rounded-lg bg-[#2E8B57] text-on-primary font-title-md text-title-md hover:opacity-90 transition-opacity" onclick="window.location.reload();" type="button">
          عرض تفاصيل البلاغ
        </button>
<button class="flex-1 py-2.5 px-space-md rounded-lg bg-surface-container-high text-on-surface font-title-md text-title-md hover:bg-surface-container-highest transition-colors" onclick="closeModalAndRedirect();" type="button">
          العودة للرئيسية
        </button>
</div>
</div>
</div>
<script>
    // تحديث التوقيت التلقائي
    function updateClock() {
      const now = new Date();
      const options = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
      const clockElement = document.getElementById('live-incident-time');
      if (clockElement) {
        clockElement.textContent = 'توقيت البلاغ الحالي: ' + now.toLocaleTimeString('ar-SA', options);
      }
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ضبط القيمة التلقائية للتاريخ والوقت
    const today = new Date();
    const dateInput = document.getElementById('incident-date');
    const timeInput = document.getElementById('incident-time');
    if (dateInput) {
      dateInput.value = today.toISOString().split('T')[0];
    }
    if (timeInput) {
      const hours = String(today.getHours()).padStart(2, '0');
      const minutes = String(today.getMinutes()).padStart(2, '0');
      timeInput.value = hours + ':' + minutes;
    }

    // إظهار أو إخفاء حقول المصابين
    function toggleCasualtyFields(show) {
      const box = document.getElementById('casualty-box');
      if (show) {
        box.classList.remove('hidden');
        box.classList.add('flex');
      } else {
        box.classList.add('hidden');
        box.classList.remove('flex');
      }
    }

    // إرسال النموذج وظهور النافذة التأكيدية
    function submitIncidentReport() {
      const modal = document.getElementById('success-modal');
      if (modal) {
        modal.classList.remove('hidden');
      }
    }

    function closeModalAndRedirect() {
      const modal = document.getElementById('success-modal');
      if (modal) {
        modal.classList.add('hidden');
      }
      window.location.hash = '#dashboard-worker';
    }

    function confirmReset() {
      if (confirm('هل أنت متأكد من إلغاء تعبئة البلاغ والعودة إلى الشاشة الرئيسية؟')) {
        window.location.hash = '#dashboard-worker';
      }
    }

    // معالجة اختيار الملفات وإضافتها بصرياً
    function handleFiles(files) {
      if (!files || files.length === 0) return;
      const previewList = document.getElementById('preview-list');
      
      for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const card = document.createElement('div');
        card.className = 'relative group rounded-lg overflow-hidden bg-surface-container aspect-video flex flex-col items-center justify-center p-2 animate-fadeIn';
        card.innerHTML = `
          <div class="flex flex-col items-center gap-1 text-on-surface">
            <span class="material-symbols-outlined text-secondary text-[24px]">image</span>
            <span class="font-label-sm text-label-sm text-center truncate max-w-[100px]">${file.name}</span>
          </div>
          <span class="absolute bottom-1 right-1 font-label-sm text-label-sm bg-tertiary-container text-on-tertiary-container px-1 py-0.5 rounded">مرفق جاهز</span>
        `;
        previewList.appendChild(card);
      }
    }
  </script>
</div></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>