<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email, string $password = 'Old@2026!', string $status = 'active'): User
    {
        return User::create([
            'full_name' => 'مستخدم اختبار',
            'email' => $email,
            'phone' => '0100000'.random_int(1000, 9999),
            'password_hash' => Hash::make($password),
            'role' => 'worker',
            'status' => $status,
        ]);
    }

    /** يطلب رابط الاستعادة ويرجّع التوكن الصريح من الإشعار. */
    private function requestToken(User $user): ?string
    {
        Notification::fake();

        $this->post('/forgot-password', ['email' => $user->email])->assertRedirect();

        $token = null;

        Notification::assertSentTo($user, ResetPasswordLink::class, function (ResetPasswordLink $notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        return $token;
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get('/forgot-password')->assertOk()->assertSee('استعادة كلمة المرور');
    }

    public function test_reset_link_is_stored_hashed_and_not_in_plain_text(): void
    {
        $user = $this->makeUser('hash@woodfactory.local');
        $token = $this->requestToken($user);

        $this->assertNotNull($token);

        $row = DB::table('password_reset_tokens')->where('email', $user->email)->first();
        $this->assertNotNull($row);
        $this->assertSame(hash('sha256', $token), $row->token);
        $this->assertNotSame($token, $row->token);
    }

    public function test_unknown_email_gets_the_same_answer_and_no_notification(): void
    {
        Notification::fake();

        $response = $this->post('/forgot-password', ['email' => 'nobody@woodfactory.local']);

        $response->assertRedirect();
        $response->assertSessionHas('status');
        Notification::assertNothingSent();
        $this->assertSame(0, DB::table('password_reset_tokens')->count());
    }

    public function test_inactive_account_does_not_get_a_link(): void
    {
        Notification::fake();
        $user = $this->makeUser('inactive@woodfactory.local', 'Old@2026!', 'inactive');

        $this->post('/forgot-password', ['email' => $user->email])->assertRedirect()->assertSessionHas('status');

        Notification::assertNothingSent();
        $this->assertSame(0, DB::table('password_reset_tokens')->count());
    }

    public function test_reset_page_renders_with_token(): void
    {
        $this->get('/reset-password/abc123?email=a@woodfactory.local')
            ->assertOk()
            ->assertSee('تعيين كلمة مرور جديدة');
    }

    public function test_valid_token_changes_the_password_and_the_new_one_works(): void
    {
        $user = $this->makeUser('change@woodfactory.local');
        $token = $this->requestToken($user);

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('status');

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass@2026', $user->password_hash));
        $this->assertFalse(Hash::check('Old@2026!', $user->password_hash));

        // الدخول بكلمة المرور الجديدة يشتغل
        $this->post('/login', ['email' => $user->email, 'password' => 'NewPass@2026'])
            ->assertRedirect(route('worker-home'));

        // والدخول بكلمة المرور القديمة مرفوض
        $this->post('/logout');
        $this->post('/login', ['email' => $user->email, 'password' => 'Old@2026!'])
            ->assertSessionHasErrors('identifier');
    }

    public function test_token_cannot_be_used_twice(): void
    {
        $user = $this->makeUser('once@woodfactory.local');
        $token = $this->requestToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ])->assertRedirect('/login');

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'Third@2026x',
            'password_confirmation' => 'Third@2026x',
        ])->assertSessionHasErrors('token');

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass@2026', $user->password_hash));
        $this->assertSame(0, DB::table('password_reset_tokens')->count());
    }

    public function test_expired_token_is_refused(): void
    {
        $user = $this->makeUser('expired@woodfactory.local');
        $token = $this->requestToken($user);

        DB::table('password_reset_tokens')->where('email', $user->email)
            ->update(['created_at' => now()->subMinutes(61)]);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ])->assertSessionHasErrors('token');

        $user->refresh();
        $this->assertTrue(Hash::check('Old@2026!', $user->password_hash));
    }

    public function test_wrong_token_is_refused(): void
    {
        $user = $this->makeUser('wrong@woodfactory.local');
        $this->requestToken($user);

        $this->post('/reset-password', [
            'token' => str_repeat('a', 64),
            'email' => $user->email,
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ])->assertSessionHasErrors('token');

        $user->refresh();
        $this->assertTrue(Hash::check('Old@2026!', $user->password_hash));
    }

    public function test_weak_password_is_rejected(): void
    {
        $user = $this->makeUser('weak@woodfactory.local');
        $token = $this->requestToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertSessionHasErrors('password');

        $user->refresh();
        $this->assertTrue(Hash::check('Old@2026!', $user->password_hash));
    }

    public function test_reset_email_contains_a_working_link(): void
    {
        $user = $this->makeUser('mail@woodfactory.local');

        $html = (new ResetPasswordLink('plain-token-value', $user->email))->toMail($user)->render();

        $this->assertStringContainsString('/reset-password/plain-token-value', $html);
        $this->assertStringContainsString(urlencode($user->email), $html);
        $this->assertStringContainsString('إعادة تعيين كلمة المرور', $html);
    }
}
