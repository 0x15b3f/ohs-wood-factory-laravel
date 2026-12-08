<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'email' => 'أدخل بريدًا إلكترونيًا صحيحًا.',
    'unique' => 'قيمة :attribute مستخدمة بالفعل.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'accepted' => 'يجب الموافقة على :attribute.',
    'min' => [
        'string' => 'يجب ألا يقل :attribute عن :min أحرف.',
        'numeric' => 'يجب ألا يقل :attribute عن :min.',
        'array' => 'يجب ألا يقل :attribute عن :min عناصر.',
        'file' => 'يجب ألا يقل حجم :attribute عن :min كيلوبايت.',
    ],
    'max' => [
        'string' => 'يجب ألا يزيد :attribute عن :max حرفًا.',
        'numeric' => 'يجب ألا يزيد :attribute عن :max.',
        'array' => 'يجب ألا يزيد :attribute عن :max عناصر.',
        'file' => 'يجب ألا يزيد حجم :attribute عن :max كيلوبايت.',
    ],
    'regex' => 'صيغة :attribute غير صحيحة.',
    'numeric' => 'يجب أن يكون :attribute رقمًا.',
    'integer' => 'يجب أن يكون :attribute عددًا صحيحًا.',
    'boolean' => 'يجب أن تكون قيمة :attribute صحيحة أو خاطئة.',
    'date' => 'يجب أن يكون :attribute تاريخًا صحيحًا.',
    'in' => 'القيمة المختارة في :attribute غير صحيحة.',
    'exists' => 'القيمة المختارة في :attribute غير موجودة.',
    'image' => 'يجب أن يكون :attribute صورة.',
    'mimes' => 'يجب أن يكون :attribute ملفًا من نوع: :values.',
    'file' => 'يجب أن يكون :attribute ملفًا.',
    'array' => 'يجب أن يكون :attribute قائمة.',
    'password' => [
        'letters' => 'يجب أن تحتوي :attribute على حرف واحد على الأقل.',
        'mixed' => 'يجب أن تحتوي :attribute على حرف كبير وحرف صغير.',
        'numbers' => 'يجب أن تحتوي :attribute على رقم واحد على الأقل.',
        'symbols' => 'يجب أن تحتوي :attribute على رمز خاص واحد على الأقل.',
        'uncompromised' => 'كلمة المرور هذه ظهرت في تسريب بيانات سابق. اختر كلمة مرور أخرى.',
    ],

    'attributes' => [
        'full_name' => 'الاسم بالكامل',
        'fullName' => 'الاسم بالكامل',
        'email' => 'البريد الإلكتروني',
        'phone' => 'رقم الهاتف',
        'password' => 'كلمة المرور',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'confirmPassword' => 'تأكيد كلمة المرور',
        'terms' => 'الموافقة على شروط الاستخدام',
        'department' => 'القسم',
        'jobTitle' => 'المسمى الوظيفي',
        'identifier' => 'رقم الهاتف أو البريد الإلكتروني',
    ],

    'custom' => [
        'phone' => [
            'regex' => 'أدخل رقم هاتف مصري صحيحًا مكونًا من 11 رقمًا ويبدأ بـ 010 أو 011 أو 012 أو 015.',
        ],
    ],
];
