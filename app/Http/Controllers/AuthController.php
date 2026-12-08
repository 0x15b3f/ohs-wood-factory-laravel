<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

    private function dashboardRoute(?User $user): string
    {
        return self::DASHBOARD_ROUTES[$user->role ?? 'worker'] ?? 'index';
    }
}
