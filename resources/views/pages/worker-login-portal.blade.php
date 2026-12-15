<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-secondary-fixed": "#001e2f", "outline-variant": "#c2c7ce", "background": "#f7f9ff", "surface-tint": "#41617e", "inverse-surface": "#213241", "outline": "#73777e", "inverse-on-surface": "#e7f2ff", "on-secondary-fixed-variant": "#004c6e", "secondary-fixed-dim": "#88ceff", "surface-container": "#e2efff", "secondary-fixed": "#c8e6ff", "on-error": "#ffffff", "secondary": "#006590", "on-primary": "#ffffff", "on-error-container": "#93000a", "on-primary-fixed-variant": "#284a65", "on-tertiary-fixed": "#00210f", "on-secondary-container": "#00587f", "on-tertiary-fixed-variant": "#00522d", "error-container": "#ffdad6", "surface-container-low": "#ecf4ff", "on-secondary": "#ffffff", "surface-dim": "#cadcef", "surface-container-lowest": "#ffffff", "secondary-container": "#88ceff", "on-tertiary-container": "#59b47c", "on-primary-fixed": "#001d32", "on-surface": "#0b1d2b", "surface-variant": "#d2e4f8", "inverse-primary": "#a9caeb", "primary-container": "#183b56", "on-primary-container": "#85a5c5", "on-background": "#0b1d2b", "primary-fixed": "#cde5ff", "surface-container-high": "#d8eafe", "on-tertiary": "#ffffff", "surface": "#f7f9ff", "surface-bright": "#f7f9ff", "surface-container-highest": "#d2e4f8", "tertiary-fixed-dim": "#7ed99e", "primary-fixed-dim": "#a9caeb", "primary": "#00253d", "tertiary": "#002a14", "error": "#ba1a1a", "tertiary-fixed": "#9af6b8", "tertiary-container": "#004223", "on-surface-variant": "#42474d" }, "borderRadius": { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" }, "spacing": { "gutter": "1.5rem", "space-xl": "2.5rem", "space-xs": "0.25rem", "space-lg": "1.5rem", "space-md": "1rem", "margin": "2rem", "space-sm": "0.5rem" }, "fontFamily": { "body-lg": ["Cairo"], "title-md": ["Cairo"], "display-lg-mobile": ["Cairo"], "label-sm": ["Cairo"], "label-lg": ["Cairo"], "body-md": ["Cairo"], "headline-sm": ["Cairo"], "label-md": ["Cairo"], "body-sm": ["Cairo"], "headline-md": ["Cairo"], "display-lg": ["Cairo"], "headline-lg": ["Cairo"] }, "fontSize": { "body-lg": ["16px", {"lineHeight": "26px", "fontWeight": "400"}], "title-md": ["16px", {"lineHeight": "24px", "fontWeight": "600"}], "display-lg-mobile": ["28px", {"lineHeight": "38px", "fontWeight": "700"}], "label-sm": ["11px", {"lineHeight": "14px", "fontWeight": "500"}], "label-lg": ["14px", {"lineHeight": "20px", "fontWeight": "600"}], "body-md": ["14px", {"lineHeight": "22px", "fontWeight": "400"}], "headline-sm": ["18px", {"lineHeight": "26px", "fontWeight": "600"}], "label-md": ["12px", {"lineHeight": "16px", "fontWeight": "600"}], "body-sm": ["12px", {"lineHeight": "18px", "fontWeight": "400"}], "headline-md": ["22px", {"lineHeight": "32px", "fontWeight": "600"}], "display-lg": ["36px", {"lineHeight": "48px", "fontWeight": "700"}], "headline-lg": ["28px", {"lineHeight": "38px", "fontWeight": "700"}] } } } };</script></head><body class="bg-surface font-body-md text-body-md text-on-surface"><aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-primary-container text-on-primary"><span class="material-symbols-outlined text-[28px] text-secondary-fixed-dim">shield</span><div class="flex flex-col"><span class="font-title-md text-title-md leading-none text-on-primary">منصة السلامة المهنية</span><span class="font-label-sm text-label-sm text-on-primary-container">بوابة العامل</span></div></div><div class="p-space-md"><div class="bg-surface-container-low p-space-sm rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[22px]">factory</span><div class="flex flex-col overflow-hidden"><span class="font-label-sm text-label-sm text-on-surface-variant">المنشأة الحالية</span><span class="font-label-lg text-label-lg text-on-surface truncate">مصنع الأخشاب</span></div></div></div><nav class="flex flex-col gap-space-xs px-space-md" data-active-classes="bg-primary text-on-primary font-title-md"><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary text-on-primary font-title-md" data-path="dashboard-worker" href="{{ route('worker-home') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span>الرئيسية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="incident-report" href="{{ route('worker-incident-form') }}"><span class="material-symbols-outlined text-[20px]">add_alert</span><span>تسجيل بلاغ حادث جديد</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="my-reports" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">assignment</span><span>سجل بلاغاتي السابقة</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-guidelines" href="{{ route('worker-records-guidelines') }}"><span class="material-symbols-outlined text-[20px]">menu_book</span><span>إرشادات وقواعد السلامة الصناعية</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-title-md text-title-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="safety-announcements" href="{{ route('admin-dashboard-alerts') }}"><span class="material-symbols-outlined text-[20px]">campaign</span><span>تنبيهات السلامة العامة</span></a></nav></div><div class="p-space-md bg-surface-container-low m-space-md rounded-lg"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[20px]">support_agent</span><div class="flex flex-col"><span class="font-label-lg text-label-lg text-on-surface">غرفة التحكم المركزية</span><span class="font-label-sm text-label-sm text-on-surface-variant">متاحة على مدار الساعة للطوارئ</span></div></div></div></aside><div class="pr-72"><header class="fixed top-0 right-72 left-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-space-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-xs text-on-surface-variant"><span class="material-symbols-outlined text-[20px] text-secondary">location_on</span><span class="font-label-lg text-label-lg text-on-surface">ورشة التقطيع والتجهيز - خط نشر الألواح</span></div></div><div class="flex items-center gap-space-lg"><button class="relative p-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors flex items-center justify-center" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1 left-1 w-2 h-2 rounded-full bg-error"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="flex flex-col text-left"><span class="font-label-lg text-label-lg text-on-surface text-right">{{ auth()->user()?->full_name ?? 'عبد الله الرشيدي' }}</span><span class="font-label-sm text-label-sm text-on-surface-variant text-right">{{ auth()->user()?->display_title ?? 'مشغل خط الإنتاج' }}</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 bg-surface min-h-screen px-space-lg py-space-lg"><div class="flex flex-col w-full">
<div class="w-full flex flex-col items-center justify-center py-space-xl">
<!-- بطاقة الدخول المركزية -->
<div class="w-full max-w-[480px] bg-surface-container-lowest rounded-xl shadow-xl flex flex-col overflow-hidden relative">
<!-- شريط علوي ملون للهوية المؤسسية -->
<div class="h-1.5 w-full bg-primary-container"></div>
<div class="p-space-xl flex flex-col gap-space-lg">
<!-- الترويسة المؤسسية والدرع -->
<div class="flex flex-col items-center text-center gap-space-sm">
<div class="w-14 h-14 rounded-xl bg-surface-container-low flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[32px] text-primary" style="font-variation-settings: 'FILL' 1;">verified_user</span>
</div>
<div class="flex flex-col gap-space-xs mt-space-xs">
<h1 class="font-headline-md text-headline-md text-on-surface">تسجيل الدخول</h1>
<p class="font-body-md text-body-md text-on-surface-variant">
              أدخل بيانات حسابك للمتابعة والوصول إلى خدمات السلامة المهنية
            </p>
</div>
</div>
<!-- رسالة الخطأ التنبيهية (قابلة للإغلاق تفاعلياً) -->
<div class="bg-error-container text-on-error-container p-space-md rounded-lg flex items-start gap-space-sm" id="errorAlert">
<span class="material-symbols-outlined text-[20px] text-error shrink-0 mt-0.5">error</span>
<div class="flex flex-col flex-1 min-w-0">
<span class="font-label-lg text-label-lg text-error">تعذر المصادقة</span>
<span class="font-body-sm text-body-sm text-on-error-container mt-0.5">البريد الإلكتروني أو كلمة المرور غير صحيحة، يرجى إعادة المحاولة.</span>
</div>
<button aria-label="إغلاق التنبيه" class="text-on-error-container hover:text-error transition-colors p-0.5" onclick="document.getElementById('errorAlert').style.display='none'" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<!-- استمارة الدخول -->
<form class="flex flex-col gap-space-md" method="POST" action="{{ route('login.attempt') }}">
@csrf
@if ($errors->any())
<div class="w-full rounded-lg bg-error-container text-on-error-container font-body-sm text-body-sm px-space-md py-space-sm text-right leading-relaxed" role="alert">@foreach ($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div>
@endif

<!-- حقل المعرّف الوظيفي أو البريد -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="userIdentifier">
<span>البريد الإلكتروني</span>
<span class="text-error font-bold">*</span>
</label>
<span class="font-label-sm text-label-sm text-on-surface-variant">مطلوب</span>
</div>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute right-space-md text-[20px] text-outline pointer-events-none">badge</span>
<input class="w-full h-11 pr-11 pl-space-md bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-colors" id="userIdentifier" name="email" placeholder="worker@example.com" autocomplete="email" required="" type="email" value="{{ old('email', 'worker@woodfactory.local') }}"/>
</div>
</div>
<!-- حقل كلمة المرور -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="passwordInput">
<span>كلمة المرور</span>
<span class="text-error font-bold">*</span>
</label>
<a class="font-label-sm text-label-sm text-secondary hover:text-primary transition-colors" href="{{ route('worker-login-portal') }}">
                نسيت كلمة المرور؟
              </a>
</div>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute right-space-md text-[20px] text-outline pointer-events-none">lock</span>
<input class="w-full h-11 pr-11 pl-11 bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-colors" id="passwordInput" name="password" placeholder="أدخل كلمة المرور الخاصة بك" required="" type="password"/>
<button aria-label="إظهار أو إخفاء كلمة المرور" class="absolute left-space-md text-outline hover:text-on-surface transition-colors flex items-center justify-center p-1" id="togglePasswordBtn" onclick="togglePasswordVisibility()" type="button">
<span class="material-symbols-outlined text-[20px]" id="passwordEyeIcon">visibility</span>
</button>
</div>
</div>
<!-- خيار التذكر على الجهاز -->
<div class="flex items-center justify-between pt-space-xs">
<label class="flex items-center gap-space-sm cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-primary focus:ring-0 cursor-pointer bg-surface-container-high" id="rememberDevice" name="remember" value="1" type="checkbox"/>
<span class="font-label-md text-label-md text-on-surface">تذكرني على هذا الجهاز</span>
</label>
<div class="flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[15px] text-tertiary-container">verified</span>
<span>اتصال مشفر</span>
</div>
</div>
<!-- زر تسجيل الدخول الأساسي -->
<button class="w-full h-11 mt-space-sm bg-primary-container hover:bg-primary text-on-primary font-title-md text-title-md rounded-lg shadow-sm transition-colors flex items-center justify-center gap-space-sm" type="submit">
<span class="material-symbols-outlined text-[20px]">login</span>
<span>تسجيل الدخول</span>
</button>
</form>
<!-- مقسم بصري ناعم -->
<div class="flex items-center gap-space-md my-space-xs">
<div class="h-px bg-surface-container-highest flex-1"></div>
<span class="font-label-sm text-label-sm text-outline">أو</span>
<div class="h-px bg-surface-container-highest flex-1"></div>
</div>
<!-- رابط إنشاء حساب جديد -->
<div class="flex items-center justify-center gap-space-xs text-center">
<span class="font-body-md text-body-md text-on-surface-variant">ليس لديك حساب؟</span>
<a class="font-title-md text-title-md text-secondary hover:text-primary transition-colors underline decoration-2 underline-offset-4" href="{{ route('worker-register-portal') }}">
            إنشاء حساب جديد
          </a>
</div>
<!-- بطاقة التحقق السريع والامتثال الميداني -->
<div class="bg-surface-container-low p-space-md rounded-lg flex items-center gap-space-md">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary text-[22px]">domain_verification</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">تسجيل الدخول الموحد للسلامة</span>
<span class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">يتيح الحساب الوصول المباشر لتقارير الحوادث وتصاريح الصيانة والقطع.</span>
</div>
</div>
</div>
<!-- التذييل المؤسسي الرسمي داخل البطاقة -->
<div class="bg-surface-container px-space-lg py-space-md flex items-center justify-center gap-space-xs text-center">
<span class="material-symbols-outlined text-[18px] text-secondary">workspace_premium</span>
<span class="font-label-sm text-label-sm text-on-surface">
          نظام معتمد لإدارة السلامة والصحة المهنية ISO 45001 داخل المنشآت الصناعية
        </span>
</div>
</div>
<!-- مؤشرات الامتثال الإضافية أسفل البطاقة -->
<div class="flex flex-wrap items-center justify-center gap-space-lg mt-space-lg text-on-surface-variant font-label-sm text-label-sm">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-tertiary-container"></span>
<span>بوابة الربط التشغيلي الفوري</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span>بروتوكول حماية البيانات الميدانية</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">headset_mic</span>
<a class="hover:text-on-surface transition-colors" href="{{ route('worker-records-guidelines') }}">الدعم الفني للسلامة المهنية</a>
</div>
</div>
</div>
<script>
    function togglePasswordVisibility() {
      const passwordInput = document.getElementById('passwordInput');
      const eyeIcon = document.getElementById('passwordEyeIcon');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.textContent = 'visibility_off';
      } else {
        passwordInput.type = 'password';
        eyeIcon.textContent = 'visibility';
      }
    }
  </script>
</div></main></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>
