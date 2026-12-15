<!DOCTYPE html>

<html dir="rtl" lang="ar"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_blank" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary":"#00253d","on-secondary-container":"#00587f","secondary-container":"#88ceff","inverse-on-surface":"#e7f2ff","primary-fixed-dim":"#a9caeb","background":"#f7f9ff","inverse-surface":"#213241","tertiary-fixed":"#9af6b8","error-container":"#ffdad6","on-secondary-fixed":"#001e2f","tertiary-fixed-dim":"#7ed99e","surface-container-lowest":"#ffffff","on-secondary-fixed-variant":"#004c6e","on-background":"#0b1d2b","error":"#ba1a1a","surface-container-low":"#ecf4ff","on-error-container":"#93000a","surface-container-high":"#d8eafe","on-tertiary":"#ffffff","on-tertiary-container":"#59b47c","surface-variant":"#d2e4f8","on-surface":"#0b1d2b","surface-bright":"#f7f9ff","outline-variant":"#c2c7ce","on-secondary":"#ffffff","tertiary-container":"#004223","secondary-fixed":"#c8e6ff","outline":"#73777e","primary-container":"#183b56","surface-tint":"#41617e","on-error":"#ffffff","on-primary-fixed":"#001d32","secondary-fixed-dim":"#88ceff","on-tertiary-fixed-variant":"#00522d","secondary":"#006590","on-primary":"#ffffff","on-surface-variant":"#42474d","surface-container-highest":"#d2e4f8","surface-container":"#e2efff","primary-fixed":"#cde5ff","on-primary-container":"#85a5c5","inverse-primary":"#a9caeb","surface-dim":"#cadcef","on-primary-fixed-variant":"#284a65","tertiary":"#002a14","surface":"#f7f9ff","on-tertiary-fixed":"#00210f"},"borderRadius":{"DEFAULT":"0.125rem","lg":"0.25rem","xl":"0.5rem","full":"0.75rem"},"spacing":{"space-xs":"0.25rem","gutter":"1.5rem","space-md":"1rem","margin":"2rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xl":"2.5rem"},"fontFamily":{"headline-lg":["Cairo"],"title-md":["Cairo"],"display-lg":["Cairo"],"body-sm":["Cairo"],"label-sm":["Cairo"],"label-md":["Cairo"],"body-lg":["Cairo"],"label-lg":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"headline-sm":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"headline-lg":["28px",{"lineHeight":"38px","fontWeight":"700"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"display-lg":["36px",{"lineHeight":"48px","fontWeight":"700"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","fontWeight":"500"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"body-lg":["16px",{"lineHeight":"26px","fontWeight":"400"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"body-md":["14px",{"lineHeight":"22px","fontWeight":"400"}],"display-lg-mobile":["28px",{"lineHeight":"38px","fontWeight":"700"}],"headline-sm":["18px",{"lineHeight":"26px","fontWeight":"600"}],"headline-md":["22px",{"lineHeight":"32px","fontWeight":"600"}]}}}}</script></head><body class="bg-surface font-body-md text-on-surface"><main class="min-h-screen w-full flex items-center justify-center p-gutter bg-surface"><div class="flex flex-col w-full items-center justify-center p-gutter">
<!-- Dynamic subtle industrial ambient glow in background -->
<div class="relative w-full max-w-md flex flex-col items-center">
<!-- Central Auth Card -->
<div class="w-full bg-surface-container-lowest rounded-xl shadow-md p-space-xl flex flex-col items-center">
<!-- Brand & Icon Header -->
<div class="flex flex-col items-center text-center mb-space-lg">
<div class="w-14 h-14 rounded-lg bg-surface-container-high flex items-center justify-center mb-space-sm text-primary">
<span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;">shield_person</span>
</div>
<span class="font-label-md text-label-md text-secondary tracking-wide uppercase mb-space-xs">
          منظومة السلامة والصحة المهنية
        </span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">
          منصة السلامة المهنية
        </h2>
</div>
<!-- Action Title -->
<div class="w-full text-right mb-space-lg">
<h1 class="font-headline-md text-headline-md text-on-surface mb-space-xs">
          إنشاء حساب جديد
        </h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          أدخل بياناتك الأساسية لإنشاء حسابك في النظام
        </p>
</div>
<!-- Form Content: Exactly 3 fields -->
<form class="w-full flex flex-col gap-space-md" method="POST" action="{{ route('register.store') }}">
@csrf
@if ($errors->any())
<div class="w-full rounded-lg bg-error-container text-on-error-container font-body-sm text-body-sm px-space-md py-space-sm text-right leading-relaxed" role="alert">@foreach ($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div>
@endif

<!-- Field 1: Full Name -->
<div class="flex flex-col gap-space-xs text-right">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="full_name">
<span class="material-symbols-outlined text-[18px] text-secondary">badge</span>
            الاسم بالكامل
          </label>
<input class="w-full h-11 px-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none transition-all placeholder:text-outline focus:shadow-md focus:bg-surface-container-lowest" id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder="مثال: أحمد عبد الله محمد" required="" type="text"/>
</div>
<!-- البريد الإلكتروني -->
<div class="flex flex-col gap-space-xs text-right"><label class="font-label-lg text-label-lg text-on-surface" for="email">البريد الإلكتروني</label><input class="w-full h-11 px-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none transition-all placeholder:text-outline focus:shadow-md" id="email" name="email" value="{{ old('email') }}" type="email" autocomplete="email" placeholder="name@example.com" required /></div>
<!-- Field 2: Phone Number -->
<div class="flex flex-col gap-space-xs text-right">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="phone">
<span class="material-symbols-outlined text-[18px] text-secondary">phone_iphone</span>
            رقم الهاتف
          </label>
<div class="relative flex items-center">
<input class="w-full h-11 px-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none transition-all placeholder:text-outline text-right focus:shadow-md" dir="ltr" id="phone" name="phone" value="{{ old('phone') }}" placeholder="01012345678" pattern="01[0125][0-9]{8}" inputmode="numeric" maxlength="11" title="أدخل رقم هاتف مصري صحيحًا من 11 رقمًا" required="" type="tel"/>
</div>
</div>
<!-- Field 3: Password -->
<div class="flex flex-col gap-space-xs text-right">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1" for="password">
<span class="material-symbols-outlined text-[18px] text-secondary">lock</span>
            كلمة المرور
          </label>
<div class="relative flex items-center">
<input class="w-full h-11 px-space-md pl-10 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none transition-all placeholder:text-outline focus:shadow-md" id="password" name="password" placeholder="••••••••" required="" type="password"/>
<button aria-label="إظهار كلمة المرور" class="absolute left-3 text-outline hover:text-on-surface transition-colors flex items-center justify-center p-1" id="toggle-pwd" type="button">
<span class="material-symbols-outlined text-[20px]" id="eye-icon">visibility</span>
</button>
</div>
</div>
<div class="flex flex-col gap-space-xs text-right"><label class="font-label-lg text-label-lg text-on-surface" for="confirmPassword">تأكيد كلمة المرور</label><input class="w-full h-11 px-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none" id="confirmPassword" name="password_confirmation" type="password" required autocomplete="new-password" /></div>
<!-- Submit Button -->
<div class="mt-space-sm pt-space-xs">
<button class="w-full h-12 bg-primary-container hover:bg-secondary active:scale-[0.99] text-on-primary font-title-md text-title-md rounded-lg shadow-sm flex items-center justify-center gap-2 transition-all cursor-pointer" id="submit-btn" type="submit">
<span>إنشاء الحساب</span>
<span class="material-symbols-outlined text-[20px]">how_to_reg</span>
</button>
</div>
</form>
<!-- Back to Sign In Link -->
<div class="mt-space-xl flex items-center justify-center gap-1 font-body-sm text-body-sm text-on-surface-variant">
<span>لديك حساب بالفعل؟</span>
<a class="font-label-lg text-label-lg text-secondary hover:text-primary transition-colors flex items-center gap-0.5" href="{{ route('login') }}">
<span>تسجيل الدخول</span>
<span class="material-symbols-outlined text-[16px]">arrow_left</span>
</a>
</div>
</div>
<!-- Academic Graduation Footer Micro-Text -->
<div class="mt-space-md text-center">
<p class="font-label-sm text-label-sm text-outline">
        معايير السلامة والصحة المهنية المعتمدة (ISO 45001) 
      </p>
</div>
</div>
</div>
<script>
  // Simple Password Visibility Toggle
  const toggleBtn = document.getElementById('toggle-pwd');
  const pwdInput = document.getElementById('password');
  const eyeIcon = document.getElementById('eye-icon');

  if (toggleBtn && pwdInput && eyeIcon) {
    toggleBtn.addEventListener('click', () => {
      const isPassword = pwdInput.getAttribute('type') === 'password';
      pwdInput.setAttribute('type', isPassword ? 'text' : 'password');
      eyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
    });
  }

  // Lightweight Feedback for Mock Registration
  function handleRegister() {
    const fullName = document.getElementById('full_name')?.value.trim() || '';
    const email = document.getElementById('email')?.value.trim() || '';
    const phone = document.getElementById('phone')?.value.trim() || '';
    const password = document.getElementById('password')?.value || '';
    const confirm = document.getElementById('confirmPassword')?.value || '';
    if (fullName.split(/\s+/).length < 2) { alert('اكتب الاسم بالكامل (اسمين على الأقل).'); return; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { alert('أدخل بريدًا إلكترونيًا صحيحًا.'); return; }
    if (!/^01[0125][0-9]{8}$/.test(phone)) { alert('أدخل رقم هاتف مصري صحيحًا مكونًا من 11 رقمًا.'); return; }
    if (password.length < 8 || !/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password) || !/[^A-Za-z0-9]/.test(password)) { alert('كلمة المرور يجب أن تكون 8 أحرف على الأقل وبها حرف كبير وصغير ورقم ورمز خاص.'); return; }
    if (password !== confirm) { alert('تأكيد كلمة المرور غير مطابق.'); return; }
    const btn = document.getElementById('submit-btn');
    if (!btn) return;
    
    btn.disabled = true;
    const originalContent = btn.innerHTML;
    btn.innerHTML = `
      <span class="material-symbols-outlined text-[20px] animate-spin">progress_activity</span>
      <span>جاري التسجيل...</span>
    `;

    setTimeout(() => {
      btn.classList.remove('bg-primary-container', 'hover:bg-secondary');
      btn.classList.add('bg-tertiary-container', 'text-tertiary-fixed');
      btn.innerHTML = `
        <span class="material-symbols-outlined text-[20px]">check_circle</span>
        <span>تم إنشاء الحساب بنجاح</span>
      `;
    }, 900);
  }
</script></main>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body></html>
