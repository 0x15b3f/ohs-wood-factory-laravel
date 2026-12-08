@auth
    {{-- شريط جلسة صغير: يظهر اسم الحساب المسجل وزر الخروج. أضيف بعد ربط تسجيل الدخول الحقيقي. --}}
    <div id="ohs-session-chip" style="position:fixed;bottom:14px;right:14px;z-index:99997;display:flex;align-items:center;gap:10px;background:#fff;border:1px solid #d8dee6;border-radius:12px;padding:8px 12px;box-shadow:0 6px 22px #0002;font:600 12px Cairo,Arial,sans-serif;color:#003b5c;direction:rtl">
        <span class="material-symbols-outlined" style="font-size:18px">account_circle</span>
        <span>{{ auth()->user()->full_name }} — {{ auth()->user()->role_label }}</span>
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" style="border:0;background:#eef4f9;color:#005f88;border-radius:8px;padding:5px 9px;font:600 12px Cairo,Arial,sans-serif;cursor:pointer">تسجيل الخروج</button>
        </form>
    </div>
@endauth
