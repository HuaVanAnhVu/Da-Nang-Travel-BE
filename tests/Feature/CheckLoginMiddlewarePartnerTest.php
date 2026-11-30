<?php

namespace Tests\Feature;

use App\Http\Middleware\checkLoginMiddleWare;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckLoginMiddlewarePartnerTest extends TestCase
{
    protected checkLoginMiddleWare $middleware;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kltnt_12',
            'database.connections.mysql.username' => 'root',
            'database.connections.mysql.password' => '',
        ]);
        $this->middleware = new checkLoginMiddleWare;
    }

    /**
     * Test 1: Unauthenticated request rejection.
     */
    public function test_unauthenticated_request_is_rejected(): void
    {
        Auth::guard('sanctum')->forgetUser();
        $request = Request::create('/api/doi-tac/test', 'GET');

        $response = $this->middleware->handle($request, function () {
            return response()->json(['status' => 1, 'message' => 'Passed']);
        });

        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals(0, $data['status']);
        $this->assertEquals('Bạn chưa đăng nhập', $data['message']);
    }

    /**
     * Test 2: Authenticated active partner role resolution ($maChucVu = 2) and RBAC permission grant.
     */
    public function test_authenticated_partner_role_resolution_allows_permitted_function(): void
    {
        $partnerUser = NguoiDung::find('ND11');
        $this->assertNotNull($partnerUser);

        Auth::guard('sanctum')->setUser($partnerUser);
        $request = Request::create('/api/doi-tac/tour/get-data', 'GET');

        // Function 15 is granted to partner role (ma_chuc_vu: 2) in ChucVuChucNangSeeder
        $response = $this->middleware->handle($request, function () {
            return response()->json(['status' => 1, 'message' => 'Passed']);
        }, 15);

        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals(1, $data['status']);
        $this->assertEquals('Passed', $data['message']);
    }

    /**
     * Test 3: Authenticated active partner is denied access to forbidden function.
     */
    public function test_authenticated_partner_denied_for_forbidden_function(): void
    {
        $partnerUser = NguoiDung::find('ND11');
        Auth::guard('sanctum')->setUser($partnerUser);
        $request = Request::create('/api/admin/users', 'GET');

        // Function 1 is admin-only, not in partner permissions
        $response = $this->middleware->handle($request, function () {
            return response()->json(['status' => 1, 'message' => 'Passed']);
        }, 1);

        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals(0, $data['status']);
        $this->assertEquals('Bạn không có quyền thực hiện chức năng này', $data['message']);
    }

    /**
     * Test 4: Unapproved partner request is rejected.
     */
    public function test_unapproved_partner_is_rejected(): void
    {
        $partnerUser = NguoiDung::find('ND11');
        $hoSo = HoSoDoiTac::where('ma_nguoi_dai_dien', 'ND11')->first();
        $this->assertNotNull($hoSo);
        $originalStatus = $hoSo->trang_thai_duyet;

        try {
            $hoSo->trang_thai_duyet = 'cho_duyet';
            $hoSo->save();

            Auth::guard('sanctum')->setUser($partnerUser);
            $request = Request::create('/api/doi-tac/test', 'GET');

            $response = $this->middleware->handle($request, function () {
                return response()->json(['status' => 1, 'message' => 'Passed']);
            }, 15);

            $this->assertEquals(200, $response->getStatusCode());
            $data = json_decode($response->getContent(), true);
            $this->assertEquals(0, $data['status']);
            $this->assertEquals('Tài khoản đối tác chưa được phê duyệt hoặc đang bị tạm khóa', $data['message']);
        } finally {
            $hoSo->trang_thai_duyet = $originalStatus;
            $hoSo->save();
        }
    }

    /**
     * Test 5: Deactivated partner profile is rejected.
     */
    public function test_deactivated_partner_is_rejected(): void
    {
        $partnerUser = NguoiDung::find('ND11');
        $hoSo = HoSoDoiTac::where('ma_nguoi_dai_dien', 'ND11')->first();
        $this->assertNotNull($hoSo);
        $originalTrangThai = $hoSo->trang_thai;

        try {
            $hoSo->trang_thai = 0;
            $hoSo->save();

            Auth::guard('sanctum')->setUser($partnerUser);
            $request = Request::create('/api/doi-tac/test', 'GET');

            $response = $this->middleware->handle($request, function () {
                return response()->json(['status' => 1, 'message' => 'Passed']);
            }, 15);

            $this->assertEquals(200, $response->getStatusCode());
            $data = json_decode($response->getContent(), true);
            $this->assertEquals(0, $data['status']);
            $this->assertEquals('Tài khoản đối tác chưa được phê duyệt hoặc đang bị tạm khóa', $data['message']);
        } finally {
            $hoSo->trang_thai = $originalTrangThai;
            $hoSo->save();
        }
    }

    /**
     * Test 6: Deactivated user account is rejected before partner check.
     */
    public function test_deactivated_user_account_is_rejected(): void
    {
        $partnerUser = NguoiDung::find('ND11');
        $this->assertNotNull($partnerUser);
        $originalTrangThai = $partnerUser->trang_thai;

        try {
            $partnerUser->trang_thai = 0;
            $partnerUser->save();

            Auth::guard('sanctum')->setUser($partnerUser);
            $request = Request::create('/api/doi-tac/test', 'GET');

            $response = $this->middleware->handle($request, function () {
                return response()->json(['status' => 1, 'message' => 'Passed']);
            }, 15);

            $this->assertEquals(200, $response->getStatusCode());
            $data = json_decode($response->getContent(), true);
            $this->assertEquals(0, $data['status']);
            $this->assertEquals('Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ ban quản trị!', $data['message']);
        } finally {
            $partnerUser->trang_thai = $originalTrangThai;
            $partnerUser->save();
        }
    }

    /**
     * Test 7: HTTP Route integration test with Sanctum actingAs and checkLogin:15 middleware.
     */
    public function test_route_with_checklogin_middleware_and_acting_as_partner(): void
    {
        $partnerUser = NguoiDung::find('ND11');
        Sanctum::actingAs($partnerUser);

        Route::get('/api/test-partner-route', function () {
            return response()->json(['status' => 1, 'message' => 'Tour data access granted']);
        })->middleware('checkLogin:15');

        $response = $this->getJson('/api/test-partner-route');
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 1,
            'message' => 'Tour data access granted',
        ]);
    }

    /**
     * Test 8: HTTP Route integration test where partner is denied access on checkLogin:1 (admin only).
     */
    public function test_route_with_checklogin_middleware_partner_denied_for_admin_function(): void
    {
        $partnerUser = NguoiDung::find('ND11');
        Sanctum::actingAs($partnerUser);

        Route::get('/api/test-admin-route', function () {
            return response()->json(['status' => 1, 'message' => 'Admin data access granted']);
        })->middleware('checkLogin:1');

        $response = $this->getJson('/api/test-admin-route');
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 0,
            'message' => 'Bạn không có quyền thực hiện chức năng này',
        ]);
    }
}
