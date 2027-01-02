<?php

namespace Database\Seeders;

use App\Models\Coordinator;
use App\Models\TrainingNomination;
use App\Models\TrainingNominee;
use Illuminate\Database\Seeder;

/** بيانات تجريبية للوحة المنسق على بيئة التطوير فقط (لا تعمل على الإنتاج) */
class CoordinatorDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $email = 'coordinator@alroaya.sa';

        $coordinator = Coordinator::firstOrCreate(
            ['email' => $email],
            ['name' => 'خالد العتيبي', 'password' => 'password']
        );

        if ($coordinator->nominations()->exists()) {
            return;
        }

        $base = [
            'entity_name' => 'الهيئة السعودية للمياه',
            'coordinator_name' => $coordinator->name,
            'email' => $email,
            'phone' => '+966550001234',
            'logo_path' => 'initiative/logos/demo.png',
            'entry_method' => 'file',
            'status' => 'approved',
        ];

        $hr = TrainingNomination::create($base + [
            'course_slug' => 'cbp-hr',
            'course_title' => 'إدارة الموارد البشرية الحديثة',
            'course_date' => 'من 13 إلى 17 ديسمبر 2026',
            'course_start_date' => '2026-12-13',
            'course_end_date' => '2026-12-17',
            'total_days' => 5,
            'course_status' => TrainingNomination::COURSE_COMPLETED,
        ]);

        $leadership = TrainingNomination::create($base + [
            'course_slug' => 'leadership',
            'course_title' => 'القيادة الإدارية',
            'course_date' => 'من 27 إلى 31 ديسمبر 2026',
            'course_start_date' => '2026-12-27',
            'course_end_date' => '2026-12-31',
            'total_days' => 5,
            'course_status' => TrainingNomination::COURSE_ONGOING,
        ]);

        $pmp = TrainingNomination::create($base + [
            'course_slug' => 'pmp',
            'course_title' => 'إدارة المشاريع الاحترافية PMP',
            'course_date' => 'من 5 إلى 9 يناير 2027',
            'course_start_date' => '2027-01-05',
            'course_end_date' => '2027-01-09',
            'total_days' => 6,
            'course_status' => TrainingNomination::COURSE_UPCOMING,
        ]);

        $cyber = TrainingNomination::create($base + [
            'course_slug' => 'cybersecurity',
            'course_title' => 'دورة مهارات الأمن السيبراني',
            'course_date' => 'من 18 إلى 22 يناير 2027',
            'course_start_date' => '2027-01-18',
            'course_end_date' => '2027-01-22',
            'total_days' => 5,
            'course_status' => TrainingNomination::COURSE_UPCOMING,
        ]);

        $employees = [
            ['ريم', 'محمد', 'بن حمد', 'القحطاني', '1012344217', 'سعودية', 'reem@gmail.com', '545678128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['عبد الله', 'فهد', 'ناصر', 'السبيعي', '1023454217', 'سعودي', 'abdalla@gmail.com', '551234128', TrainingNominee::STATUS_IN_PROGRESS, 3, 2, null],
            ['سارة', 'سعد', 'خالد', 'الغامدي', '1034564217', 'سعودية', 'sara@gmail.com', '552345128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['محمد', 'راشد', 'سالم', 'الدوسري', '1045674217', 'سعودي', 'mohamed@gmail.com', '553456128', TrainingNominee::STATUS_NOT_STARTED, 0, 5, null],
            ['نورة', 'عبدالعزيز', 'حمد', 'الشمري', '1056784217', 'سعودية', 'noura@example.sa', '554567128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['فيصل', 'ماجد', 'سلطان', 'الحربي', '1067894217', 'سعودي', 'faisal@example.sa', '555678128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['منى', 'صالح', 'إبراهيم', 'الزهراني', '1078904217', 'سعودية', 'mona@example.sa', '556789128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['تركي', 'سلمان', 'عمر', 'المطيري', '1089014217', 'سعودي', 'turki@example.sa', '557890128', TrainingNominee::STATUS_COMPLETED, 4, 1, '2026-12-20'],
            ['هند', 'يوسف', 'أحمد', 'العنزي', '1090124217', 'سعودية', 'hind@example.sa', '558901128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['وليد', 'بدر', 'محمد', 'الشهري', '1011224217', 'سعودي', 'waleed@example.sa', '559012128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['لمياء', 'ناصر', 'علي', 'المالكي', '1022334217', 'سعودية', 'lamia@example.sa', '550123128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['سلطان', 'طلال', 'فهد', 'العسيري', '1033444217', 'سعودي', 'sultan@example.sa', '551122128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['أمل', 'حسن', 'سعيد', 'الجهني', '1044554217', 'سعودية', 'amal@example.sa', '552233128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['بندر', 'عادل', 'تركي', 'الرشيدي', '1055664217', 'سعودي', 'bandar@example.sa', '553344128', TrainingNominee::STATUS_COMPLETED, 4, 1, '2026-12-20'],
            ['شهد', 'فارس', 'سعد', 'البقمي', '1066774217', 'سعودية', 'shahad@example.sa', '554455128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['يزيد', 'ماهر', 'وليد', 'الثبيتي', '1077884217', 'سعودي', 'yazeed@example.sa', '555566128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['دانة', 'سامي', 'خالد', 'الخالد', '1088994217', 'سعودية', 'dana@example.sa', '556677128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['نايف', 'سعود', 'منصور', 'السهلي', '1099004217', 'سعودي', 'naif@example.sa', '557788128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['غادة', 'عبدالرحمن', 'فهد', 'الشهراني', '1013574217', 'سعودية', 'ghada@example.sa', '558899128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['ماجد', 'أحمد', 'سالم', 'الحازمي', '1024684217', 'سعودي', 'majed@example.sa', '559900128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['أريج', 'علي', 'مبارك', 'العمري', '1035794217', 'سعودية', 'areej@example.sa', '551357128', TrainingNominee::STATUS_COMPLETED, 5, 0, '2026-12-20'],
            ['راكان', 'محمد', 'سعد', 'البلوي', '1046804217', 'سعودي', 'rakan@example.sa', '552468128', TrainingNominee::STATUS_COMPLETED, 4, 1, null],
        ];

        foreach ($employees as [$first, $father, $grand, $last, $nid, $nat, $mail, $phone, $status, $attended, $absent, $certDate]) {
            $hr->nominees()->create([
                'first_name' => $first,
                'father_name' => $father,
                'grandfather_name' => $grand,
                'last_name' => $last,
                'national_id' => $nid,
                'nationality' => $nat,
                'email' => $mail,
                'phone' => $phone,
                'training_status' => $status,
                'attended_days' => $attended,
                'absent_days' => $absent,
                'certificate_issued_at' => $certDate,
            ]);
        }

        // القيادة الإدارية (14 مرشحًا): يبدأ بعبد الله السبيعي ثم موظفين آخرين، مع الحفاظ على حالة ريم وسارة مكتملة
        foreach (array_slice($employees, 4, 13) as [$first, $father, $grand, $last, $nid, $nat, $mail, $phone]) {
            $leadership->nominees()->create([
                'first_name' => $first,
                'father_name' => $father,
                'grandfather_name' => $grand,
                'last_name' => $last,
                'national_id' => $nid,
                'nationality' => $nat,
                'email' => $mail,
                'phone' => $phone,
                'training_status' => TrainingNominee::STATUS_COMPLETED,
                'attended_days' => 5,
                'absent_days' => 0,
            ]);
        }
        [$first, $father, $grand, $last, $nid, $nat, $mail, $phone] = $employees[1];
        $leadership->nominees()->create([
            'first_name' => $first,
            'father_name' => $father,
            'grandfather_name' => $grand,
            'last_name' => $last,
            'national_id' => $nid,
            'nationality' => $nat,
            'email' => $mail,
            'phone' => $phone,
            'training_status' => TrainingNominee::STATUS_IN_PROGRESS,
            'attended_days' => 3,
            'absent_days' => 2,
        ]);

        // إدارة المشاريع الاحترافية PMP (18 مرشحًا): ريم القحطاني مكتملة (5/6، يوم غياب) كما في التصميم
        foreach (array_slice($employees, 0, 18) as $idx => [$first, $father, $grand, $last, $nid, $nat, $mail, $phone]) {
            $isReem = $idx === 0;
            $pmp->nominees()->create([
                'first_name' => $first,
                'father_name' => $father,
                'grandfather_name' => $grand,
                'last_name' => $last,
                'national_id' => $nid,
                'nationality' => $nat,
                'email' => $mail,
                'phone' => $phone,
                'training_status' => $isReem ? TrainingNominee::STATUS_COMPLETED : TrainingNominee::STATUS_NOT_STARTED,
                'attended_days' => $isReem ? 5 : 0,
                'absent_days' => $isReem ? 1 : 0,
            ]);
        }

        // دورة قادمة إضافية (الأمن السيبراني)
        foreach (array_slice($employees, 4, 6) as [$first, $father, $grand, $last, $nid, $nat, $mail, $phone]) {
            $cyber->nominees()->create([
                'first_name' => $first,
                'father_name' => $father,
                'grandfather_name' => $grand,
                'last_name' => $last,
                'national_id' => $nid,
                'nationality' => $nat,
                'email' => $mail,
                'phone' => $phone,
                'training_status' => TrainingNominee::STATUS_NOT_STARTED,
                'attended_days' => 0,
                'absent_days' => 0,
            ]);
        }
    }
}
