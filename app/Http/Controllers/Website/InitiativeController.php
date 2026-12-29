<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\StoreNominationRequest;
use App\Http\Requests\Website\StoreQuoteRequest;
use App\Models\Coordinator;
use App\Models\QuoteRequest;
use App\Models\TrainingNomination;
use App\Services\Website\Auth\ProfileForm;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** صفحة «مبادرة التدريب للجميع» للجهات الحكومية والخاصة، ونموذج الترشيح الجماعي وطلب عرض السعر */
class InitiativeController extends Controller
{
    /** الدورات المعروضة كنماذج في الصفحة، بترتيب التصميم من اليمين */
    private const FEATURED = ['cbp-hr', 'pmp', 'cybersecurity'];

    public function show(ProfileForm $profile): View
    {
        $courses = $this->courses();
        $nationalities = array_keys($profile->fields()['nationality']['options'] ?? []);

        return view('website.bootstrap.initiative', [
            'courses' => $courses,
            'featured' => Arr::map(self::FEATURED, fn ($slug) => $courses[$slug]),
            // الجنسية => العلم
            'nationalities' => array_combine($nationalities, array_map($profile->flag(...), $nationalities)),
        ]);
    }

    public function nominate(StoreNominationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $course = $this->courses()[$data['course']];
        // بيانات الجهة خاصة: الشعار على القرص الخاص مش في public
        $logo = $request->file('logo')->store('initiative/logos', 'local');

        try {
            $coordinator = DB::transaction(function () use ($data, $course, $logo) {
                $nomination = TrainingNomination::create(Arr::only($data, ['entity_name', 'coordinator_name', 'email', 'phone', 'entry_method']) + [
                    'logo_path' => $logo,
                    'course_slug' => $course['slug'],
                    'course_title' => $course['title'],
                    'course_date' => $course['date'],
                ]);
                $nomination->nominees()->createMany($data['nominees']);

                return Coordinator::forNomination($nomination);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($logo);
            throw $e;
        }

        return response()->json(['ok' => true, 'next' => $this->passwordStep($coordinator)], 201);
    }

    /**
     * رابط «إنشاء كلمة المرور» اللي الصفحة تفتحه بعد الإرسال (config/initiative.php).
     * اللي عنده كلمة مرور بالفعل مبيوصلوش رابط: النموذج مفتوح لأي حد، فمينفعش يغيّر بيه كلمة مرور منسق موجود.
     */
    private function passwordStep(Coordinator $coordinator): ?string
    {
        if ($coordinator->password !== null) {
            return null;
        }

        $token = Password::broker('coordinators')->createToken($coordinator);
        if (config('initiative.password_step') === 'email') {
            defer(fn () => $coordinator->sendPasswordResetNotification($token));

            return null;
        }

        return $coordinator->passwordUrl($token);
    }

    public function quote(StoreQuoteRequest $request): JsonResponse
    {
        $data = $request->validated();
        $course = $this->courses()[$data['course']];

        QuoteRequest::create([
            'name' => $data['name'],
            'job_title' => $data['job'],
            'company' => $data['company'],
            'field' => $data['field'],
            'phone' => $data['phone'],
            'trainees_count' => $data['count'],
            'course_slug' => $course['slug'],
            'course_title' => $course['title'],
            'expected_date' => $data['date'] ?? null,
            'method' => $data['method'],
            'city' => $data['method'] === 'أونلاين' ? null : $data['city'],
            'notes' => $data['notes'] ?? null,
        ]);

        return response()->json(['ok' => true], 201);
    }

    /** @return array<string, array<string, mixed>> */
    private function courses(): array
    {
        return array_column(require resource_path('data/courses.php'), null, 'slug');
    }
}
