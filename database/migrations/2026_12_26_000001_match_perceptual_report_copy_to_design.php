<?php

use App\Models\Assessment;
use App\Models\ResultLevel;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const TITLES = [
        'كيف تستفيد من نمطك البصري؟', 'كيف تستفيد من نمطك السمعي؟', 'كيف تستفيد من نمطك الحسي؟', 'كيف تستفيد من نمطك المتوازن؟',
        'كيف تستفيد من نمطك البصري–السمعي؟', 'كيف تستفيد من نمطك البصري–الحسي؟', 'كيف تستفيد من نمطك السمعي–الحسي؟',
    ];

    private const OLD_SUMMARY = 'تشير إجاباتك إلى أنك تفضّل رؤية المعلومات لتفهمها وتتذكرها. الصور والرسوم والجداول والشرح المكتوب تساعدك على متابعة الأفكار بوضوح. يمكنك الاستفادة القصوى من هذا التفضيل في التعلم، العمل، وحياتك اليومية، مع تعزيز الاستماع والتجربة العملية.';

    private const NEW_SUMMARY = 'تشير إجاباتك إلى أنك تفضّل رؤية المعلومات لتفهمها وتتذكرها. فالصور والرسوم والجداول والشرح المكتوب تساعدك على متابعة الأفكار بوضوح. ويمكنك الاستفادة من هذا التفضيل في التعلم والعمل وحياتك اليومية، مع الاستماع والتجربة العملية أيضًا.';

    /**
     * نصوص التقرير زي التصميم (Figma 4248:14747): عنوان كارت الاستراتيجيات واحد لكل الأنماط (الفاضي بياخد «كيف تستفيد من نمطك»)،
     * وملخص النمط البصري الجديد. بيتغير النص الأصلي بس، وأي نص اتعدل من لوحة الإدارة بيفضل زي ما هو.
     */
    public function up(): void
    {
        $assessment = Assessment::where('code', Assessment::PERCEPTUAL_STYLES)->first();
        if (! $assessment) {
            return;
        }

        ResultLevel::where('assessment_id', $assessment->id)->whereIn('strategies_title_ar', self::TITLES)->update(['strategies_title_ar' => null]);
        ResultLevel::where('assessment_id', $assessment->id)->where('code', 'visual')->where('summary_ar', self::OLD_SUMMARY)->update(['summary_ar' => self::NEW_SUMMARY]);
    }

    public function down(): void
    {
        // تعديل نصوص فقط: العناوين القديمة ممكن تتكتب من لوحة الإدارة
    }
};
