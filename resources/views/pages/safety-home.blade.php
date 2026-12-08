<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary":"#00253d","on-secondary-container":"#00587f","secondary-container":"#88ceff","inverse-on-surface":"#e7f2ff","primary-fixed-dim":"#a9caeb","background":"#f7f9ff","inverse-surface":"#213241","tertiary-fixed":"#9af6b8","error-container":"#ffdad6","on-secondary-fixed":"#001e2f","tertiary-fixed-dim":"#7ed99e","surface-container-lowest":"#ffffff","on-secondary-fixed-variant":"#004c6e","on-background":"#0b1d2b","error":"#ba1a1a","surface-container-low":"#ecf4ff","on-error-container":"#93000a","surface-container-high":"#d8eafe","on-tertiary":"#ffffff","on-tertiary-container":"#59b47c","surface-variant":"#d2e4f8","on-surface":"#0b1d2b","surface-bright":"#f7f9ff","outline-variant":"#c2c7ce","on-secondary":"#ffffff","tertiary-container":"#004223","secondary-fixed":"#c8e6ff","outline":"#73777e","primary-container":"#183b56","surface-tint":"#41617e","on-error":"#ffffff","on-primary-fixed":"#001d32","secondary-fixed-dim":"#88ceff","on-tertiary-fixed-variant":"#00522d","secondary":"#006590","on-primary":"#ffffff","on-surface-variant":"#42474d","surface-container-highest":"#d2e4f8","surface-container":"#e2efff","primary-fixed":"#cde5ff","on-primary-container":"#85a5c5","inverse-primary":"#a9caeb","surface-dim":"#cadcef","on-primary-fixed-variant":"#284a65","tertiary":"#002a14","surface":"#f7f9ff","on-tertiary-fixed":"#00210f"},"borderRadius":{"DEFAULT":"0.125rem","lg":"0.25rem","xl":"0.5rem","full":"0.75rem"},"spacing":{"space-xs":"0.25rem","gutter":"1.5rem","space-md":"1rem","margin":"2rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xl":"2.5rem"},"fontFamily":{"headline-lg":["Cairo"],"title-md":["Cairo"],"display-lg":["Cairo"],"body-sm":["Cairo"],"label-sm":["Cairo"],"label-md":["Cairo"],"body-lg":["Cairo"],"label-lg":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"headline-sm":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"headline-lg":["28px",{"lineHeight":"38px","fontWeight":"700"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"display-lg":["36px",{"lineHeight":"48px","fontWeight":"700"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","fontWeight":"500"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"body-lg":["16px",{"lineHeight":"26px","fontWeight":"400"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"body-md":["14px",{"lineHeight":"22px","fontWeight":"400"}],"display-lg-mobile":["28px",{"lineHeight":"38px","fontWeight":"700"}],"headline-sm":["18px",{"lineHeight":"26px","fontWeight":"600"}],"headline-md":["22px",{"lineHeight":"32px","fontWeight":"600"}]}}}}</script></head><body class="bg-surface font-body-md text-on-surface"><aside class="fixed right-0 top-0 h-full w-64 bg-surface-container-lowest z-50 flex flex-col shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 px-gutter flex items-center gap-space-sm bg-surface-container-lowest"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-white text-[20px]">health_and_safety</span></div><div class="flex flex-col"><span class="font-label-lg text-label-lg text-primary leading-tight">منصة السلامة</span><span class="font-label-sm text-label-sm text-on-surface-variant leading-tight">الصحة والبيئة المهنية</span></div></div><div class="px-space-md py-space-sm"><span class="font-label-sm text-label-sm text-outline px-space-sm uppercase tracking-wider">التنقل السريع</span></div><nav class="flex-1 px-space-sm space-y-space-xs" data-active-classes="bg-surface-container text-primary font-bold"><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-all bg-surface-container text-primary font-bold" data-path="dashboard" href="{{ route('safety-home') }}"><span class="material-symbols-outlined text-[20px]">home</span><span class="font-body-md text-body-md">الرئيسية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="new-report" href="{{ route('incident-report') }}"><span class="material-symbols-outlined text-[20px]">add_circle</span><span class="font-body-md text-body-md">تسجيل بلاغ جديد</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="reports-history" href="{{ route('incident-register') }}"><span class="material-symbols-outlined text-[20px]">assignment</span><span class="font-body-md text-body-md">سجل البلاغات</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" data-path="admin-control" href="{{ route('safety-admin-dashboard') }}"><span class="material-symbols-outlined text-[20px]">admin_panel_settings</span><span class="font-body-md text-body-md">لوحة تحكم المسؤول</span></a></nav><div class="p-space-md bg-surface-container-lowest"><div class="bg-surface-container-low rounded-lg p-space-sm flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[20px]">verified_user</span><div class="flex flex-col"><span class="font-label-sm text-label-sm text-primary">الامتثال القياسي</span><span class="font-body-sm text-body-sm text-on-surface-variant">ISO 45001:2018</span></div></div></div></aside><div class="pr-64"><header class="fixed top-0 right-64 left-0 h-16 bg-surface-container-lowest/95 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-gutter flex items-center justify-between"><div class="flex items-center gap-space-md"><span class="font-headline-sm text-headline-sm text-primary">منظومة السلامة الميدانية</span></div><div class="flex items-center gap-space-lg"><button class="relative p-space-xs text-on-surface-variant hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1 left-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="flex flex-col items-start text-right"><span class="font-label-md text-label-md text-on-surface leading-tight">{{ auth()->user()?->full_name ?? 'م. أحمد حسن' }}</span><span class="font-label-sm text-label-sm text-secondary leading-tight">{{ auth()->user()?->display_title ?? 'مسؤول السلامة (مشرف)' }}</span></div></div></div></div></header><main class="relative pt-16 w-full px-gutter py-space-lg bg-surface"><div class="flex flex-col w-full space-y-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold shadow-sm">
<span class="material-symbols-outlined text-[30px]">engineering</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-headline-md text-headline-md text-primary">مرحباً بك، {{ auth()->user()?->full_name ?? 'م. أحمد حسن' }}</span>
<span class="w-2 h-2 rounded-full bg-tertiary-fixed-dim"></span>
</div>
<span class="font-body-md text-body-md text-on-surface-variant">{{ auth()->user()?->display_title ?? 'مسؤول السلامة' }} — نوبة العمل الصباحية</span>
</div>
</div>
<div class="flex items-center">
<button class="w-full md:w-auto inline-flex items-center justify-center gap-space-sm px-space-lg py-space-sm bg-primary text-on-primary rounded-lg shadow-sm hover:bg-primary-container transition-all active:scale-95" onclick="document.getElementById('report-modal').classList.remove('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span class="font-label-lg text-label-lg">تسجيل بلاغ جديد</span>
</button>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-md flex items-center gap-space-md shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[24px]">verified</span>
</div>
<div class="flex-1 flex flex-col md:flex-row md:items-center md:justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-primary">تذكير بإجراءات السلامة المهنية الميدانية</span>
<span class="font-body-md text-body-md text-on-surface-variant">يرجى الالتزام التام بارتداء خوذة الأمان وحذاء السلامة في صالة الإنتاج وخطوط النشر والتقطيع.</span>
</div>
<span class="font-label-sm text-label-sm px-space-sm py-0.5 bg-surface-container-highest text-primary rounded-full self-start md:self-auto">إرشادات اليوم</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface-variant">إجمالي بلاغاتي</span>
<span class="font-display-lg text-display-lg text-primary mt-space-xs">3</span>
<span class="font-label-sm text-label-sm text-secondary mt-1">كافة الحالات المرفوعة</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">folder_shared</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface-variant">قيد المتابعة</span>
<span class="font-display-lg text-display-lg text-secondary mt-space-xs">1</span>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-1">جاري المعاينة الميدانية</span>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[26px]">pending_actions</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface-variant">تم التعامل معها</span>
<span class="font-display-lg text-display-lg text-tertiary-container mt-space-xs">2</span>
<span class="font-label-sm text-label-sm text-on-tertiary-container mt-1">تم التحقق والإغلاق</span>
</div>
<div class="w-12 h-12 rounded-xl bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
<span class="material-symbols-outlined text-[26px]">task_alt</span>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl shadow-sm flex flex-col overflow-hidden">
<div class="p-space-lg flex items-center justify-between bg-surface-container-lowest">
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary">آخر البلاغات المسجلة</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">متابعة فورية ومباشرة لحالة البلاغات الشخصية الأخيرة</span>
</div>
<span class="font-label-md text-label-md px-space-sm py-1 bg-surface-container text-primary rounded-lg">3 بلاغات</span>
</div>
<div class="w-full overflow-x-auto">
<table class="w-full text-right">
<thead>
<tr class="bg-surface-container-low text-primary font-label-md text-label-md">
<th class="py-space-sm px-space-lg">رقم البلاغ</th>
<th class="py-space-sm px-space-lg">نوع البلاغ</th>
<th class="py-space-sm px-space-lg">الموقع الميداني</th>
<th class="py-space-sm px-space-lg">تاريخ التسجيل</th>
<th class="py-space-sm px-space-lg">الحالة</th>
<th class="py-space-sm px-space-lg text-left">التفاصيل</th>
</tr>
</thead>
<tbody class="divide-y-0">
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="py-space-md px-space-lg font-label-lg text-primary">ح-2024-104</td>
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-secondary">water_drop</span>
<span class="font-body-md text-body-md text-on-surface">تسرب زيت هيدروليكي</span>
</div>
</td>
<td class="py-space-md px-space-lg font-body-md text-body-md text-on-surface-variant">صالة الإنتاج الرئيسية - ممر 4</td>
<td class="py-space-md px-space-lg font-body-sm text-body-sm text-on-surface-variant">اليوم، 09:30 ص</td>
<td class="py-space-md px-space-lg">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                قيد المتابعة
              </span>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="text-secondary hover:text-primary transition-colors p-1" onclick="openDetailsModal('ح-2024-104', 'تسرب زيت هيدروليكي', 'صالة الإنتاج الرئيسية - ممر 4', 'قيد المتابعة')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</td>
</tr>
<tr class="bg-surface-container-lowest hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-lg font-label-lg text-primary">ح-2024-098</td>
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-tertiary-container">power_off</span>
<span class="font-body-md text-body-md text-on-surface">عطل في زر الطوارئ</span>
</div>
</td>
<td class="py-space-md px-space-lg font-body-md text-body-md text-on-surface-variant">وحدة تجميع الألواح وتجهيزها</td>
<td class="py-space-md px-space-lg font-body-sm text-body-sm text-on-surface-variant">أمس، 02:15 م</td>
<td class="py-space-md px-space-lg">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span>
                تم الإغلاق
              </span>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="text-secondary hover:text-primary transition-colors p-1" onclick="openDetailsModal('ح-2024-098', 'عطل في زر الطوارئ', 'وحدة تجميع الألواح وتجهيزها', 'تم الإغلاق')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</td>
</tr>
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="py-space-md px-space-lg font-label-lg text-primary">ح-2024-079</td>
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-tertiary-container">lightbulb</span>
<span class="font-body-md text-body-md text-on-surface">ضعف إضاءة الممر</span>
</div>
</td>
<td class="py-space-md px-space-lg font-body-md text-body-md text-on-surface-variant">ممر المستودع الخلفي</td>
<td class="py-space-md px-space-lg font-body-sm text-body-sm text-on-surface-variant">12 أكتوبر 2024</td>
<td class="py-space-md px-space-lg">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span>
                تم الإغلاق
              </span>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="text-secondary hover:text-primary transition-colors p-1" onclick="openDetailsModal('ح-2024-079', 'ضعف إضاءة الممر', 'ممر المستودع الخلفي', 'تم الإغلاق')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-space-md bg-inverse-surface/40 backdrop-blur-sm" id="report-modal">
<div class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-lg shadow-xl flex flex-col space-y-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px]">add_alert</span>
<span class="font-headline-sm text-headline-sm text-primary">تسجيل بلاغ سلامة جديد</span>
</div>
<button class="p-1 text-on-surface-variant hover:text-on-surface" onclick="document.getElementById('report-modal').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<form class="space-y-space-md" id="new-report-form" onsubmit="handleFormSubmit(event)">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-primary">نوع البلاغ الميداني</label>
<select class="w-full h-10 px-space-sm bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container" required="">
<option value="">اختر نوع الخطر أو الملاحظة...</option>
<option value="leak">تسرب سوائل أو زيوت</option>
<option value="electric">خطر كهربائي أو أسلاك مكشوفة</option>
<option value="machine">عطل ميكانيكي أو زر طوارئ</option>
<option value="hazard">عوائق في مسارات الحركة والإخلاء</option>
<option value="other">أخرى</option>
</select>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-primary">الموقع في المصنع</label>
<input class="w-full h-10 px-space-sm bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container" placeholder="مثال: منطقة النشر والتقطيع أ - بجوار آلة الضغط" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-primary">وصف مبسط للخطر</label>
<textarea class="w-full p-space-sm bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container resize-none" placeholder="يرجى كتابة وصف سريع ومباشر لتسهيل الوصول للموقع والمعالجة..." required="" rows="3"></textarea>
</div>
<div class="pt-space-xs flex items-center justify-end gap-space-sm">
<button class="px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg" onclick="document.getElementById('report-modal').classList.add('hidden')" type="button">
            إلغاء
          </button>
<button class="px-space-lg py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container" type="submit">
            تأكيد وإرسال البلاغ
          </button>
</div>
</form>
</div>
</div>
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-space-md bg-inverse-surface/40 backdrop-blur-sm" id="details-modal">
<div class="bg-surface-container-lowest rounded-xl max-w-md w-full p-space-lg shadow-xl flex flex-col space-y-space-md">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-primary">تفاصيل البلاغ</span>
<button class="p-1 text-on-surface-variant hover:text-on-surface" onclick="document.getElementById('details-modal').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<div class="space-y-space-sm bg-surface-container-low p-space-md rounded-lg">
<div class="flex justify-between items-center">
<span class="font-label-md text-label-md text-on-surface-variant">رقم البلاغ:</span>
<span class="font-headline-sm text-headline-sm text-primary" id="modal-report-id">ح-2024-104</span>
</div>
<div class="flex justify-between items-center">
<span class="font-label-md text-label-md text-on-surface-variant">نوع البلاغ:</span>
<span class="font-label-lg text-label-lg text-on-surface" id="modal-report-type">تسرب زيت هيدروليكي</span>
</div>
<div class="flex justify-between items-center">
<span class="font-label-md text-label-md text-on-surface-variant">الموقع:</span>
<span class="font-body-md text-body-md text-on-surface" id="modal-report-loc">صالة الإنتاج الرئيسية</span>
</div>
<div class="flex justify-between items-center">
<span class="font-label-md text-label-md text-on-surface-variant">الحالة الحالية:</span>
<span class="font-label-sm text-label-sm px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed" id="modal-report-status">قيد المتابعة</span>
</div>
</div>
<div class="flex justify-end pt-space-xs">
<button class="w-full py-space-sm bg-primary text-on-primary rounded-lg font-label-lg text-label-lg" onclick="document.getElementById('details-modal').classList.add('hidden')" type="button">
          إغلاق النافذة
        </button>
</div>
</div>
</div>
<script>
    function openDetailsModal(id, type, location, status) {
      document.getElementById('modal-report-id').textContent = id;
      document.getElementById('modal-report-type').textContent = type;
      document.getElementById('modal-report-loc').textContent = location;
      document.getElementById('modal-report-status').textContent = status;
      document.getElementById('details-modal').classList.remove('hidden');
    }

    function handleFormSubmit(event) {
      event.preventDefault();
      document.getElementById('report-modal').classList.add('hidden');
      alert('تم إرسال البلاغ بنجاح إلى مشرف السلامة.');
    }
  </script>
</div></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>