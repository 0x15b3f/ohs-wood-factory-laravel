<!DOCTYPE html>

<html dir="rtl" lang="ar">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="web_dashboard" name="shell-type" />
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <style>
    @layer base {

      html,
      body {
        margin: 0;
        padding: 0;
      }

      body {
        overscroll-behavior: none;
      }

      main>:first-child {
        margin-top: 0 !important;
      }

      main>:last-child {
        margin-bottom: 0 !important;
      }
    }

    ::-webkit-scrollbar {
      display: none;
    }
  </style>
  <script src="https://cdn.tailwindcss.com"></script>
  <script
    id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-secondary-fixed": "#001e2f", "outline-variant": "#c2c7ce", "background": "#f7f9ff", "surface-tint": "#41617e", "inverse-surface": "#213241", "outline": "#73777e", "inverse-on-surface": "#e7f2ff", "on-secondary-fixed-variant": "#004c6e", "secondary-fixed-dim": "#88ceff", "surface-container": "#e2efff", "secondary-fixed": "#c8e6ff", "on-error": "#ffffff", "secondary": "#006590", "on-primary": "#ffffff", "on-error-container": "#93000a", "on-primary-fixed-variant": "#284a65", "on-tertiary-fixed": "#00210f", "on-secondary-container": "#00587f", "on-tertiary-fixed-variant": "#00522d", "error-container": "#ffdad6", "surface-container-low": "#ecf4ff", "on-secondary": "#ffffff", "surface-dim": "#cadcef", "surface-container-lowest": "#ffffff", "secondary-container": "#88ceff", "on-tertiary-container": "#59b47c", "on-primary-fixed": "#001d32", "on-surface": "#0b1d2b", "surface-variant": "#d2e4f8", "inverse-primary": "#a9caeb", "primary-container": "#183b56", "on-primary-container": "#85a5c5", "on-background": "#0b1d2b", "primary-fixed": "#cde5ff", "surface-container-high": "#d8eafe", "on-tertiary": "#ffffff", "surface": "#f7f9ff", "surface-bright": "#f7f9ff", "surface-container-highest": "#d2e4f8", "tertiary-fixed-dim": "#7ed99e", "primary-fixed-dim": "#a9caeb", "primary": "#00253d", "tertiary": "#002a14", "error": "#ba1a1a", "tertiary-fixed": "#9af6b8", "tertiary-container": "#004223", "on-surface-variant": "#42474d" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "gutter": "1.5rem", "space-xl": "2.5rem", "space-xs": "0.25rem", "space-lg": "1.5rem", "space-md": "1rem", "margin": "2rem", "space-sm": "0.5rem" }, "fontFamily": { "body-lg": ["Cairo"], "title-md": ["Cairo"], "display-lg-mobile": ["Cairo"], "label-sm": ["Cairo"], "label-lg": ["Cairo"], "body-md": ["Cairo"], "headline-sm": ["Cairo"], "label-md": ["Cairo"], "body-sm": ["Cairo"], "headline-md": ["Cairo"], "display-lg": ["Cairo"], "headline-lg": ["Cairo"] }, "fontSize": { "body-lg": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "display-lg-mobile": ["28px", { "lineHeight": "38px", "fontWeight": "700" }], "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }], "label-md": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }], "headline-md": ["22px", { "lineHeight": "32px", "fontWeight": "600" }], "display-lg": ["36px", { "lineHeight": "48px", "fontWeight": "700" }], "headline-lg": ["28px", { "lineHeight": "38px", "fontWeight": "700" }] } } } };</script>
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface">
  <aside
    class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between">
    <div class="flex flex-col">
      <div class="h-16 px-space-lg flex items-center gap-space-sm bg-primary-container text-on-primary"><span
          class="material-symbols-outlined text-[28px] text-secondary-fixed-dim">shield</span>
        <div class="flex flex-col"><span class="font-title-md text-title-md leading-none text-on-primary">منصة السلامة
            المهنية</span><span class="font-label-sm text-label-sm text-on-primary-container">بوابة العامل</span></div>
      </div>
      <div class="p-space-md">
        <div class="bg-surface-container-low p-space-sm rounded-lg flex items-center gap-space-sm"><span
            class="material-symbols-outlined text-secondary text-[22px]">factory</span>
          <div class="flex flex-col overflow-hidden"><span
              class="font-label-sm text-label-sm text-on-surface-variant">المنشأة الحالية</span><span
              class="font-label-lg text-label-lg text-on-surface truncate">مصنع الأخشاب</span></div>
        </div>
      </div>
      <nav class="flex flex-col gap-space-xs px-space-md"
        data-active-classes="bg-primary text-on-primary font-title-md"><a aria-current="page"
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary text-on-primary font-title-md"
          data-path="dashboard-worker" href="{{ route('worker-home') }}"><span
            class="material-symbols-outlined text-[20px]">grid_view</span><span>الرئيسية</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="incident-report" href="{{ route('worker-incident-form') }}"><span
            class="material-symbols-outlined text-[20px]">add_alert</span><span>تسجيل بلاغ حادث جديد</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="my-reports" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment</span><span>سجل
            بلاغاتي السابقة</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="safety-guidelines" href="{{ route('worker-records-guidelines') }}"><span
            class="material-symbols-outlined text-[20px]">menu_book</span><span>إرشادات وقواعد السلامة
            الصناعية</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="safety-announcements" href="{{ route('admin-dashboard-alerts') }}"><span
            class="material-symbols-outlined text-[20px]">campaign</span><span>تنبيهات السلامة العامة</span></a></nav>
    </div>
    <div class="p-space-md bg-surface-container-low m-space-md rounded-lg">
      <div class="flex items-center gap-space-sm"><span
          class="material-symbols-outlined text-secondary text-[20px]">support_agent</span>
        <div class="flex flex-col"><span class="font-label-lg text-label-lg text-on-surface">غرفة التحكم
            المركزية</span><span class="font-label-sm text-label-sm text-on-surface-variant">متاحة على مدار الساعة
            للطوارئ</span></div>
      </div>
    </div>
  </aside>
  <div class="pr-72">
    <header
      class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-space-lg flex items-center justify-between">
      <div class="flex items-center gap-space-md">
        <div class="flex items-center gap-space-xs text-on-surface-variant"><span
            class="material-symbols-outlined text-[20px] text-secondary">location_on</span><span
            class="font-label-lg text-label-lg text-on-surface">ورشة التقطيع والتجهيز - خط نشر الألواح</span></div>
      </div>
      <div class="flex items-center gap-space-lg"><button
          class="relative p-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors flex items-center justify-center"
          type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span
            class="absolute top-1 left-1 w-2 h-2 rounded-full bg-error"></span></button>
        <div class="flex items-center gap-space-sm pl-space-xs">
          <div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface text-right">{{ auth()->user()?->full_name ?? 'عبد الله الرشيدي' }}</span><span class="font-label-sm text-label-sm text-on-surface-variant text-right">{{ auth()->user()?->display_title ?? 'مشغل خط الإنتاج' }}</span></div>
          <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span
              class="material-symbols-outlined text-on-primary text-[18px]">person</span></div>
        </div>
      </div>
    </header>
    <main class="relative pt-16 bg-surface min-h-screen px-space-lg py-space-lg">
      <div class="flex flex-col w-full gap-space-lg">
        <div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
          <div
            class="absolute -left-12 -top-12 h-48 w-48 rounded-full bg-secondary-fixed/40 blur-2xl pointer-events-none">
          </div>
          <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-space-md">
            <div class="flex flex-col gap-space-xs">
              <div class="flex items-center gap-space-xs">
                <span
                  class="inline-flex items-center gap-1 rounded bg-secondary-container/40 px-2 py-0.5 text-on-secondary-container font-label-md text-label-md">
                  <span class="material-symbols-outlined text-[16px]">schedule</span>
                  <span>الوردية الصباحية (أ) • ٠٧:٠٠ ص - ٠٣:٠٠ م</span>
                </span>
                <span
                  class="inline-flex items-center gap-1 rounded bg-surface-container-high px-2 py-0.5 text-on-surface-variant font-label-md text-label-md">
                  <span class="material-symbols-outlined text-[16px]">precision_manufacturing</span>
                  <span>قسم الصنفرة وتجهيز الألواح - خط الإنتاج ٢</span>
                </span>
              </div>
              <div class="flex items-baseline gap-space-xs mt-1">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">مرحباً بك، {{ auth()->user()?->full_name ?? 'عبد الله الرشيدي' }}
                </h1>
                <span class="font-body-md text-body-md text-on-surface-variant">| الرقم الوظيفي: ٤٨٩٢</span>
              </div>
              <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                أهلاً بك في منصة السلامة الميدانية. سلامتك وسلامة زملائك أولوية قصوى؛ الرجاء الإبلاغ الفوري عن أي مخاطر
                أو حوادث غير آمنة لضمان بيئة عمل محمية وفق المعايير المعتمدة.
              </p>
            </div>
            <div class="flex items-center gap-space-sm shrink-0">
              <a class="inline-flex items-center justify-center gap-space-xs px-space-lg py-2.5 rounded-lg bg-secondary text-on-secondary font-title-md text-title-md shadow-sm hover:bg-on-secondary-container transition-colors"
                data-path="incident-report" href="{{ route('worker-incident-form') }}">
                <span class="material-symbols-outlined text-[20px]"
                  style="font-variation-settings: 'FILL' 1;">add_alert</span>
                <span>تسجيل بلاغ حادث أو إصابة جديد</span>
              </a>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
          <div
            class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
            <div class="absolute right-0 top-0 bottom-0 w-1.5 bg-primary"></div>
            <div class="flex flex-col pr-2">
              <span class="font-label-lg text-label-lg text-on-surface-variant">إجمالي البلاغات المسجلة من قبلك</span>
              <div class="flex items-baseline gap-space-xs mt-1">
                <span class="font-display-lg text-display-lg text-primary tracking-tight">٠٤</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">بلاغات إجمالية</span>
              </div>
              <span class="font-label-sm text-label-sm text-outline mt-1">منذ بداية الربع التشغيلي الحالي</span>
            </div>
            <div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
              <span class="material-symbols-outlined text-[28px]">assignment</span>
            </div>
          </div>
          <div
            class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
            <div class="absolute right-0 top-0 bottom-0 w-1.5 bg-[#E5A000]"></div>
            <div class="flex flex-col pr-2">
              <span class="font-label-lg text-label-lg text-on-surface-variant">بلاغات قيد المراجعة والمعاينة</span>
              <div class="flex items-baseline gap-space-xs mt-1">
                <span class="font-display-lg text-display-lg text-on-surface tracking-tight">٠١</span>
                <span class="font-body-sm text-body-sm text-[#E5A000] font-title-md">إجراء جاري</span>
              </div>
              <span class="font-label-sm text-label-sm text-outline mt-1">بانتظار اعتماد فريق السلامة</span>
            </div>
            <div class="w-12 h-12 rounded-lg bg-amber-50 flex items-center justify-center text-[#E5A000]">
              <span class="material-symbols-outlined text-[28px]">pending_actions</span>
            </div>
          </div>
          <div
            class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
            <div class="absolute right-0 top-0 bottom-0 w-1.5 bg-[#2E8B57]"></div>
            <div class="flex flex-col pr-2">
              <span class="font-label-lg text-label-lg text-on-surface-variant">بلاغات تم التعامل معها وإغلاقها</span>
              <div class="flex items-baseline gap-space-xs mt-1">
                <span class="font-display-lg text-display-lg text-on-surface tracking-tight">٠٣</span>
                <span class="font-body-sm text-body-sm text-[#2E8B57] font-title-md">مكتملة ومؤمنة</span>
              </div>
              <span class="font-label-sm text-label-sm text-outline mt-1">تمت المعالجة الوقائية بنجاح</span>
            </div>
            <div class="w-12 h-12 rounded-lg bg-emerald-50 flex items-center justify-center text-[#2E8B57]">
              <span class="material-symbols-outlined text-[28px]">task_alt</span>
            </div>
          </div>
        </div>
        <div class="flex flex-col gap-space-sm">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-secondary text-[22px]">campaign</span>
              <h2 class="font-headline-sm text-headline-sm text-on-surface">تنبيهات وإرشادات السلامة الميدانية العاجلة
              </h2>
            </div>
            <span class="font-label-sm text-label-sm text-on-surface-variant">مُحدثة لليوم • مصنع الأخشاب</span>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
            <div
              class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between gap-space-sm relative overflow-hidden">
              <div class="absolute top-0 right-0 left-0 h-1 bg-error"></div>
              <div class="flex items-start gap-space-sm">
                <div class="w-9 h-9 rounded bg-error-container/40 flex items-center justify-center text-error shrink-0">
                  <span class="material-symbols-outlined text-[20px]">front_hand</span>
                </div>
                <div class="flex flex-col gap-0.5">
                  <span class="font-title-md text-title-md text-on-surface leading-snug">إلزام ارتداء قفازات مقاومة
                    للقطع والاحتكاك</span>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">
                    أثناء أعمال التوضيب والصيانة اليدوية لخط الإنتاج ٢ نظراً لارتفاع حرارة أجزاء المناشير وأسطح التشغيل
                    بعد الاستخدام.
                  </p>
                </div>
              </div>
              <div class="flex items-center justify-between pt-space-xs">
                <span class="font-label-sm text-label-sm text-outline">تاريخ التنبيه: اليوم ٠٨:١٥ ص</span>
                <span class="font-label-sm text-label-sm text-error bg-error-container/30 px-2 py-0.5 rounded">إلزامي
                  فوري</span>
              </div>
            </div>
            <div
              class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between gap-space-sm relative overflow-hidden">
              <div class="absolute top-0 right-0 left-0 h-1 bg-[#E5A000]"></div>
              <div class="flex items-start gap-space-sm">
                <div class="w-9 h-9 rounded bg-amber-50 flex items-center justify-center text-[#E5A000] shrink-0">
                  <span class="material-symbols-outlined text-[20px]">fire_extinguisher</span>
                </div>
                <div class="flex flex-col gap-0.5">
                  <span class="font-title-md text-title-md text-on-surface leading-snug">فحص طفايات الحريق بالمنطقة
                    الشرقية</span>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">
                    تقوم فرق التفتيش الدورية بفحص كفاءة نظام شفط الغبار الخشبي. يُرجى إخلاء الممرات لتسهيل حركة
                    المفتشين.
                  </p>
                </div>
              </div>
              <div class="flex items-center justify-between pt-space-xs">
                <span class="font-label-sm text-label-sm text-outline">من ٠٩:٠٠ ص إلى ٠١:٠٠ م</span>
                <span class="font-label-sm text-label-sm text-[#E5A000] bg-amber-50 px-2 py-0.5 rounded">إجراء
                  دوري</span>
              </div>
            </div>
            <div
              class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between gap-space-sm relative overflow-hidden">
              <div class="absolute top-0 right-0 left-0 h-1 bg-secondary"></div>
              <div class="flex items-start gap-space-sm">
                <div
                  class="w-9 h-9 rounded bg-surface-container-high flex items-center justify-center text-secondary shrink-0">
                  <span class="material-symbols-outlined text-[20px]">emergency_share</span>
                </div>
                <div class="flex flex-col gap-0.5">
                  <span class="font-title-md text-title-md text-on-surface leading-snug">تحديث خريطة مسار الإخلاء
                    للطوارئ</span>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">
                    تم اعتماد نقطة التجمع رقم (٣) بدلاً من النقطة الشمالية بسبب أعمال تركيب سيور نقل الألواح والخامات
                    الجديدة.
                  </p>
                </div>
              </div>
              <div class="flex items-center justify-between pt-space-xs">
                <span class="font-label-sm text-label-sm text-outline">مخارج الطوارئ ج، د</span>
                <span
                  class="font-label-sm text-label-sm text-secondary bg-surface-container-high px-2 py-0.5 rounded">تعليمات
                  إخلاء</span>
              </div>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
          <div class="lg:col-span-8 flex flex-col gap-space-sm">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-space-xs">
                <span class="material-symbols-outlined text-primary text-[22px]">history_edu</span>
                <h2 class="font-headline-sm text-headline-sm text-on-surface">آخر البلاغات المسجلة من قبلك</h2>
              </div>
              <a class="font-label-lg text-label-lg text-secondary hover:underline flex items-center gap-0.5"
                data-path="my-reports" href="{{ route('worker-records-guidelines') }}">
                <span>عرض السجل الكامل</span>
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
              </a>
            </div>
            <div class="overflow-hidden rounded-xl bg-surface-container-lowest shadow-sm">
              <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                  <thead>
                    <tr class="bg-surface-container-low text-on-surface">
                      <th class="py-3 px-space-md font-title-md text-title-md">رقم البلاغ والوصف</th>
                      <th class="py-3 px-space-md font-title-md text-title-md">تاريخ وتوقيت التسجيل</th>
                      <th class="py-3 px-space-md font-title-md text-title-md">الموقع الميداني</th>
                      <th class="py-3 px-space-md font-title-md text-title-md">درجة الخطورة</th>
                      <th class="py-3 px-space-md font-title-md text-title-md">الحالة التشغيلية</th>
                      <th class="py-3 px-space-md font-title-md text-title-md text-center">الإجراء</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-surface-container-high font-body-md text-body-md">
                    <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                      <td class="py-3.5 px-space-md">
                        <div class="flex flex-col">
                          <span class="font-title-md text-title-md text-primary">ح-٢٠٢٤-٠٨٦</span>
                          <span class="font-body-sm text-body-sm text-on-surface">التواء معصم أثناء الرفع اليدوي
                            لصندوق</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md text-on-surface-variant whitespace-nowrap">
                        <div class="flex flex-col">
                          <span class="font-label-md text-label-md text-on-surface">١٤ أكتوبر ٢٠٢٤</span>
                          <span class="font-label-sm text-label-sm text-outline">١٠:٢٥ صباحاً</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md text-on-surface-variant whitespace-nowrap">
                        <div class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
                          <span class="font-body-sm text-body-sm">خط صنفرة وتجهيز الألواح - المحطة ب</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md whitespace-nowrap">
                        <span
                          class="inline-flex items-center gap-1 rounded px-2 py-0.5 font-label-md text-label-md bg-amber-50 text-[#E5A000]">
                          <span class="w-1.5 h-1.5 rounded-full bg-[#E5A000]"></span>
                          <span>متوسط</span>
                        </span>
                      </td>
                      <td class="py-3.5 px-space-md whitespace-nowrap">
                        <span
                          class="inline-flex items-center gap-1 rounded px-2.5 py-0.5 font-label-md text-label-md bg-surface-container-high text-on-surface-variant">
                          <span class="material-symbols-outlined text-[14px]">hourglass_top</span>
                          <span>قيد المراجعة</span>
                        </span>
                      </td>
                      <td class="py-3.5 px-space-md text-center whitespace-nowrap">
                        <button
                          class="inline-flex items-center gap-1 px-space-sm py-1 rounded bg-surface-container-low text-secondary hover:bg-secondary hover:text-on-secondary transition-colors font-label-md text-label-md"
                          type="button">
                          <span>عرض التفاصيل</span>
                          <span class="material-symbols-outlined text-[14px]">chevron_left</span>
                        </button>
                      </td>
                    </tr>
                    <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                      <td class="py-3.5 px-space-md">
                        <div class="flex flex-col">
                          <span class="font-title-md text-title-md text-primary">ح-٢٠٢٤-٠٧١</span>
                          <span class="font-body-sm text-body-sm text-on-surface">تسرب زيت تشحيم في ممر الصالة
                            الرئيسية</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md text-on-surface-variant whitespace-nowrap">
                        <div class="flex flex-col">
                          <span class="font-label-md text-label-md text-on-surface">٠٢ أكتوبر ٢٠٢٤</span>
                          <span class="font-label-sm text-label-sm text-outline">٠١:٤٠ ظهراً</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md text-on-surface-variant whitespace-nowrap">
                        <div class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
                          <span class="font-body-sm text-body-sm">الممر اللوجستي رقم ٤</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md whitespace-nowrap">
                        <span
                          class="inline-flex items-center gap-1 rounded px-2 py-0.5 font-label-md text-label-md bg-emerald-50 text-[#2E8B57]">
                          <span class="w-1.5 h-1.5 rounded-full bg-[#2E8B57]"></span>
                          <span>منخفض</span>
                        </span>
                      </td>
                      <td class="py-3.5 px-space-md whitespace-nowrap">
                        <span
                          class="inline-flex items-center gap-1 rounded px-2.5 py-0.5 font-label-md text-label-md bg-emerald-50 text-[#2E8B57]">
                          <span class="material-symbols-outlined text-[14px]">check_circle</span>
                          <span>تم التعامل معه</span>
                        </span>
                      </td>
                      <td class="py-3.5 px-space-md text-center whitespace-nowrap">
                        <button
                          class="inline-flex items-center gap-1 px-space-sm py-1 rounded bg-surface-container-low text-secondary hover:bg-secondary hover:text-on-secondary transition-colors font-label-md text-label-md"
                          type="button">
                          <span>عرض التفاصيل</span>
                          <span class="material-symbols-outlined text-[14px]">chevron_left</span>
                        </button>
                      </td>
                    </tr>
                    <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                      <td class="py-3.5 px-space-md">
                        <div class="flex flex-col">
                          <span class="font-title-md text-title-md text-primary">ح-٢٠٢٤-٠٦٥</span>
                          <span class="font-body-sm text-body-sm text-on-surface">تلف غطاء مفتاح إيقاف الطوارئ
                            الكهربائي</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md text-on-surface-variant whitespace-nowrap">
                        <div class="flex flex-col">
                          <span class="font-label-md text-label-md text-on-surface">٢١ سبتمبر ٢٠٢٤</span>
                          <span class="font-label-sm text-label-sm text-outline">٠٩:١٠ صباحاً</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md text-on-surface-variant whitespace-nowrap">
                        <div class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
                          <span class="font-body-sm text-body-sm">لوحة التحكم التوليدية ٠١</span>
                        </div>
                      </td>
                      <td class="py-3.5 px-space-md whitespace-nowrap">
                        <span
                          class="inline-flex items-center gap-1 rounded px-2 py-0.5 font-label-md text-label-md bg-amber-50 text-[#E5A000]">
                          <span class="w-1.5 h-1.5 rounded-full bg-[#E5A000]"></span>
                          <span>متوسط</span>
                        </span>
                      </td>
                      <td class="py-3.5 px-space-md whitespace-nowrap">
                        <span
                          class="inline-flex items-center gap-1 rounded px-2.5 py-0.5 font-label-md text-label-md bg-emerald-50 text-[#2E8B57]">
                          <span class="material-symbols-outlined text-[14px]">check_circle</span>
                          <span>تم التعامل معه</span>
                        </span>
                      </td>
                      <td class="py-3.5 px-space-md text-center whitespace-nowrap">
                        <button
                          class="inline-flex items-center gap-1 px-space-sm py-1 rounded bg-surface-container-low text-secondary hover:bg-secondary hover:text-on-secondary transition-colors font-label-md text-label-md"
                          type="button">
                          <span>عرض التفاصيل</span>
                          <span class="material-symbols-outlined text-[14px]">chevron_left</span>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
              <div class="flex items-center gap-space-sm">
                <div
                  class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
                  <span class="material-symbols-outlined text-[24px]">verified_user</span>
                </div>
                <div class="flex flex-col">
                  <span class="font-title-md text-title-md text-on-surface">إقرار الجاهزية والامتثال الفردي لليوم</span>
                  <span class="font-body-sm text-body-sm text-on-surface-variant">تم التحقق من ارتداء الخوذة، الحذاء
                    الواقي، وسترة الرؤية العالية قبل بدء الوردية.</span>
                </div>
              </div>
              <span
                class="inline-flex items-center gap-1 text-[#2E8B57] bg-emerald-50 px-3 py-1 rounded-full font-label-md text-label-md">
                <span class="material-symbols-outlined text-[16px]">check</span>
                <span>تم الإقرار ٠٧:٠٥ ص</span>
              </span>
            </div>
          </div>
          <div class="lg:col-span-4 flex flex-col gap-space-md">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-secondary text-[22px]">health_and_safety</span>
              <h2 class="font-headline-sm text-headline-sm text-on-surface">إرشادات وأدوات السلامة السريعة</h2>
            </div>
            <div class="flex flex-col gap-space-sm">
              <a class="group rounded-xl bg-surface-container-lowest p-space-md shadow-sm hover:shadow-md transition-all flex items-start gap-space-sm"
                data-path="safety-guidelines" href="{{ route('worker-records-guidelines') }}">
                <div
                  class="w-11 h-11 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                  <span class="material-symbols-outlined text-[24px]">security</span>
                </div>
                <div class="flex flex-col flex-1">
                  <div class="flex items-center justify-between">
                    <span
                      class="font-title-md text-title-md text-on-surface group-hover:text-secondary transition-colors">مهمات
                      الوقاية الشخصية</span>
                    <span
                      class="material-symbols-outlined text-[18px] text-outline group-hover:text-secondary">arrow_back</span>
                  </div>
                  <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                    الدليل المصور للمعدات الوقائية الإلزامية لكل خط إنتاج ومواصفات التبديل الدوري.
                  </p>
                </div>
              </a>
              <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center gap-space-xs">
                  <div
                    class="w-9 h-9 rounded-lg bg-error-container/50 text-error flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">phone_in_talk</span>
                  </div>
                  <span class="font-title-md text-title-md text-on-surface">أرقام طوارئ السلامة الميدانية</span>
                </div>
                <div class="flex flex-col gap-2 pt-1 font-body-sm text-body-sm">
                  <div class="flex items-center justify-between p-2 rounded bg-surface-container-low">
                    <span class="text-on-surface">غرفة التحكم والعمليات</span>
                    <span class="font-label-lg text-label-lg text-primary font-bold">تحويلة ٤٤٤</span>
                  </div>
                  <div class="flex items-center justify-between p-2 rounded bg-surface-container-low">
                    <span class="text-on-surface">فريق الإسعاف والتمريض الميداني</span>
                    <span class="font-label-lg text-label-lg text-primary font-bold">تحويلة ٩١١</span>
                  </div>
                  <div class="flex items-center justify-between p-2 rounded bg-surface-container-low">
                    <span class="text-on-surface">مشرف السلامة المناوب (م. محمود)</span>
                    <span class="font-label-lg text-label-lg text-secondary font-bold">٠٥٠-٨٨٢١٠٤</span>
                  </div>
                </div>
              </div>
              <a class="group rounded-xl bg-surface-container-lowest p-space-md shadow-sm hover:shadow-md transition-all flex items-start gap-space-sm"
                data-path="safety-guidelines" href="{{ route('worker-records-guidelines') }}">
                <div
                  class="w-11 h-11 rounded-lg bg-surface-container-high text-secondary flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                  <span class="material-symbols-outlined text-[24px]">menu_book</span>
                </div>
                <div class="flex flex-col flex-1">
                  <div class="flex items-center justify-between">
                    <span
                      class="font-title-md text-title-md text-on-surface group-hover:text-secondary transition-colors">خطة
                      الطوارئ والإخلاء السريع</span>
                    <span
                      class="material-symbols-outlined text-[18px] text-outline group-hover:text-secondary">arrow_back</span>
                  </div>
                  <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                    خطوات التصرف عند انطلاق صافرات الإنذار، انتشار غبار كثيف أو نشوب حريق أو انقطاع التيار.
                  </p>
                </div>
              </a>
              <div class="relative overflow-hidden rounded-xl bg-primary text-on-primary p-space-md shadow-sm">
                <div
                  class="absolute -right-8 -bottom-8 w-28 h-28 rounded-full bg-secondary-fixed/10 pointer-events-none">
                </div>
                <div class="flex items-start gap-space-sm">
                  <span class="material-symbols-outlined text-secondary-fixed-dim text-[26px]">lightbulb</span>
                  <div class="flex flex-col gap-1">
                    <span class="font-title-md text-title-md text-on-primary">معلومة سلامة سريعة</span>
                    <p class="font-body-sm text-body-sm text-inverse-on-surface/90 leading-relaxed">
                      استخدم دائماً تقنية الرفع السليم بثني الركبتين واستقامة الظهر عند مناولة الأحمال التي تزيد عن ١٥
                      كجم، واطلب مساعدة زميلك عند الحاجة.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <script>
        document.querySelectorAll('table tbody tr').forEach(function (row) {
          row.addEventListener('click', function (e) {
            if (e.target.closest('button')) {
              var incidentId = this.querySelector('span.font-title-md').innerText;
              alert('جاري فتح ملف البلاغ: ' + incidentId);
            }
          });
        });
      </script>
    </main>
  </div>
  <script src="{{ asset('assets/js/app.js') }}"></script>
  <script src="{{ asset('assets/js/validation.js') }}"></script>
  <script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body>

</html>