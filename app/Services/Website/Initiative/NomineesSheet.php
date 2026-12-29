<?php

namespace App\Services\Website\Initiative;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

/**
 * قراءة جدول المرشحين من ملف Excel (‎.xlsx) المرفوع في نموذج الترشيح الجماعي.
 * الأعمدة بتتعرف من عناوينها (صف العناوين هو أول صف فيه بيانات)، فترتيبها مش مهم.
 */
class NomineesSheet
{
    public const MAX_ROWS = 500;

    /** أكبر حجم للملف بعد فك الضغط (حماية من ملفات الضغط الخبيثة) */
    private const MAX_UNZIPPED = 20 * 1024 * 1024;

    /** عناوين الأعمدة في النموذج الجاهز (public/assets/website/files/nominees-template.xlsx) */
    public const COLUMNS = [
        'national_id' => 'رقم الهوية',
        'first_name' => 'الاسم الأول',
        'father_name' => 'الاسم الثاني',
        'grandfather_name' => 'الاسم الثالث',
        'last_name' => 'الاسم الأخير',
        'email' => 'البريد الإلكتروني',
        'phone' => 'رقم الجوال',
        'nationality' => 'الجنسية',
    ];

    /** عناوين تانية مقبولة لنفس العمود (النموذج القديم) */
    private const ALIASES = ['father_name' => 'اسم الأب', 'grandfather_name' => 'اسم الجد'];

    /** أعمدة ممكن الملف ميكونش فيها */
    private const OPTIONAL = ['nationality'];

    /**
     * @return array<int, array<string, string>> رقم الصف في الملف => بيانات المرشح
     *
     * @throws RuntimeException برسالة تتعرض للمستخدم
     */
    public function read(string $path): array
    {
        $rows = $this->rows($path);

        $columns = [];
        $nominees = [];
        foreach ($rows as $number => $cells) {
            $cells = array_filter(array_map('trim', $cells), fn ($v) => $v !== '');
            if (! $cells) {
                continue;
            }
            if (! $columns) {
                $columns = $this->columns($cells);
                continue;
            }
            $nominee = [];
            foreach ($columns as $field => $column) {
                $nominee[$field] = $cells[$column] ?? '';
            }
            if (implode('', $nominee) !== '') {
                $nominees[$number] = $nominee;
            }
            if (count($nominees) > self::MAX_ROWS) {
                throw new RuntimeException('الحد الأقصى ' . self::MAX_ROWS . ' موظف في الملف الواحد.');
            }
        }

        if (! $nominees) {
            throw new RuntimeException('الملف لا يحتوي على بيانات موظفين.');
        }

        return $nominees;
    }

    /** @return array<string, string> الحقل => حرف العمود */
    private function columns(array $header): array
    {
        $labels = array_map($this->label(...), $header);
        $columns = [];
        foreach (self::COLUMNS as $field => $label) {
            $names = array_map($this->label(...), array_filter([$label, self::ALIASES[$field] ?? null]));
            $column = array_key_first(array_intersect($labels, $names));
            if ($column === null && in_array($field, self::OPTIONAL, true)) {
                continue;
            }
            if ($column === null) {
                throw new RuntimeException('الملف لا يطابق النموذج الجاهز: عمود «' . $label . '» غير موجود.');
            }
            $columns[$field] = $column;
        }

        return $columns;
    }

    /** توحيد العنوان للمقارنة: من غير مسافات ولا أقواس، و«الاول» زي «الأول» */
    private function label(string $text): string
    {
        return preg_replace(['/\(.*?\)|[\s*]+/u', '/[أإآ]/u'], ['', 'ا'], $text);
    }

    /** @return array<int, array<string, string>> رقم الصف => [حرف العمود => القيمة] */
    private function rows(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('تعذّرت قراءة الملف. يرجى رفع ملف Excel بصيغة xlsx.');
        }

        try {
            $size = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $size += $zip->statIndex($i)['size'] ?? 0;
            }
            if ($size > self::MAX_UNZIPPED) {
                throw new RuntimeException('حجم الملف أكبر من المسموح.');
            }

            $sheet = $this->xml($zip, $this->firstSheet($zip));
            if (! $sheet) {
                throw new RuntimeException('تعذّرت قراءة الملف. يرجى رفع ملف Excel بصيغة xlsx.');
            }

            $strings = [];
            foreach ($this->xml($zip, 'xl/sharedStrings.xml')->si ?? [] as $si) {
                $strings[] = $this->text($si);
            }
        } finally {
            $zip->close();
        }

        $rows = [];
        $next = 1;
        foreach ($sheet->sheetData->row ?? [] as $row) {
            $number = (int) ($row['r'] ?? $next);
            $next = $number + 1;
            foreach ($row->c as $cell) {
                $column = preg_replace('/\d+/', '', (string) $cell['r']);
                $rows[$number][$column] = match ((string) $cell['t']) {
                    's' => $strings[(int) $cell->v] ?? '',
                    'inlineStr' => $this->text($cell->is),
                    'str' => (string) $cell->v,
                    default => $this->number((string) $cell->v),
                };
            }
        }

        return $rows;
    }

    /** مسار أول ورقة في الملف */
    private function firstSheet(ZipArchive $zip): string
    {
        $workbook = $this->xml($zip, 'xl/workbook.xml');
        $rels = $this->xml($zip, 'xl/_rels/workbook.xml.rels');
        $first = $workbook?->sheets?->sheet[0] ?? null;
        if ($first && $rels) {
            $id = (string) $first->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            foreach ($rels->Relationship as $rel) {
                if ((string) $rel['Id'] === $id) {
                    $target = (string) $rel['Target'];

                    return str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/' . $target;
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private function xml(ZipArchive $zip, string $name): ?SimpleXMLElement
    {
        $content = $zip->getFromName($name);
        // ملفات Excel مافيهاش DOCTYPE؛ وجوده معناه محاولة استغلال
        if ($content === false || stripos($content, '<!DOCTYPE') !== false) {
            return null;
        }

        return simplexml_load_string($content, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) ?: null;
    }

    private function text(SimpleXMLElement $node): string
    {
        if (isset($node->t)) {
            return (string) $node->t;
        }
        $text = '';
        foreach ($node->r as $run) {
            $text .= $run->t;
        }

        return $text;
    }

    /** الأرقام الطويلة ممكن تتحفظ بصيغة علمية (1.098765432E9) */
    private function number(string $value): string
    {
        return is_numeric($value) && ! ctype_digit($value) && floor((float) $value) == (float) $value
            ? number_format((float) $value, 0, '', '')
            : $value;
    }
}
