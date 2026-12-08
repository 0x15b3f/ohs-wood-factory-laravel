<?php

namespace Database\Seeders;

use App\Models\SafetyProcedure;
use Illuminate\Database\Seeder;

class SafetyProcedureSeeder extends Seeder
{
    public function run(): void
    {
        $procedures = [
            [
                'procedure_code' => 'WOOD-DUST',
                'problem_type' => 'غبار ونشارة الخشب',
                'procedure_title' => 'التعامل مع غبار ونشارة الخشب',
                'procedure_steps' => 'إيقاف مصدر الانبعاث إن أمكن بأمان؛ عزل المنطقة؛ فحص نظام شفط الغبار؛ منع مصادر الاشتعال؛ استخدام معدات الوقاية المناسبة؛ توثيق السبب والإجراء.',
            ],
            [
                'procedure_code' => 'FIRE-SMOKE',
                'problem_type' => 'حريق أو دخان',
                'procedure_title' => 'الاستجابة للحريق أو الدخان',
                'procedure_steps' => 'إطلاق الإنذار؛ إيقاف المعدات والطاقة إذا كان ذلك آمنًا؛ إخلاء العاملين إلى نقطة التجمع؛ الاتصال بالطوارئ؛ لا يتعامل مع الحريق إلا شخص مدرب وبمعدات مناسبة.',
            ],
            [
                'procedure_code' => 'INJURY',
                'problem_type' => 'إصابة عامل',
                'procedure_title' => 'التعامل مع إصابة عامل',
                'procedure_steps' => 'تأمين موقع الحادث وإيقاف المعدة؛ طلب الإسعاف عند الحاجة؛ تقديم الإسعافات بواسطة شخص مؤهل؛ عدم تحريك المصاب عند الاشتباه بإصابة خطيرة؛ توثيق الواقعة.',
            ],
            [
                'procedure_code' => 'MACHINE',
                'problem_type' => 'تعطل آلة أو معدة',
                'procedure_title' => 'التعامل مع تعطل المعدات',
                'procedure_steps' => 'إيقاف المعدة؛ عزل مصادر الطاقة وتطبيق القفل ووضع بطاقة التحذير بواسطة المختص؛ منع إعادة التشغيل؛ إبلاغ الصيانة ومسؤول السلامة.',
            ],
            [
                'procedure_code' => 'CHEMICAL',
                'problem_type' => 'تسرب دهانات أو مواد لاصقة',
                'procedure_title' => 'التعامل مع التسرب الكيميائي',
                'procedure_steps' => 'عزل المكان وتهويته؛ إبعاد مصادر الاشتعال؛ الرجوع إلى صحيفة بيانات سلامة المادة؛ استخدام معدات الوقاية؛ احتواء التسرب بواسطة فريق مدرب.',
            ],
            [
                'procedure_code' => 'UNSAFE',
                'problem_type' => 'خطر وشيك أو سلوك غير آمن',
                'procedure_title' => 'التعامل مع الخطر الوشيك',
                'procedure_steps' => 'إيقاف العمل عند وجود خطر مباشر؛ تحذير العاملين؛ تأمين المنطقة؛ إزالة السبب بواسطة المختص؛ إعادة تقييم المخاطر قبل استئناف العمل.',
            ],
        ];

        foreach ($procedures as $procedure) {
            SafetyProcedure::query()->firstOrCreate(
                ['procedure_code' => $procedure['procedure_code']],
                $procedure + ['is_active' => true, 'version_no' => 1]
            );
        }
    }
}
