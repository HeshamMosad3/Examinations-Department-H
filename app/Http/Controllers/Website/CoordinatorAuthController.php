<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Coordinator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** بوابة المنسقين: الدخول، وإنشاء كلمة المرور من رابط خاص على البريد */
class CoordinatorAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('website.coordinator.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $this->withEmail($request, ['password' => ['required', 'string']]);

        if (! Auth::guard('coordinator')->attempt($credentials)) {
            return back()->withErrors(['password' => cms('coordinator.login.failed', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.')])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('coordinator.dashboard'));
    }

    public function showForgot(): View
    {
        return view('website.coordinator.forgot');
    }

    /** نفس الرد لأي بريد، والإرسال بعد الرد: مفيش طريقة يتعرف بيها مين عنده حساب */
    public function sendLink(Request $request): RedirectResponse
    {
        $credentials = $this->withEmail($request);
        defer(fn () => Password::broker('coordinators')->sendResetLink($credentials));

        return back()->with('status', cms('coordinator.forgot.sent', 'إذا كان البريد مسجلًا لدينا كمنسق فستصلك رسالة بها رابط إنشاء كلمة المرور.'));
    }

    public function showCreatePassword(Request $request, string $token): View|RedirectResponse
    {
        $email = mb_strtolower((string) $request->string('email'));
        $coordinator = Password::broker('coordinators')->getUser(['email' => $email]);

        if (! $coordinator || ! Password::broker('coordinators')->tokenExists($coordinator, $token)) {
            return $this->expiredLink();
        }

        return view('website.coordinator.create-password', ['token' => $token, 'email' => $email]);
    }

    public function createPassword(Request $request): RedirectResponse
    {
        $credentials = $this->withEmail($request, [
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'confirmed'],
        ]);

        $status = Password::broker('coordinators')->reset(
            $credentials + ['password_confirmation' => $request->input('password_confirmation')],
            // A new remember token signs out "remember me" cookies on other devices
            fn (Coordinator $coordinator, string $password) => $coordinator
                ->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save()
        );

        return $status === Password::PasswordReset
            ? redirect()->route('coordinator.password.created')->with('coordinator_password_created', true)
            : $this->expiredLink();
    }

    public function showCreated(Request $request): View|RedirectResponse
    {
        return $request->session()->get('coordinator_password_created')
            ? view('website.coordinator.password-created')
            : redirect()->route('coordinator.login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('coordinator')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('coordinator.login');
    }

    /** @return array<string, string> */
    private function withEmail(Request $request, array $rules = []): array
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->string('email')))]);

        return $request->validate(['email' => ['required', 'email']] + $rules, [
            'email.required' => cms('coordinator.validation.email_required', 'البريد الإلكتروني مطلوب.'),
            'email.email' => cms('coordinator.validation.email', 'يرجى إدخال بريد إلكتروني صحيح.'),
            'password.required' => cms('coordinator.validation.password_required', 'كلمة المرور مطلوبة.'),
            'password.min' => cms('coordinator.validation.password_min', 'يجب أن تكون كلمة المرور ٨ أحرف على الأقل.'),
            'password.regex' => cms('coordinator.validation.password_letters', 'يجب أن تحتوي كلمة المرور على حرف إنجليزي كبير وحرف صغير على الأقل.'),
            'password.confirmed' => cms('coordinator.validation.password_mismatch', 'كلمة المرور وتأكيدها غير متطابقين.'),
        ]);
    }

    private function expiredLink(): RedirectResponse
    {
        return redirect()->route('coordinator.password.forgot')
            ->withErrors(['email' => cms('coordinator.create.expired', 'انتهت صلاحية الرابط أو سبق استخدامه. اطلب رابطًا جديدًا.')]);
    }
}
