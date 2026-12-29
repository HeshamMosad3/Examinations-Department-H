<?php

namespace App\Console\Commands;

use App\Models\Coordinator;
use App\Models\TrainingNomination;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;

class InviteCoordinator extends Command
{
    protected $signature = 'coordinator:invite {email : البريد المكتوب في طلب الترشيح}';

    protected $description = 'ينشئ حساب منسق من طلب الترشيح ويرسل له رابط إنشاء كلمة المرور';

    public function handle(): int
    {
        $email = mb_strtolower(trim($this->argument('email')));
        $nomination = TrainingNomination::whereRaw('lower(email) = ?', [$email])->latest('id')->first();

        if (! $nomination) {
            $this->error('لا يوجد طلب ترشيح بهذا البريد.');

            return self::FAILURE;
        }

        $coordinator = Coordinator::forNomination($nomination);
        $token = Password::broker('coordinators')->createToken($coordinator);
        $coordinator->sendPasswordResetNotification($token);
        $this->info("تم إرسال رابط إنشاء كلمة المرور إلى {$email}");

        if (app()->isLocal()) {
            $this->line($coordinator->passwordUrl($token)); // مفيش بريد حقيقي محليًا
        }

        return self::SUCCESS;
    }
}
