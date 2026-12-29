<?php

namespace App\Support;

/** تنظيف الأرقام اللي بيكتبها المستخدم: أرقام عربية/فارسية ومسافات ومفتاح الدولة */
class ContactInput
{
    public static function digits(mixed $value): string
    {
        $value = is_scalar($value) ? (string) $value : '';
        $value = strtr($value, array_combine(mb_str_split('٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹'), str_split('01234567890123456789')));

        return preg_replace('/[\s\-()+]/u', '', $value);
    }

    /** جوال سعودي من غير مفتاح الدولة ولا الصفر: 5XXXXXXXX */
    public static function phone(mixed $value): string
    {
        return preg_replace('/^(?:00966|966)?0?(?=5)/', '', self::digits($value));
    }
}
