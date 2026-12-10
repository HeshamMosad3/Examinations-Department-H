<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;

use App\Models\Assessment;
use App\Models\ResultLevel;
use App\Models\ChallengeQuestion;
use App\Services\Website\Assessments\AssessmentData;
use App\Services\Website\Assessments\PerceptualReportBuilder;
use App\Services\Website\Assessments\ScoringService;
use App\Services\Website\LifeWheelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * صفحات الموقع العامة. كل البيانات من قاعدة البيانات، والصفحات (resources/views/website) بتاخدها بنفس الشكل.
 */
class LandingController extends Controller
{
    public function home(): View
    {
        $challengeQuestions = ChallengeQuestion::where('is_active', true)->get()->values()->map(fn ($q, $index) => [
            'id' => $q->id,
            'question' => $q->question,
            'type' => $q->type,
            'patternRow' => $q->pattern_row,
            'options' => $q->options,
            'correctIndex' => $q->correct_index,
            'initialBtnText' => $index === 0 ? 'ابدأ التحدي' : null,
        ]);

        return view('website.index', compact('challengeQuestions'));
    }

    public function lifeWheelAssessment(LifeWheelService $lifeWheel)
    {
        if (! auth()->check()) {
            return redirect()->route('login', ['next' => 'life-wheel-assessment'])
                ->with('info', cms('auth.login.assessment_notice', 'يرجى تسجيل الدخول أو إنشاء حساب للبدء في إجراء الاختبار.'));
        }

        return view('website.life-wheel-assessment', ['categories' => $lifeWheel->categories()]);
    }

    public function lifeWheelResult(LifeWheelService $lifeWheel): View
    {
        // «ماذا تعني هذه النتيجة؟»: نص مستوى النتيجة الكلية (بالنسبة المئوية) من مستويات المقياس المحفوظة، والصفحة بتختار المستوى المناسب
        $levels = ResultLevel::query()
            ->whereIn('assessment_id', Assessment::where('code', Assessment::WHEEL_OF_LIFE)->select('id'))
            ->whereNull('dimension_id')
            ->orderBy('min_score')
            ->get(['min_score', 'max_score', 'title_ar', 'description_ar'])
            ->filter(fn ($level) => filled($level->description_ar))
            ->map(fn ($level) => ['min' => (int) $level->min_score, 'max' => (int) $level->max_score, 'title' => $level->title_ar, 'text' => $level->description_ar])
            ->values();

        return view('website.result', ['categories' => $lifeWheel->categories(), 'overallLevels' => $levels]);
    }

    public function wheelTest(LifeWheelService $lifeWheel): View
    {
        return view('website.life-wheel-test', ['categories' => $lifeWheel->categories()]);
    }

    /** "اكتشف أنماط الإدراك": عدد أسئلة المقياس */
    public function perceptualExplore(): View
    {
        $questionsCount = DB::table('questions as q')
            ->join('assessments as a', 'a.id', '=', 'q.assessment_id')
            ->where('a.code', Assessment::PERCEPTUAL_STYLES)
            ->where('a.is_active', true)
            ->count();

        return view('website.perceptual-explore', compact('questionsCount'));
    }

    public function perceptualTest()
    {
        if (! auth()->check()) {
            return redirect()->route('login', ['next' => 'perceptual-test'])
                ->with('info', cms('auth.login.assessment_notice', 'يرجى تسجيل الدخول أو إنشاء حساب للبدء في إجراء الاختبار.'));
        }

        $questions = $this->perceptual()->questions->map(fn ($q) => [
            'text' => $q->text_ar,
            'options' => array_map(fn ($o) => ['label' => $o->label_ar], $q->options),
        ])->all();

        return view('website.perceptual-test', compact('questions'));
    }

    /** نتيجة التقييم (أول شاشة بعد الاختبار): الرسمة والنمط الغالب، ومنها «عرض تفاصيل التقرير» */
    public function perceptualSummary(Request $request, ScoringService $scoring, PerceptualReportBuilder $builder): View
    {
        return view('website.perceptual-summary', $this->scorePerceptual($request, $scoring, $builder) + [
            'reportUrl' => route('perceptual.result', ['answers' => (string) $request->query('answers')]),
        ]);
    }

    public function perceptualResult(Request $request, ScoringService $scoring, PerceptualReportBuilder $builder): View
    {
        $scored = $this->scorePerceptual($request, $scoring, $builder);

        return view('website.perceptual-result', $scored + [
            'reportCode' => $this->perceptual()->assessment->report_code,
            'beneficiary' => auth()->user()?->name ?? 'زائر',
            'pdf' => $request->boolean('pdf'),
        ]);
    }

    /** الإجابات جاية في الرابط، والدرجات والمستوى بيتحسبوا من قاعدة البيانات */
    private function scorePerceptual(Request $request, ScoringService $scoring, PerceptualReportBuilder $builder): array
    {
        $data = $this->perceptual();
        $answers = explode(',', (string) $request->query('answers'));
        abort_if(count($answers) !== $data->questions->count(), 422, 'إجابات غير مكتملة');

        $byQuestion = [];
        foreach ($data->questions->values() as $i => $question) {
            $option = ctype_digit($answers[$i]) ? ($question->options[(int) $answers[$i]] ?? null) : null;
            abort_if(! $option, 422, 'إجابة غير صحيحة');
            $byQuestion[$question->id] = $option->id;
        }

        $result = $scoring->score($data, $byQuestion);
        abort_if(! $result['level'], 404, 'لا يوجد تقرير مسجل لهذه النتيجة');

        $styles = collect($result['dimensions'])->whereNull('parent_id')
            ->map(fn ($d) => ['key' => $d['code'], 'name' => $d['name'], 'score' => $d['score'], 'max' => $d['max']])
            ->sortByDesc('score')->values();

        return ['report' => $builder->build($result['level']), 'styles' => $styles];
    }

    private function perceptual(): AssessmentData
    {
        $assessment = Assessment::byCode(Assessment::PERCEPTUAL_STYLES);
        abort_if(! $assessment, 404);
        $data = AssessmentData::load($assessment);
        abort_if($data->questions->isEmpty(), 404);

        return $data;
    }
}
