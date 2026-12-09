<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_blank" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary":"#00253d","on-secondary-container":"#00587f","secondary-container":"#88ceff","inverse-on-surface":"#e7f2ff","primary-fixed-dim":"#a9caeb","background":"#f7f9ff","inverse-surface":"#213241","tertiary-fixed":"#9af6b8","error-container":"#ffdad6","on-secondary-fixed":"#001e2f","tertiary-fixed-dim":"#7ed99e","surface-container-lowest":"#ffffff","on-secondary-fixed-variant":"#004c6e","on-background":"#0b1d2b","error":"#ba1a1a","surface-container-low":"#ecf4ff","on-error-container":"#93000a","surface-container-high":"#d8eafe","on-tertiary":"#ffffff","on-tertiary-container":"#59b47c","surface-variant":"#d2e4f8","on-surface":"#0b1d2b","surface-bright":"#f7f9ff","outline-variant":"#c2c7ce","on-secondary":"#ffffff","tertiary-container":"#004223","secondary-fixed":"#c8e6ff","outline":"#73777e","primary-container":"#183b56","surface-tint":"#41617e","on-error":"#ffffff","on-primary-fixed":"#001d32","secondary-fixed-dim":"#88ceff","on-tertiary-fixed-variant":"#00522d","secondary":"#006590","on-primary":"#ffffff","on-surface-variant":"#42474d","surface-container-highest":"#d2e4f8","surface-container":"#e2efff","primary-fixed":"#cde5ff","on-primary-container":"#85a5c5","inverse-primary":"#a9caeb","surface-dim":"#cadcef","on-primary-fixed-variant":"#284a65","tertiary":"#002a14","surface":"#f7f9ff","on-tertiary-fixed":"#00210f"},"borderRadius":{"DEFAULT":"0.125rem","lg":"0.25rem","xl":"0.5rem","full":"0.75rem"},"spacing":{"space-xs":"0.25rem","gutter":"1.5rem","space-md":"1rem","margin":"2rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xl":"2.5rem"},"fontFamily":{"headline-lg":["Cairo"],"title-md":["Cairo"],"display-lg":["Cairo"],"body-sm":["Cairo"],"label-sm":["Cairo"],"label-md":["Cairo"],"body-lg":["Cairo"],"label-lg":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"headline-sm":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"headline-lg":["28px",{"lineHeight":"38px","fontWeight":"700"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"display-lg":["36px",{"lineHeight":"48px","fontWeight":"700"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","fontWeight":"500"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"body-lg":["16px",{"lineHeight":"26px","fontWeight":"400"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"body-md":["14px",{"lineHeight":"22px","fontWeight":"400"}],"display-lg-mobile":["28px",{"lineHeight":"38px","fontWeight":"700"}],"headline-sm":["18px",{"lineHeight":"26px","fontWeight":"600"}],"headline-md":["22px",{"lineHeight":"32px","fontWeight":"600"}]}}}}</script></head><body class="bg-surface font-body-md text-on-surface">
<main class="min-h-screen w-full flex items-center justify-center p-gutter bg-surface">
<div class="flex flex-col w-full items-center justify-center py-space-xl">
<div class="w-full max-w-[420px] flex flex-col items-center">
<div class="flex items-center gap-space-sm mb-space-lg">
<div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary shadow-sm">
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">shield_person</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary tracking-tight">منصة السلامة المهنية</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">نظام إدارة الصحة والسلامة المهنية</span>
</div>
</div>
<div class="w-full bg-surface-container-lowest rounded-xl shadow-md p-space-xl flex flex-col">
<div class="flex flex-col mb-space-lg text-right">
<h1 class="font-headline-md text-headline-md text-primary mb-1">تعيين كلمة مرور جديدة</h1>
<p class="font-body-md text-body-md text-on-surface-variant">اختار كلمة مرور قوية لحسابك. الرابط ده بيشتغل مرة واحدة بس.</p>
</div>
@if (session('status'))
<div class="w-full rounded-lg bg-tertiary-fixed text-on-tertiary-container font-body-sm text-body-sm px-space-md py-space-sm text-right leading-relaxed mb-space-md" role="status">{{ session('status') }}</div>
@endif
@if (session('dev_reset_url'))
<div class="w-full rounded-lg bg-surface-container text-on-surface-variant font-body-sm text-body-sm px-space-md py-space-sm text-right leading-relaxed mb-space-md" dir="ltr">
<a class="text-secondary underline break-all" href="{{ session('dev_reset_url') }}">{{ session('dev_reset_url') }}</a>
</div>
@endif
@if ($errors->any())
<div class="w-full rounded-lg bg-error-container text-on-error-container font-body-sm text-body-sm px-space-md py-space-sm text-right leading-relaxed mb-space-md" role="alert">{{ $errors->first() }}</div>
@endif
<form class="flex flex-col gap-space-md" method="POST" action="{{ route('password.update') }}">
@csrf
<input name="token" type="hidden" value="{{ $token }}"/>
<div class="flex flex-col gap-1.5 text-right">
<label class="font-label-lg text-label-lg text-primary flex items-center gap-1.5 justify-start" for="email-input">
<span class="material-symbols-outlined text-[18px] text-secondary">mail</span>
<span>البريد الإلكتروني</span>
</label>
<input class="w-full h-11 px-3.5 bg-surface-container-lowest rounded-lg text-on-surface font-body-md text-left shadow-sm" dir="ltr" id="email-input" name="email" value="{{ old('email', $email) }}" type="email" required/>
</div>
<div class="flex flex-col gap-1.5 text-right">
<label class="font-label-lg text-label-lg text-primary flex items-center gap-1.5 justify-start" for="password-input">
<span class="material-symbols-outlined text-[18px] text-secondary">lock</span>
<span>كلمة المرور الجديدة</span>
</label>
<div class="relative w-full flex items-center">
<input class="w-full h-11 pr-3.5 pl-11 bg-surface-container-lowest rounded-lg text-on-surface font-body-md shadow-sm" id="password-input" name="password" placeholder="••••••••" style="box-shadow: inset 0 0 0 1px #E1E7ED;" type="password" required/>
<button aria-label="تبديل إظهار كلمة المرور" class="absolute left-3 p-1 text-outline hover:text-primary transition-colors flex items-center justify-center focus:outline-none" id="toggle-password-btn" type="button">
<span class="material-symbols-outlined text-[20px]" id="password-toggle-icon">visibility</span>
</button>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">8 حروف على الأقل، فيها حرف كبير وصغير ورقم ورمز.</p>
</div>
<div class="flex flex-col gap-1.5 text-right">
<label class="font-label-lg text-label-lg text-primary flex items-center gap-1.5 justify-start" for="password-confirm">
<span class="material-symbols-outlined text-[18px] text-secondary">lock_reset</span>
<span>تأكيد كلمة المرور</span>
</label>
<input class="w-full h-11 px-3.5 bg-surface-container-lowest rounded-lg text-on-surface font-body-md shadow-sm" id="password-confirm" name="password_confirmation" placeholder="••••••••" style="box-shadow: inset 0 0 0 1px #E1E7ED;" type="password" required/>
</div>
<button class="w-full h-11 mt-space-sm bg-primary-container hover:bg-secondary text-on-primary font-title-md text-title-md rounded-lg shadow-sm transition-all duration-200 flex items-center justify-center gap-2 active:scale-[0.99] cursor-pointer" type="submit">
<span>حفظ كلمة المرور</span>
<span class="material-symbols-outlined text-[20px]">check_circle</span>
</button>
</form>
<div class="mt-space-lg pt-space-md flex items-center justify-center gap-1.5 text-center">
<a class="font-label-lg text-label-lg text-secondary hover:text-primary transition-colors font-bold underline underline-offset-4 decoration-secondary/30 hover:decoration-primary" href="{{ route('login') }}">رجوع لتسجيل الدخول</a>
</div>
</div>
</div>
</div>
</main>
<script>
  (function() {
    const passwordInput = document.getElementById('password-input');
    const toggleBtn = document.getElementById('toggle-password-btn');
    const toggleIcon = document.getElementById('password-toggle-icon');
    if (toggleBtn && passwordInput && toggleIcon) {
      toggleBtn.addEventListener('click', function() {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        toggleIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
      });
    }
  })();
</script>
</body></html>
