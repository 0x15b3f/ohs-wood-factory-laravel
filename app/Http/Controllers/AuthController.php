<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use App\Notifications\ResetPasswordLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** مسار الصفحة الرئيسية لكل دور بعد تسجيل الدخول. */
    private const DASHBOARD_ROUTES = [
        'worker' => 'worker-home',
        'safety_officer' => 'safety-admin-dashboard',
        'supervisor' => 'field-safety-dashboard',
        'admin' => 'admin-dashboard-overview',
    ];

    /** قيم قوائم نموذج التسجيل في الواجهة → أسماء الأقسام في جدول departments. */
    private const DEPARTMENT_MAP = [
        'maintenance' => 'الصيانة',
        'production' => 'الإنتاج والنجارة',
        'warehouses' => 'التخزين والمخازن',
    ];

    /** قيم قائمة المسمى الوظيفي → النص العربي المحفوظ في users.job_title. */
    private const JOB_TITLE_MAP = [
        'tech' => 'فني صيانة صناعية',
        'operator' => 'مشغل آلات ومعدات ثقيلة',
        'pack' => 'فني تجهيز وتكديس ألواح',
        'line_controller' => 'مراقب خط إنتاج',
        'warehouse_officer' => 'مسؤول مستودع وتخزين',
    ];

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRoute(Auth::user()));
        }

        return view('pages.login');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRoute(Auth::user()));
        }

        return view('pages.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $identifier = trim((string) ($request->input('email') ?: $request->input('phone')));

        // نفس تنظيف البيانات المستخدم في التسجيل: البريد بحروف صغيرة، ورقم الهاتف بلا مسافات أو شرطات.
        if (! str_contains($identifier, '@')) {
            $identifier = preg_replace('/[\s-]/', '', $identifier);
        } else {
            $identifier = mb_strtolower($identifier);
        }

        $password = (string) $request->input('password');

        $validator = Validator::make(
            ['identifier' => $identifier, 'password' => $password],
            ['identifier' => 'required|string', 'password' => 'required|string'],
            [],
            ['identifier' => 'رقم الهاتف أو البريد الإلكتروني', 'password' => 'كلمة المرور']
        );

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // شاشة دخول مسؤول السلامة تعتمد على رقم الهاتف، وبوابة العامل على البريد الإلكتروني.
        $field = str_contains($identifier, '@') ? 'email' : 'phone';

        if (! Auth::attempt([$field => $identifier, 'password' => $password], $request->boolean('remember'))) {
            return back()
                ->withErrors(['identifier' => 'بيانات الدخول غير صحيحة. تحقق من رقم الهاتف أو البريد الإلكتروني وكلمة المرور.'])
                ->withInput();
        }

        $user = Auth::user();

        if ($user->status !== 'active') {
            Auth::logout();

            return back()
                ->withErrors(['identifier' => 'هذا الحساب غير نشط. تواصل مع إدارة السلامة والصحة المهنية.'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route($this->dashboardRoute($user));
    }

    public function register(Request $request): RedirectResponse
    {
        $fullName = trim((string) ($request->input('full_name') ?: $request->input('fullName')));
        $email = mb_strtolower(trim((string) $request->input('email')));
        $phone = preg_replace('/[\s-]/', '', (string) $request->input('phone'));
        $password = (string) $request->input('password');
        $confirmation = (string) ($request->input('password_confirmation') ?: $request->input('confirmPassword'));

        $rules = [
            'full_name' => 'required|string|min:3|max:150',
            'email' => 'required|string|email|max:190|unique:users,email',
            'phone' => ['required', 'string', 'regex:/^01[0125][0-9]{8}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ];

        if ($request->has('terms')) {
            $rules['terms'] = 'accepted';
        }

        $validator = Validator::make([
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'password_confirmation' => $confirmation,
            'terms' => $request->input('terms'),
        ], $rules, [], [
            'full_name' => 'الاسم بالكامل',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'password' => 'كلمة المرور',
            'terms' => 'الموافقة على شروط الاستخدام',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $departmentName = self::DEPARTMENT_MAP[$request->input('department')] ?? null;
        $jobTitle = self::JOB_TITLE_MAP[$request->input('jobTitle')] ?? $request->input('jobTitle');

        $user = User::create([
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password_hash' => Hash::make($password),
            'department_id' => $departmentName
                ? Department::query()->where('department_name', $departmentName)->value('id')
                : null,
            'job_title' => $jobTitle ?: null,
            // التسجيل من الواجهة ينشئ حساب عامل فقط. بقية الأدوار تُنشأ من إدارة النظام.
            'role' => 'worker',
            'status' => 'active',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($this->dashboardRoute($user));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }

    /** مدة صلاحية رابط إعادة التعيين بالدقائق. */
    private const RESET_TOKEN_TTL = 60;

    public function showForgotPassword(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRoute(Auth::user()));
        }

        return view('pages.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $email = mb_strtolower(trim((string) $request->input('email')));

        $validator = Validator::make(
            ['email' => $email],
            ['email' => 'required|string|email|max:190'],
            [],
            ['email' => 'البريد الإلكتروني']
        );

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $throttleKey = 'password-reset|'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            return back()->withErrors([
                'email' => 'عدد المحاولات كبير. جرّب تاني بعد '.ceil(RateLimiter::availableIn($throttleKey) / 60).' دقيقة.',
            ])->withInput();
        }

        RateLimiter::hit($throttleKey, 900);

        // نفس الرد في كل الحالات حتى لا نكشف إذا كان البريد مسجّل عندنا أم لا.
        $generic = 'لو البريد ده مسجّل عندنا، بعتنالك رابط لإعادة تعيين كلمة المرور. الرابط صالح '
            .self::RESET_TOKEN_TTL.' دقيقة ويشتغل مرة واحدة.';

        $user = User::query()->where('email', $email)->first();

        if (! $user || $user->status !== 'active') {
            return back()->with('status', $generic);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => hash('sha256', $token), 'created_at' => now()]
        );

        $user->notify(new ResetPasswordLink($token, $user->email, self::RESET_TOKEN_TTL));

        $redirect = back()->with('status', $generic);

        // في التطوير المحلي فقط، ولو البريد بيتسجل في اللوج (مفيش SMTP)، نعرض الرابط على الشاشة.
        if (app()->environment('local') && in_array(config('mail.default'), ['log', 'array'], true)) {
            $redirect = $redirect->with('dev_reset_url', route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]));
        }

        return $redirect;
    }

    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRoute(Auth::user()));
        }

        return view('pages.reset-password', [
            'token' => $token,
            'email' => mb_strtolower(trim((string) $request->query('email'))),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $token = (string) $request->input('token');
        $email = mb_strtolower(trim((string) $request->input('email')));
        $password = (string) $request->input('password');

        $validator = Validator::make([
            'token' => $token,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => (string) $request->input('password_confirmation'),
        ], [
            'token' => 'required|string',
            'email' => 'required|string|email|max:190',
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ], [], [
            'token' => 'الرابط',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->only('email', 'token'));
        }

        $invalid = 'الرابط غير صالح أو انتهت صلاحيته. اطلب رابط جديد من صفحة استعادة كلمة المرور.';

        $row = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $row || ! hash_equals((string) $row->token, hash('sha256', $token))) {
            return back()->withErrors(['token' => $invalid])->withInput($request->only('email', 'token'));
        }

        if (Carbon::parse($row->created_at)->addMinutes(self::RESET_TOKEN_TTL)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()->withErrors(['token' => $invalid])->withInput($request->only('email', 'token'));
        }

        $user = User::query()->where('email', $email)->first();

        if (! $user || $user->status !== 'active') {
            return back()->withErrors(['token' => $invalid])->withInput($request->only('email', 'token'));
        }

        $user->forceFill([
            'password_hash' => Hash::make($password),
            'remember_token' => Str::random(60),
        ])->save();

        // الرابط بيتحرق بعد أول استخدام ناجح.
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')->with('status', 'تم تغيير كلمة المرور. تقدر تسجّل الدخول بكلمة المرور الجديدة.');
    }

    private function dashboardRoute(?User $user): string
    {
        return self::DASHBOARD_ROUTES[$user->role ?? 'worker'] ?? 'index';
    }
}

