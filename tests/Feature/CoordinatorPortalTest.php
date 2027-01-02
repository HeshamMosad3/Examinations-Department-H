<?php

namespace Tests\Feature;

use App\Models\Coordinator;
use App\Models\TrainingNomination;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class CoordinatorPortalTest extends TestCase
{
    use RefreshDatabase;

    private function coordinator(?string $password = 'OldSecret1'): Coordinator
    {
        return Coordinator::create(['name' => 'منسق', 'email' => 'lead@example.com', 'password' => $password]);
    }

    private function token(Coordinator $coordinator): string
    {
        return Password::broker('coordinators')->createToken($coordinator);
    }

    private function mails(): int
    {
        return Mail::mailer('array')->getSymfonyTransport()->messages()->count();
    }

    public function test_coordinator_signs_in_and_out(): void
    {
        $this->coordinator();
        $this->get('/coordinator/login')->assertOk()->assertSee('تسجيل دخول المنسق');
        $this->post('/coordinator/login', ['email' => ' LEAD@example.com ', 'password' => 'OldSecret1'])->assertRedirect('/coordinator/dashboard');
        $this->assertAuthenticated('coordinator');
        $this->assertGuest('web');
        $this->get('/coordinator/login')->assertRedirect('/coordinator/dashboard');
        $this->get('/training-initiative')->assertSee('لوحة المنسق')->assertSee('تسجيل الخروج');

        $this->post('/coordinator/logout')->assertRedirect('/coordinator/login');
        $this->assertGuest('coordinator');
        $this->get('/training-initiative')->assertSee('/coordinator/login')->assertSee('دخول المنسق');
    }

    public function test_wrong_password_trainee_account_and_account_without_password_are_refused(): void
    {
        $this->coordinator(null);
        User::create(['name' => 'متدرب', 'email' => 'user@example.com', 'password' => 'OldSecret1']);

        foreach (['lead@example.com', 'user@example.com', 'nobody@example.com'] as $email) {
            $this->post('/coordinator/login', ['email' => $email, 'password' => 'OldSecret1'])->assertSessionHasErrors('password');
        }
        $this->assertGuest('coordinator');
    }

    public function test_password_is_created_once_from_the_link(): void
    {
        $coordinator = $this->coordinator(null);
        $token = $this->token($coordinator);
        $this->get($coordinator->passwordUrl($token))->assertOk()->assertSee('متطلبات كلمة المرور');

        $send = fn (string $password, ?string $confirm = null) => $this->post('/coordinator/create-password', [
            'token' => $token, 'email' => 'lead@example.com', 'password' => $password, 'password_confirmation' => $confirm ?? $password,
        ]);
        foreach (['Short1', 'lowercase1', 'UPPERCASE1'] as $weak) {
            $send($weak)->assertSessionHasErrors('password');
        }
        $send('NewSecret1', 'Other')->assertSessionHasErrors('password');
        $this->assertNull($coordinator->fresh()->password);

        $send('NewSecret1')->assertRedirect('/coordinator/password-created');
        $this->get('/coordinator/password-created')->assertOk()->assertSee('تم إنشاء كلمة المرور بنجاح!');
        $this->post('/coordinator/login', ['email' => 'lead@example.com', 'password' => 'NewSecret1'])->assertRedirect('/coordinator/dashboard');

        $send('Another1Secret')->assertRedirect('/coordinator/forgot-password');
        $this->assertTrue(password_verify('NewSecret1', $coordinator->fresh()->password));
    }

    public function test_expired_or_foreign_links_do_not_open(): void
    {
        $coordinator = $this->coordinator();
        $token = $this->token($coordinator);
        $this->get('/coordinator/create-password/wrong?email=lead@example.com')->assertRedirect('/coordinator/forgot-password');
        $this->get("/coordinator/create-password/{$token}?email=other@example.com")->assertRedirect('/coordinator/forgot-password');
        $this->travel(25)->hours();
        $this->get($coordinator->passwordUrl($token))->assertRedirect('/coordinator/forgot-password');
        $this->get('/coordinator/password-created')->assertRedirect('/coordinator/login');
    }

    public function test_forgot_password_answers_the_same_for_unknown_emails(): void
    {
        config(['mail.default' => 'array']);
        $this->coordinator();

        $this->post('/coordinator/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status')->assertSessionHasNoErrors();
        $this->assertSame(0, $this->mails());
        $this->post('/coordinator/forgot-password', ['email' => 'lead@example.com'])->assertSessionHas('status')->assertSessionHasNoErrors();
        $this->assertSame(1, $this->mails());
    }

    public function test_invite_command_needs_a_nomination(): void
    {
        config(['mail.default' => 'array']);
        $this->artisan('coordinator:invite', ['email' => 'lead@example.com'])->assertFailed();
        $this->assertSame(0, Coordinator::count());

        TrainingNomination::create(['entity_name' => 'جهة', 'coordinator_name' => 'سارة', 'email' => 'Lead@example.com', 'phone' => '+966555123456',
            'logo_path' => 'x', 'course_slug' => 'pmp', 'course_title' => 'PMP', 'entry_method' => 'manual']);
        $this->artisan('coordinator:invite', ['email' => 'lead@example.com'])->assertSuccessful();
        $this->assertDatabaseHas('coordinators', ['name' => 'سارة', 'email' => 'lead@example.com', 'password' => null]);
        $this->assertSame(1, $this->mails());
    }
}
