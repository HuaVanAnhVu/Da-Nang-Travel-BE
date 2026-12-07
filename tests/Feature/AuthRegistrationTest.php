<?php

namespace Tests\Feature;

use App\Models\NguoiDung;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\PersonalAccessToken;
use RuntimeException;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    /** @var array<int, string> */
    protected array $testEmails = [];

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kltnt_12',
            'database.connections.mysql.username' => 'root',
            'database.connections.mysql.password' => '',
        ]);
        DB::reconnect('mysql');
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (!empty($this->testEmails)) {
            $ids = NguoiDung::withTrashed()
                ->whereIn('email', $this->testEmails)
                ->pluck('ma_nguoi_dung')
                ->all();
            if (!empty($ids)) {
                PersonalAccessToken::whereIn('tokenable_id', $ids)->delete();
                NguoiDung::withTrashed()->whereIn('ma_nguoi_dung', $ids)->forceDelete();
            }
            $this->testEmails = [];
        }

        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        parent::tearDown();
    }

    public function test_new_user_registration_otp_activation_and_login_flow(): void
    {
        Mail::fake();

        $rawEmail = '  NewRegUser_' . uniqid() . '@Gmail.com ';
        $normalizedEmail = strtolower(trim($rawEmail));
        $this->testEmails[] = $normalizedEmail;

        $regRes = $this->postJson('/api/dang-ky', [
            'ho_va_ten'     => '  Nguyễn Đăng Ký Mới  ',
            'email'         => $rawEmail,
            'so_dien_thoai' => '0905 888 777',
            'mat_khau'      => 'MatKhau@123',
            'xac_nhan_mk'   => 'MatKhau@123',
        ])->assertStatus(200);

        $regJson = $regRes->json();
        $this->assertSame(1, $regJson['status']);
        $this->assertTrue($regJson['require_verification']);
        $this->assertFalse($regJson['auto_activated']);
        $this->assertSame($normalizedEmail, $regJson['email']);
        $this->assertArrayNotHasKey('ma_xac_thuc', $regJson);
        $this->assertArrayNotHasKey('otp', $regJson);

        $user = NguoiDung::where('email', $normalizedEmail)->first();
        $this->assertNotNull($user);
        $this->assertStringStartsWith('ND', (string) $user->ma_nguoi_dung);
        $this->assertSame('0905888777', $user->so_dien_thoai);
        $this->assertSame(0, (int) $user->is_kich_hoat);
        $this->assertSame(8, strlen((string) $user->ma_xac_thuc));

        // Kích hoạt bằng mã 8 chữ số
        $this->postJson('/api/xac-thuc', [
            'email'       => $normalizedEmail,
            'ma_xac_thuc' => $user->ma_xac_thuc,
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);

        $user->refresh();
        $this->assertSame(1, (int) $user->is_kich_hoat);
        $this->assertNull($user->ma_xac_thuc);

        // Đăng nhập sau kích hoạt & kiểm tra token
        $loginRes = $this->postJson('/api/dang-nhap', [
            'email'    => $normalizedEmail,
            'mat_khau' => 'MatKhau@123',
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);

        $token = $loginRes->json('token');
        $this->assertNotEmpty($token);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/kiem-tra-dang-nhap')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonPath('nguoi_dung.email', $normalizedEmail);
    }

    public function test_re_registering_unactivated_account_updates_password_and_resends_otp(): void
    {
        Mail::fake();

        $email = 'retry_unverified_' . uniqid() . '@gmail.com';
        $this->testEmails[] = $email;

        $this->postJson('/api/dang-ky', [
            'ho_va_ten'   => 'Lần Một',
            'email'       => $email,
            'mat_khau'    => 'OldPass123',
            'xac_nhan_mk' => 'OldPass123',
        ])->assertStatus(200)->assertJsonPath('status', 1);

        $firstUser = NguoiDung::where('email', $email)->firstOrFail();
        $firstCode = $firstUser->ma_nguoi_dung;

        // Đăng ký lại khi chưa kích hoạt -> không bị chặn 422 unique, cập nhật mật khẩu mới & OTP mới
        $this->postJson('/api/dang-ky', [
            'ho_va_ten'   => 'Lần Hai Cập Nhật',
            'email'       => $email,
            'mat_khau'    => 'NewPass456',
            'xac_nhan_mk' => 'NewPass456',
        ])->assertStatus(200)->assertJsonPath('status', 1);

        $updatedUser = NguoiDung::where('email', $email)->firstOrFail();
        $this->assertSame($firstCode, $updatedUser->ma_nguoi_dung);
        $this->assertSame('Lần Hai Cập Nhật', $updatedUser->ho_va_ten);

        $this->postJson('/api/xac-thuc', [
            'email'       => $email,
            'ma_xac_thuc' => $updatedUser->ma_xac_thuc,
        ])->assertStatus(200)->assertJsonPath('status', 1);

        $this->postJson('/api/dang-nhap', [
            'email'    => $email,
            'mat_khau' => 'NewPass456',
        ])->assertStatus(200)->assertJsonPath('status', 1);
    }

    public function test_re_registering_soft_deleted_account_restores_without_duplicate_key_error(): void
    {
        Mail::fake();

        $email = 'soft_deleted_' . uniqid() . '@gmail.com';
        $this->testEmails[] = $email;

        $trashedUser = NguoiDung::create([
            'ho_va_ten'    => 'Tài Khoản Xóa Mềm',
            'email'        => $email,
            'mat_khau'     => bcrypt('123456'),
            'trang_thai'   => 1,
            'is_kich_hoat' => 1,
        ]);
        $trashedUser->delete();
        $this->assertTrue($trashedUser->trashed());

        $this->postJson('/api/dang-ky', [
            'ho_va_ten'   => 'Khôi Phục Đăng Ký',
            'email'       => $email,
            'mat_khau'    => 'FreshPass789',
            'xac_nhan_mk' => 'FreshPass789',
        ])->assertStatus(200)->assertJsonPath('status', 1);

        $restored = NguoiDung::where('email', $email)->first();
        $this->assertNotNull($restored);
        $this->assertFalse($restored->trashed());
        $this->assertSame(0, (int) $restored->is_kich_hoat);
    }

    public function test_already_activated_email_cannot_be_overwritten_by_registration(): void
    {
        Mail::fake();

        $email = 'active_existing_' . uniqid() . '@gmail.com';
        $this->testEmails[] = $email;

        NguoiDung::create([
            'ho_va_ten'    => 'Đã Kích Hoạt',
            'email'        => $email,
            'mat_khau'     => bcrypt('Secret123'),
            'trang_thai'   => 1,
            'is_kich_hoat' => 1,
        ]);

        $this->postJson('/api/dang-ky', [
            'ho_va_ten'   => 'Người Khác',
            'email'       => $email,
            'mat_khau'    => 'Another123',
            'xac_nhan_mk' => 'Another123',
        ])->assertStatus(200)
          ->assertJsonPath('status', 0)
          ->assertJsonPath('already_registered', true);
    }

    public function test_registration_auto_activates_gracefully_when_smtp_fails(): void
    {
        Mail::shouldReceive('send')
            ->once()
            ->andThrow(new RuntimeException('Connection could not be established with host smtp.gmail.com:587'));

        $email = 'smtp_fallback_' . uniqid() . '@gmail.com';
        $this->testEmails[] = $email;

        $res = $this->postJson('/api/dang-ky', [
            'ho_va_ten'   => 'Người Dùng Deploy Cloud',
            'email'       => $email,
            'mat_khau'    => 'CloudPass123',
            'xac_nhan_mk' => 'CloudPass123',
        ])->assertStatus(200);

        $json = $res->json();
        $this->assertSame(1, $json['status']);
        $this->assertTrue($json['auto_activated']);
        $this->assertFalse($json['require_verification']);
        $this->assertArrayNotHasKey('ma_xac_thuc', $json);

        $user = NguoiDung::where('email', $email)->firstOrFail();
        $this->assertSame(1, (int) $user->is_kich_hoat);
        $this->assertNull($user->ma_xac_thuc);

        // Đăng nhập được ngay lập tức không bị kẹt ở màn hình OTP
        $this->postJson('/api/dang-nhap', [
            'email'    => $email,
            'mat_khau' => 'CloudPass123',
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);
    }
}
