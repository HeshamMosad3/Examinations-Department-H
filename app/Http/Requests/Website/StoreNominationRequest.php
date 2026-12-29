<?php

namespace App\Http\Requests\Website;

use App\Services\Website\Initiative\NomineesSheet;
use App\Support\ContactInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/** نموذج الترشيح الجماعي: المرشحين إما مكتوبين في الصفحة أو جايين من ملف Excel، والاتنين بيعدوا على نفس القواعد */
class StoreNominationRequest extends FormRequest
{
    /** رقم كل مرشح في الملف (رقم الصف) أو في الصفحة (ترتيبه)، لرسائل الخطأ */
    private array $positions = [];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $nominees = [];
        if ($this->input('entry_method') === 'manual') {
            $nominees = array_values(array_filter((array) $this->input('nominees'), 'is_array'));
            $this->positions = array_map(fn ($i) => 'الموظف ' . ($i + 1), array_keys($nominees));
        } elseif ($this->input('entry_method') === 'file' && $this->sheetIsReadable()) {
            try {
                $rows = app(NomineesSheet::class)->read($this->file('nominees_file')->getRealPath());
            } catch (RuntimeException $e) {
                throw ValidationException::withMessages(['nominees_file' => $e->getMessage()]);
            }
            $nominees = array_values($rows);
            $this->positions = array_map(fn ($n) => 'الصف ' . $n, array_keys($rows));
        }

        $this->merge([
            'phone' => ContactInput::phone($this->input('phone')),
            'nominees' => array_map(fn ($n) => [
                'phone' => ContactInput::phone($n['phone'] ?? null),
                'national_id' => ContactInput::digits($n['national_id'] ?? null),
                'nationality' => ($n['nationality'] ?? '') === '' ? null : $n['nationality'],
            ] + $n, $nominees),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $name = ['required', 'string', 'max:100'];

        return [
            'entity_name' => ['required', 'string', 'max:255'],
            'coordinator_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'regex:/^5\d{8}$/'],
            'logo' => ['required', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'course' => ['required', 'string', Rule::in(array_column(require resource_path('data/courses.php'), 'slug'))],
            'entry_method' => ['required', Rule::in(['file', 'manual'])],
            'nominees_file' => ['exclude_unless:entry_method,file', 'required', 'file', 'mimes:xlsx', 'max:2048'],
            'nominees' => ['array', 'max:' . NomineesSheet::MAX_ROWS, Rule::requiredIf($this->input('entry_method') === 'manual')],
            'nominees.*.first_name' => $name,
            'nominees.*.father_name' => $name,
            'nominees.*.grandfather_name' => $name,
            'nominees.*.last_name' => $name,
            'nominees.*.national_id' => ['required', 'regex:/^\d{8,15}$/', 'distinct'],
            // ملف Excel ممكن ييجي من غير الجنسية
            'nominees.*.nationality' => [$this->input('entry_method') === 'manual' ? 'required' : 'nullable', 'string', 'max:60'],
            'nominees.*.email' => ['required', 'string', 'email', 'max:255'],
            'nominees.*.phone' => ['required', 'regex:/^5\d{8}$/'],
            'confirm' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':attribute مطلوب.',
            'email' => ':attribute غير صحيح.',
            'regex' => ':attribute غير صحيح.',
            'distinct' => ':attribute مكرر.',
            'string' => ':attribute غير صحيح.',
            'max.string' => ':attribute أطول من المسموح (:max حرفًا).',
            'in' => 'يرجى اختيار :attribute من القائمة.',
            'logo.mimes' => 'يرجى اختيار صورة بصيغة PNG أو JPG أو WebP.',
            'logo.max' => 'حجم الشعار أكبر من 2 ميجابايت.',
            'logo.uploaded' => 'تعذّر رفع الشعار. الحد الأقصى 2 ميجابايت.',
            'nominees_file.required' => 'يرجى رفع ملف المرشحين.',
            'nominees_file.mimes' => 'يرجى رفع ملف Excel بصيغة xlsx.',
            'nominees_file.max' => 'حجم الملف أكبر من 2 ميجابايت.',
            'nominees_file.uploaded' => 'تعذّر رفع الملف. الحد الأقصى 2 ميجابايت.',
            'entry_method.required' => 'يرجى اختيار طريقة إضافة المرشحين.',
            'nominees.required' => 'يرجى إضافة موظف واحد على الأقل.',
            'nominees.max' => 'الحد الأقصى ' . NomineesSheet::MAX_ROWS . ' موظف في الطلب الواحد.',
            'confirm.accepted' => 'يرجى تأكيد صحة البيانات.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        $attributes = [
            'entity_name' => 'اسم الجهة', 'coordinator_name' => 'اسم المنسق', 'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الجوال', 'logo' => 'شعار الجهة', 'course' => 'الدورة',
        ];
        // الأسماء زي ما هي مكتوبة قدام المستخدم: عناوين الملف أو حقول الصفحة
        $labels = $this->input('entry_method') === 'manual'
            ? array_replace(NomineesSheet::COLUMNS, ['father_name' => 'اسم الأب', 'grandfather_name' => 'اسم الجد'])
            : NomineesSheet::COLUMNS;
        foreach ($this->positions as $i => $position) {
            foreach ($labels as $field => $label) {
                $attributes["nominees.$i.$field"] = $position . ': ' . $label;
            }
        }

        return $attributes;
    }

    private function sheetIsReadable(): bool
    {
        $file = $this->file('nominees_file');

        // الملف غير الصالح (نوعه أو حجمه) بيترفض برسالته من rules() من غير ما نفتحه
        return $file instanceof \Illuminate\Http\UploadedFile && $file->isValid()
            && $file->getSize() <= 2048 * 1024 && $file->guessExtension() === 'xlsx';
    }
}
