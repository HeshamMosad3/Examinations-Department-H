<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** منسق جهة في مبادرة التدريب للجميع (حارس coordinator) */
class Coordinator extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    /** حساب المنسق المكتوب في طلب الترشيح (بيتعمل من غير كلمة مرور لو مش موجود) */
    public static function forNomination(TrainingNomination $nomination): self
    {
        return self::firstOrCreate(['email' => mb_strtolower(trim($nomination->email))], ['name' => $nomination->coordinator_name]);
    }

    /** @return Builder<TrainingNomination> */
    public function nominations(): Builder
    {
        return TrainingNomination::forCoordinator($this);
    }

    public function setEmailAttribute(string $email): void
    {
        $this->attributes['email'] = mb_strtolower(trim($email));
    }

    public function passwordUrl(string $token): string
    {
        return route('coordinator.password.create', ['token' => $token, 'email' => $this->email]);
    }

    /** نفس الرابط لأول كلمة مرور ولـ«نسيت كلمة المرور؟» */
    public function sendPasswordResetNotification($token): void
    {
        $body = strtr(cms('coordinator.email.body', "مرحبًا :name،\n\nأنشئ كلمة مرور حساب المنسق في مبادرة التدريب للجميع من الرابط التالي:\n:link\n\nالرابط صالح لمدة 24 ساعة. إذا لم تطلب ذلك فتجاهل هذه الرسالة."), [
            ':name' => $this->name,
            ':link' => $this->passwordUrl($token),
        ]);

        try {
            Mail::raw($body, fn ($message) => $message->to($this->email)
                ->subject(cms('coordinator.email.subject', 'إنشاء كلمة مرور حساب المنسق — دار الرؤى')));
        } catch (\Throwable $e) {
            Log::error('Failed to send coordinator password link', ['coordinator' => $this->id, 'error' => $e->getMessage()]);
        }
    }
}
