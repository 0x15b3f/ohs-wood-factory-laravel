<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>منصة السلامة والصحة المهنية – مصنع الأخشاب</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: #f4f8fc;
            color: #142b3b;
            font-family: Cairo, sans-serif
        }

        .wrap {
            max-width: 1050px;
            margin: auto;
            padding: 42px 22px
        }

        .hero {
            background: linear-gradient(135deg, #082d46, #075d83);
            color: white;
            border-radius: 24px;
            padding: 34px;
            box-shadow: 0 14px 35px #082d4622
        }

        .hero h1 {
            margin: 0 0 8px;
            font-size: 30px
        }

        .hero p {
            margin: 0;
            color: #d7eaf5
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin: 24px 0
        }

        .card {
            display: block;
            text-decoration: none;
            color: #12344a;
            background: white;
            border: 1px solid #dce8f1;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 6px 18px #153c5510;
            transition: .2s
        }

        .card:hover,
        .screen:hover {
            transform: translateY(-2px);
            border-color: #68a9ca
        }

        .card strong {
            display: block;
            font-size: 18px;
            margin-bottom: 6px
        }

        .card span {
            color: #60798a;
            font-size: 13px
        }

        .section {
            margin-top: 34px
        }

        .section h2 {
            font-size: 19px
        }

        .screens {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 10px
        }

        .screen {
            display: block;
            padding: 11px 14px;
            background: #fff;
            border: 1px solid #e0eaf1;
            border-radius: 12px;
            color: #31536a;
            text-decoration: none;
            font-size: 13px;
            transition: .2s
        }

        @media(max-width:600px) {
            .wrap {
                padding: 18px 14px
            }

            .hero {
                padding: 24px
            }

            .hero h1 {
                font-size: 23px
            }
        }
    </style>
</head>

<body>
    <main class="wrap">
        <header class="hero">
            <h1>منصة السلامة والصحة المهنية</h1>
            <p>نظام متابعة السلامة والإبلاغ عن الحوادث وتقييم المخاطر داخل مصنع الأخشاب</p>
        </header>
        <section class="grid"><a class="card" href="{{ route('worker-register-portal') }}"><strong>إنشاء حساب عامل
                    جديد</strong><span>ابدأ بتسجيل بيانات العامل ثم انتقل إلى تسجيل الدخول</span></a><a class="card"
                href="{{ route('worker-login-portal') }}"><strong>تسجيل دخول العاملين</strong><span>الدخول إلى الصفحة الرئيسية
                    وتقديم البلاغات</span></a><a class="card" href="{{ route('login') }}"><strong>دخول الإدارة ومسؤول
                    السلامة</strong><span>الانتقال إلى لوحة متابعة السلامة والإدارة</span></a></section>
        <section class="section">
            <h2>استعراض شاشات النظام</h2>
            <div class="screens"><a class="screen" href="{{ route('admin-dashboard-overview') }}">01 — لوحة الإدارة الرئيسية</a>
                <a class="screen" href="{{ route('admin-dashboard-alerts') }}">02 — تنبيهات الإدارة</a>
                <a class="screen" href="{{ route('incident-register') }}">03 — سجل الحوادث والبلاغات</a>
                <a class="screen" href="{{ route('worker-home') }}">04 — الصفحة الرئيسية للعامل</a>
                <a class="screen" href="{{ route('worker-incident-form') }}">05 — نموذج بلاغ العامل</a>
                <a class="screen" href="{{ route('worker-login-portal') }}">06 — دخول العامل</a>
                <a class="screen" href="{{ route('worker-register-portal') }}">07 — تسجيل العامل</a>
                <a class="screen" href="{{ route('login') }}">08 — تسجيل الدخول</a>
                <a class="screen" href="{{ route('register') }}">09 — إنشاء حساب</a>
                <a class="screen" href="{{ route('safety-home') }}">10 — الصفحة الرئيسية للسلامة</a>
                <a class="screen" href="{{ route('incident-report') }}">11 — تقرير الحادث</a>
                <a class="screen" href="{{ route('safety-admin-dashboard') }}">12 — لوحة مسؤول السلامة</a>
                <a class="screen" href="{{ route('worker-records-guidelines') }}">13 — سجلات وإرشادات العاملين</a>
                <a class="screen" href="{{ route('risk-assessment') }}">14 — تقييم المخاطر</a>
                <a class="screen" href="{{ route('safety-operations') }}">15 — عمليات السلامة</a>
                <a class="screen" href="{{ route('field-safety-dashboard') }}">16 — لوحة متابعة السلامة الميدانية</a>
                <a class="screen" href="{{ route('users-permissions') }}">17 — المستخدمون والصلاحيات</a>
            </div>
        </section>
    </main>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/validation.js') }}"></script>
    <script src="{{ asset('assets/js/route-nav.js') }}"></script>
<script src="{{ asset('assets/js/workflow-center.js') }}"></script>
    @include('partials.session-chip')
</body>

</html>