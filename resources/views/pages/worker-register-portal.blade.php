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
          data-path="dashboard-worker" href="{{ route('worker-login-portal') }}"><span
            class="material-symbols-outlined text-[20px]">grid_view</span><span>الرئيسية</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="incident-report" href="{{ route('worker-login-portal') }}"><span
            class="material-symbols-outlined text-[20px]">add_alert</span><span>تسجيل بلاغ حادث جديد</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="my-reports" href="{{ route('worker-login-portal') }}"><span
            class="material-symbols-outlined text-[20px]">assignment</span><span>سجل بلاغاتي السابقة</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="safety-guidelines" href="{{ route('worker-login-portal') }}"><span
            class="material-symbols-outlined text-[20px]">menu_book</span><span>إرشادات وقواعد السلامة
            الصناعية</span></a><a
          class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"
          data-path="safety-announcements" href="{{ route('worker-login-portal') }}"><span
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
      <div class="flex flex-col w-full items-center justify-center py-space-md">
        <!-- خلفية جمالية مدمجة وشعاع ناعم مقتصر على البطاقة -->
        <div class="w-full max-w-4xl relative">
          <!-- بطاقة إنشاء الحساب المركزية -->
          <div class="relative bg-surface-container-lowest rounded-xl shadow-xl p-space-xl overflow-hidden">
            <!-- شريط الهوية المؤسسية العلوي التوجيهي (خالٍ من الحدود) -->
            <div
              class="absolute top-0 right-0 left-0 h-1.5 bg-gradient-to-l from-primary via-secondary to-primary-container">
            </div>
            <!-- ترويسة البطاقة والشعار -->
            <div class="flex flex-col items-center text-center mb-space-lg">
              <div
                class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center text-primary mb-space-sm shadow-sm">
                <span class="material-symbols-outlined text-[32px]"
                  style="font-variation-settings: 'FILL' 1;">shield_person</span>
              </div>
              <span class="font-label-md text-label-md text-secondary font-semibold tracking-wide mb-space-xs">منصة
                إدارة السلامة والصحة المهنية الموحدة</span>
              <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight mb-space-xs">إنشاء حساب مستخدم
                جديد</h1>
              <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
                تسجيل حساب موظف / عامل داخل المصنع لمتابعة إجراءات السلامة وتسجيل البلاغات والامتثال الميداني
              </p>
            </div>
            <!-- إشعار توجيهي رسمي حول الصلاحيات -->
            <div
              class="bg-surface-container-low rounded-lg p-space-md mb-space-lg flex items-start gap-space-sm text-right">
              <span
                class="material-symbols-outlined text-secondary text-[24px] flex-shrink-0 mt-0.5">verified_user</span>
              <div class="flex flex-col">
                <span class="font-title-md text-title-md text-primary font-semibold">تنبيه تشغيلي حول نوع العضوية</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  يتم تسجيل الحساب بصلاحية مستخدم عادي تلقائياً، وتمنح الصلاحيات الإدارية والإشرافية المتقدمة حصراً عبر
                  مراجعة وتفويض مباشر من قِبل إدارة السلامة العامة بالمصنع.
                </p>
              </div>
            </div>
            <!-- نموذج تسجيل البيانات -->
            <form class="flex flex-col gap-space-lg" id="registerForm" method="POST" action="{{ route('register.store') }}">
@csrf
@if ($errors->any())
<div class="w-full rounded-lg bg-error-container text-on-error-container font-body-sm text-body-sm px-space-md py-space-sm text-right leading-relaxed" role="alert">{{ $errors->first() }}</div>
@endif

              <!-- شبكة الحقول الأساسية: عمودين على الشاشات المتوسطة والكبيرة -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-gutter gap-y-space-md">
                <!-- الحقل 1: الاسم بالكامل -->
                <div class="flex flex-col gap-space-xs text-right">
                  <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between"
                    for="fullName">
                    <span>الاسم الثلاثي أو الرباعي</span>
                    <span class="font-label-sm text-label-sm text-error">مطلوب *</span>
                  </label>
                  <div class="relative flex items-center">
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute right-3 pointer-events-none">person</span>
                    <input
                      class="w-full h-11 bg-surface-container-low text-on-surface rounded-lg pr-10 pl-3 font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all"
                      id="fullName" name="full_name" value="{{ old('full_name') }}" placeholder="مثال: صالح محمد عبد الرحمن" required="" type="text" />
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">الاسم الرسمي المعتمد في بطاقة
                    العمل</span>
                </div>
                <!-- الحقل 3: البريد الإلكتروني المؤسسي -->
                <div class="flex flex-col gap-space-xs text-right">
                  <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between"
                    for="email">
                    <span>البريد الإلكتروني</span>
                    <span class="font-label-sm text-label-sm text-error">مطلوب *</span>
                  </label>
                  <div class="relative flex items-center">
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute right-3 pointer-events-none">alternate_email</span>
                    <input
                      class="w-full h-11 bg-surface-container-low text-on-surface rounded-lg pr-10 pl-3 font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all text-right"
                      id="email" name="email" value="{{ old('email') }}" placeholder="employee@woodfactory.local" required="" type="email" />
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">لتلقي إشعارات الحوادث وجداول الفحص
                    الدوري</span>
                </div>
                <!-- الحقل 4: رقم الهاتف المحمول -->
                <div class="flex flex-col gap-space-xs text-right">
                  <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between"
                    for="phone">
                    <span>رقم الهاتف الميداني / المحمول</span>
                    <span class="font-label-sm text-label-sm text-error">مطلوب *</span>
                  </label>
                  <div class="relative flex items-center">
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute right-3 pointer-events-none">phone_iphone</span>
                    <input
                      class="w-full h-11 bg-surface-container-low text-on-surface rounded-lg pr-10 pl-3 font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all text-right"
                      id="phone" name="phone" value="{{ old('phone') }}" placeholder="01012345678" pattern="01[0125][0-9]{8}" inputmode="numeric" maxlength="11" required="" type="tel" />
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">للتواصل السريع أثناء حالات الإخلاء
                    والطوارئ</span>
                </div>
                <!-- الحقل 5: القسم أو الإدارة -->
                <div class="flex flex-col gap-space-xs text-right">
                  <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between"
                    for="department">
                    <span>القسم أو الوحدة الصناعية</span>
                    <span class="font-label-sm text-label-sm text-error">مطلوب *</span>
                  </label>
                  <div class="relative flex items-center">
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute right-3 pointer-events-none z-10">domain</span>
                    <select
                      class="w-full h-11 bg-surface-container-low text-on-surface rounded-lg pr-10 pl-8 font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all appearance-none cursor-pointer"
                      id="department" name="department" required="">
                      <option disabled="" selected="" value="">حدد القسم التابع له داخل المصنع</option>
                      <option value="maintenance">قسم الصيانة والتشغيل الميكانيكي</option>
                      <option value="production">خطوط النشر والتقطيع والصنفرة</option>
                      <option value="warehouses">مستودعات المواد الخام والمخازن</option>
                      <option value="energy">محطة المراجل وتوليد الطاقة</option>
                      <option value="quality">إدارة الجودة والمختبرات الميدانية</option>
                    </select>
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute left-3 pointer-events-none">expand_more</span>
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">لتوجيه البلاغات تلقائياً لمشرفي
                    موقعك</span>
                </div>
                <!-- الحقل 6: المسمى الوظيفي -->
                <div class="flex flex-col gap-space-xs text-right">
                  <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between"
                    for="jobTitle">
                    <span>المسمى الوظيفي الميداني</span>
                    <span class="font-label-sm text-label-sm text-error">مطلوب *</span>
                  </label>
                  <div class="relative flex items-center">
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute right-3 pointer-events-none z-10">engineering</span>
                    <select
                      class="w-full h-11 bg-surface-container-low text-on-surface rounded-lg pr-10 pl-8 font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all appearance-none cursor-pointer"
                      id="jobTitle" name="jobTitle" required="">
                      <option disabled="" selected="" value="">اختر طبيعة الدور التشغيلي</option>
                      <option value="tech">فني صيانة صناعية</option>
                      <option value="operator">مشغل آلات ومعدات ثقيلة</option>
                      <option value="pack">فني تجهيز وتكديس ألواح</option>
                      <option value="line_controller">مراقب خط إنتاج</option>
                      <option value="warehouse_officer">مسؤول مستودع وتخزين</option>
                    </select>
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute left-3 pointer-events-none">expand_more</span>
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">لتحديد معدات الوقاية الشخصية الملزمة
                    لك</span>
                </div>
                <!-- الحقل 7: كلمة المرور مع مؤشر القوة -->
                <div class="flex flex-col gap-space-xs text-right">
                  <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between"
                    for="password">
                    <span>كلمة المرور</span>
                    <span class="font-label-sm text-label-sm text-error">مطلوب *</span>
                  </label>
                  <div class="relative flex items-center">
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute right-3 pointer-events-none">lock</span>
                    <input
                      class="w-full h-11 bg-surface-container-low text-on-surface rounded-lg pr-10 pl-10 font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all"
                      id="password" name="password" placeholder="••••••••" required="" type="password" />
                    <button class="absolute left-3 text-on-surface-variant hover:text-on-surface p-1 flex items-center"
                      onclick="togglePassVisibility('password', this)" type="button">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                  </div>
                  <!-- مؤشر قوة كلمة المرور المصمم باللغة العربية -->
                  <div class="flex flex-col gap-1 mt-1">
                    <div class="flex items-center justify-between text-right">
                      <span class="font-label-sm text-label-sm text-on-surface-variant">مستوى أمان الرمز:</span>
                      <span class="font-label-sm text-label-sm font-semibold text-outline" id="strengthText">غير
                        مكتملة</span>
                    </div>
                    <div class="w-full h-1.5 bg-surface-container-high rounded-full overflow-hidden flex gap-1">
                      <div class="h-full w-1/4 rounded-full bg-surface-container-high transition-colors" id="bar1">
                      </div>
                      <div class="h-full w-1/4 rounded-full bg-surface-container-high transition-colors" id="bar2">
                      </div>
                      <div class="h-full w-1/4 rounded-full bg-surface-container-high transition-colors" id="bar3">
                      </div>
                      <div class="h-full w-1/4 rounded-full bg-surface-container-high transition-colors" id="bar4">
                      </div>
                    </div>
                  </div>
                </div>
                <!-- الحقل 8: تأكيد كلمة المرور -->
                <div class="flex flex-col gap-space-xs text-right">
                  <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between"
                    for="confirmPassword">
                    <span>تأكيد كلمة المرور</span>
                    <span class="font-label-sm text-label-sm text-error">مطلوب *</span>
                  </label>
                  <div class="relative flex items-center">
                    <span
                      class="material-symbols-outlined text-on-surface-variant text-[20px] absolute right-3 pointer-events-none">lock_clock</span>
                    <input
                      class="w-full h-11 bg-surface-container-low text-on-surface rounded-lg pr-10 pl-10 font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all"
                      id="confirmPassword" name="password_confirmation" placeholder="••••••••" required="" type="password" />
                    <button class="absolute left-3 text-on-surface-variant hover:text-on-surface p-1 flex items-center"
                      onclick="togglePassVisibility('confirmPassword', this)" type="button">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                  </div>
                  <div class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1"
                    id="matchNotice">
                    <span>أعد إدخال الرمز السري بدقة للتأكيد</span>
                  </div>
                </div>
              </div>
              <!-- إقرار الالتزام بالقواعد واللوائح الصناعية -->
              <div
                class="bg-surface-container-low rounded-lg p-space-md flex items-start gap-space-sm mt-space-xs text-right">
                <input
                  class="w-5 h-5 rounded text-secondary focus:ring-secondary mt-0.5 accent-primary cursor-pointer flex-shrink-0"
                  id="termsConsent" name="terms" value="1" required="" type="checkbox" />
                <label class="font-body-sm text-body-sm text-on-surface cursor-pointer select-none leading-relaxed"
                  for="termsConsent">
                  أقر بالالتزام التام بلائحة وقواعد السلامة والصحة المهنية المعمول بها داخل المنشأة الصناعية، وتطبيق
                  معايير الوقاية الشخصية، والتعهد بالإبلاغ الفوري والصادق عن أي مخاطر أو حوادث وشيكة تهدد سلامة خطوط
                  الإنتاج والكوادر البشرية.
                </label>
              </div>
              <!-- زر التنفيذ الأساسي ومعلومات الانتقال -->
              <div class="flex flex-col gap-space-md pt-space-xs">
                <button
                  class="w-full h-12 bg-primary text-on-primary rounded-lg font-title-md text-title-md flex items-center justify-center gap-space-sm shadow-md hover:bg-surface-tint active:scale-[0.99] transition-all cursor-pointer"
                  type="submit">
                  <span class="material-symbols-outlined text-[22px]">how_to_reg</span>
                  <span>إنشاء الحساب</span>
                </button>
                <div class="flex items-center justify-center gap-space-xs text-center">
                  <span class="font-body-md text-body-md text-on-surface-variant">لديك حساب مسجل بالفعل؟</span>
                  <a class="font-title-md text-title-md text-secondary hover:underline transition-all"
                    href="{{ route('worker-login-portal') }}">تسجيل الدخول</a>
                </div>
              </div>
            </form>
            <!-- تذييل الدعم الفني المؤسسي الداخلي -->
            <div
              class="mt-space-lg pt-space-md flex flex-wrap items-center justify-between gap-space-sm text-right bg-surface-container-low/50 -mx-space-xl -mb-space-xl p-space-lg">
              <div class="flex items-center gap-space-xs text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px] text-secondary">support</span>
                <span class="font-label-sm text-label-sm">لطلب المساعدة الفنية أو الاستفسار عن الأرقام الوظيفية تواصل مع
                  مكتب شؤون العاملين الداخلي (تحويلة: ٤٠٠٢)</span>
              </div>
              <div class="flex items-center gap-space-xs">
                <span class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">خوادم المصنع المركزية: نشطة
                  ومحمية</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <script>
        // فحص وإظهار / إخفاء كلمات المرور
        function togglePassVisibility(inputId, btn) {
          const input = document.getElementById(inputId);
          const icon = btn.querySelector('.material-symbols-outlined');
          if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
          } else {
            input.type = 'password';
            icon.textContent = 'visibility';
          }
        }

        // تفاعل مقياس قوة كلمة المرور والتحقق باللغة العربية
        const passInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirmPassword');
        const strengthText = document.getElementById('strengthText');
        const b1 = document.getElementById('bar1');
        const b2 = document.getElementById('bar2');
        const b3 = document.getElementById('bar3');
        const b4 = document.getElementById('bar4');
        const matchNotice = document.getElementById('matchNotice');

        passInput.addEventListener('input', function () {
          const val = this.value;
          let score = 0;
          if (val.length >= 6) score++;
          if (val.length >= 8 && /[A-Z0-9a-z]/.test(val)) score++;
          if (/[0-9]/.test(val) && /[^A-Za-z0-9]/.test(val)) score++;
          if (val.length >= 10 && score >= 2) score++;

          // إعادة ضبط الألوان
          [b1, b2, b3, b4].forEach(b => {
            b.className = 'h-full w-1/4 rounded-full bg-surface-container-high transition-colors';
          });

          if (val.length === 0) {
            strengthText.textContent = 'غير مكتملة';
            strengthText.className = 'font-label-sm text-label-sm font-semibold text-outline';
            return;
          }

          if (score <= 1) {
            strengthText.textContent = 'ضعيفة جداً';
            strengthText.className = 'font-label-sm text-label-sm font-semibold text-error';
            b1.className = 'h-full w-1/4 rounded-full bg-error transition-colors';
          } else if (score === 2) {
            strengthText.textContent = 'متوسطة';
            strengthText.className = 'font-label-sm text-label-sm font-semibold text-secondary';
            b1.className = 'h-full w-1/4 rounded-full bg-secondary transition-colors';
            b2.className = 'h-full w-1/4 rounded-full bg-secondary transition-colors';
          } else if (score === 3) {
            strengthText.textContent = 'جيدة ومقبولة';
            strengthText.className = 'font-label-sm text-label-sm font-semibold text-secondary';
            b1.className = 'h-full w-1/4 rounded-full bg-secondary transition-colors';
            b2.className = 'h-full w-1/4 rounded-full bg-secondary transition-colors';
            b3.className = 'h-full w-1/4 rounded-full bg-secondary transition-colors';
          } else {
            strengthText.textContent = 'قوية وآمنة';
            strengthText.className = 'font-label-sm text-label-sm font-semibold text-tertiary-container';
            [b1, b2, b3, b4].forEach(b => {
              b.className = 'h-full w-1/4 rounded-full bg-tertiary-container transition-colors';
            });
          }

          checkPasswordMatch();
        });

        confirmInput.addEventListener('input', checkPasswordMatch);

        function checkPasswordMatch() {
          const p1 = passInput.value;
          const p2 = confirmInput.value;
          if (!p2) {
            matchNotice.innerHTML = '<span>أعد إدخال الرمز السري بدقة للتأكيد</span>';
            matchNotice.className = 'font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1';
            return;
          }
          if (p1 === p2) {
            matchNotice.innerHTML = '<span class="material-symbols-outlined text-[16px] text-tertiary-container">check_circle</span><span class="text-tertiary-container font-semibold">كلمتا المرور متطابقتان تماماً</span>';
            matchNotice.className = 'font-label-sm text-label-sm flex items-center gap-1';
          } else {
            matchNotice.innerHTML = '<span class="material-symbols-outlined text-[16px] text-error">cancel</span><span class="text-error font-semibold">كلمتا المرور غير متطابقتين</span>';
            matchNotice.className = 'font-label-sm text-label-sm flex items-center gap-1';
          }
        }
      </script>
    </main>
  </div>
  <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body>

</html>