<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichKhoiHanhSeeder extends Seeder
{
    public function run(): void
    {
        $today = \Carbon\Carbon::today();
        $lichs = [
            [
                'ma_lich_khoi_hanh'     => 'LKH01',
                'ma_tour'               => 'TOUR01',
                'ngay_khoi_hanh'        => $today->copy()->subDays(17)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(17)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 26,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH02',
                'ma_tour'               => 'TOUR01',
                'ngay_khoi_hanh'        => $today->copy()->subDays(10)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(10)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 30,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH03',
                'ma_tour'               => 'TOUR02',
                'ngay_khoi_hanh'        => $today->copy()->subDays(15)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(15)->toDateString(),
                'gio_khoi_hanh'         => '14:30:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 20,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH04',
                'ma_tour'               => 'TOUR03',
                'ngay_khoi_hanh'        => $today->copy()->subDays(12)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(12)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 50,
                'so_cho_con_lai'        => 45,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH05',
                'ma_tour'               => 'TOUR04',
                'ngay_khoi_hanh'        => $today->copy()->subDays(17)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(17)->toDateString(),
                'gio_khoi_hanh'         => '19:30:00',
                'tong_so_cho'           => 40,
                'so_cho_con_lai'        => 32,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH06',
                'ma_tour'               => 'TOUR05',
                'ngay_khoi_hanh'        => $today->copy()->subDays(11)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(11)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 18,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH07',
                'ma_tour'               => 'TOUR06',
                'ngay_khoi_hanh'        => $today->copy()->subDays(9)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(9)->toDateString(),
                'gio_khoi_hanh'         => '07:45:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 22,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH08',
                'ma_tour'               => 'TOUR07',
                'ngay_khoi_hanh'        => $today->copy()->subDays(7)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(7)->toDateString(),
                'gio_khoi_hanh'         => '06:30:00',
                'tong_so_cho'           => 15,
                'so_cho_con_lai'        => 12,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH09',
                'ma_tour'               => 'TOUR08',
                'ngay_khoi_hanh'        => $today->copy()->subDays(6)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(6)->toDateString(),
                'gio_khoi_hanh'         => '05:30:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 16,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH10',
                'ma_tour'               => 'TOUR09',
                'ngay_khoi_hanh'        => $today->copy()->subDays(5)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(5)->toDateString(),
                'gio_khoi_hanh'         => '09:00:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 25,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH11',
                'ma_tour'               => 'TOUR10',
                'ngay_khoi_hanh'        => $today->copy()->subDays(4)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(4)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 12,
                'so_cho_con_lai'        => 8,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH12',
                'ma_tour'               => 'TOUR11',
                'ngay_khoi_hanh'        => $today->copy()->subDays(3)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(3)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 20,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH13',
                'ma_tour'               => 'TOUR12',
                'ngay_khoi_hanh'        => $today->copy()->subDays(3)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(3)->toDateString(),
                'gio_khoi_hanh'         => '17:30:00',
                'tong_so_cho'           => 35,
                'so_cho_con_lai'        => 28,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH14',
                'ma_tour'               => 'TOUR13',
                'ngay_khoi_hanh'        => $today->copy()->subDays(2)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(2)->toDateString(),
                'gio_khoi_hanh'         => '06:00:00',
                'tong_so_cho'           => 15,
                'so_cho_con_lai'        => 10,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH15',
                'ma_tour'               => 'TOUR14',
                'ngay_khoi_hanh'        => $today->copy()->subDays(2)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(2)->toDateString(),
                'gio_khoi_hanh'         => '16:30:00',
                'tong_so_cho'           => 40,
                'so_cho_con_lai'        => 32,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH16',
                'ma_tour'               => 'TOUR15',
                'ngay_khoi_hanh'        => $today->copy()->subDays(1)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(1)->toDateString(),
                'gio_khoi_hanh'         => '10:00:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 15,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH17',
                'ma_tour'               => 'TOUR16',
                'ngay_khoi_hanh'        => $today->copy()->subDays(1)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(1)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 22,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH18',
                'ma_tour'               => 'TOUR17',
                'ngay_khoi_hanh'        => $today->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->toDateString(),
                'gio_khoi_hanh'         => '08:30:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 19,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH19',
                'ma_tour'               => 'TOUR18',
                'ngay_khoi_hanh'        => $today->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->toDateString(),
                'gio_khoi_hanh'         => '05:00:00',
                'tong_so_cho'           => 15,
                'so_cho_con_lai'        => 11,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH20',
                'ma_tour'               => 'TOUR19',
                'ngay_khoi_hanh'        => $today->copy()->addDays(1)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->addDays(1)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 18,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH21',
                'ma_tour'               => 'TOUR20',
                'ngay_khoi_hanh'        => $today->copy()->addDays(1)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->addDays(1)->toDateString(),
                'gio_khoi_hanh'         => '08:30:00',
                'tong_so_cho'           => 12,
                'so_cho_con_lai'        => 7,
                'trang_thai'            => 'mo_ban',
            ],
            // Thêm các lịch khởi hành đa dạng phục vụ thống kê theo tuần, tháng và quý
            [
                'ma_lich_khoi_hanh'     => 'LKH22',
                'ma_tour'               => 'TOUR01', // Tour 1 - Đối tác 1 (Việt Discovery)
                'ngay_khoi_hanh'        => $today->copy()->subDays(43)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(43)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 4,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH23',
                'ma_tour'               => 'TOUR01', // Tour 1 - Đối tác 1 (Việt Discovery)
                'ngay_khoi_hanh'        => $today->copy()->subDays(33)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(33)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 35,
                'so_cho_con_lai'        => 2,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH24',
                'ma_tour'               => 'TOUR01', // Tour 1 - Đối tác 1 (Việt Discovery)
                'ngay_khoi_hanh'        => $today->copy()->subDays(22)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(22)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 0,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH25',
                'ma_tour'               => 'TOUR11', // Tour 11 - Đối tác 1 (Việt Discovery)
                'ngay_khoi_hanh'        => $today->copy()->subDays(38)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(38)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 3,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH26',
                'ma_tour'               => 'TOUR11', // Tour 11 - Đối tác 1 (Việt Discovery)
                'ngay_khoi_hanh'        => $today->copy()->subDays(15)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(15)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 5,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH27',
                'ma_tour'               => 'TOUR21', // Tour 21 - Đối tác 1 (Việt Discovery)
                'ngay_khoi_hanh'        => $today->copy()->subDays(12)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(12)->toDateString(),
                'gio_khoi_hanh'         => '09:00:00',
                'tong_so_cho'           => 6,
                'so_cho_con_lai'        => 1,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH28',
                'ma_tour'               => 'TOUR22', // Tour 22 - Đối tác 1 (Việt Discovery)
                'ngay_khoi_hanh'        => $today->copy()->subDays(11)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(11)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 6,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH29',
                'ma_tour'               => 'TOUR02', // Tour 2 - Đối tác 2 (Sài Gòn Tourist)
                'ngay_khoi_hanh'        => $today->copy()->subDays(40)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(40)->toDateString(),
                'gio_khoi_hanh'         => '14:00:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 5,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH30',
                'ma_tour'               => 'TOUR02', // Tour 2 - Đối tác 2 (Sài Gòn Tourist)
                'ngay_khoi_hanh'        => $today->copy()->subDays(25)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(25)->toDateString(),
                'gio_khoi_hanh'         => '14:00:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 4,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH31',
                'ma_tour'               => 'TOUR12', // Tour 12 - Đối tác 2 (Sài Gòn Tourist)
                'ngay_khoi_hanh'        => $today->copy()->subDays(30)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(30)->toDateString(),
                'gio_khoi_hanh'         => '18:00:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 2,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH32',
                'ma_tour'               => 'TOUR12', // Tour 12 - Đối tác 2 (Sài Gòn Tourist)
                'ngay_khoi_hanh'        => $today->copy()->subDays(13)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(13)->toDateString(),
                'gio_khoi_hanh'         => '18:00:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 8,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH33',
                'ma_tour'               => 'TOUR23', // Tour 23 - Đối tác 2 (Sài Gòn Tourist)
                'ngay_khoi_hanh'        => $today->copy()->subDays(9)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(9)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 12,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH34',
                'ma_tour'               => 'TOUR24', // Tour 24 - Đối tác 2 (Sài Gòn Tourist)
                'ngay_khoi_hanh'        => $today->copy()->subDays(7)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(7)->toDateString(),
                'gio_khoi_hanh'         => '15:00:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 7,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH35',
                'ma_tour'               => 'TOUR03', // Tour 3 - Đối tác 3 (Sun World)
                'ngay_khoi_hanh'        => $today->copy()->subDays(36)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(36)->toDateString(),
                'gio_khoi_hanh'         => '08:30:00',
                'tong_so_cho'           => 50,
                'so_cho_con_lai'        => 8,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH36',
                'ma_tour'               => 'TOUR25', // Tour 25 - Đối tác 3 (Sun World)
                'ngay_khoi_hanh'        => $today->copy()->subDays(12)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(12)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 4,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH37',
                'ma_tour'               => 'TOUR04', // Tour 4 - Đối tác 4 (Danang River Cruise)
                'ngay_khoi_hanh'        => $today->copy()->subDays(28)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(28)->toDateString(),
                'gio_khoi_hanh'         => '19:30:00',
                'tong_so_cho'           => 40,
                'so_cho_con_lai'        => 6,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH38',
                'ma_tour'               => 'TOUR26', // Tour 26 - Đối tác 4 (Danang River Cruise)
                'ngay_khoi_hanh'        => $today->copy()->subDays(13)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(13)->toDateString(),
                'gio_khoi_hanh'         => '18:30:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 5,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH39',
                'ma_tour'               => 'TOUR05', // Tour 5 - Đối tác 5 (Heritage Routes)
                'ngay_khoi_hanh'        => $today->copy()->subDays(32)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(32)->toDateString(),
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 5,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH40',
                'ma_tour'               => 'TOUR27', // Tour 27 - Đối tác 5 (Heritage Routes)
                'ngay_khoi_hanh'        => $today->copy()->subDays(10)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(10)->toDateString(),
                'gio_khoi_hanh'         => '08:30:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 8,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH41',
                'ma_tour'               => 'TOUR06', // Tour 6 - Đối tác 6 (Explorer Corp)
                'ngay_khoi_hanh'        => $today->copy()->subDays(34)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(34)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 35,
                'so_cho_con_lai'        => 4,
                'trang_thai'            => 'hoan_thanh',
            ],
            [
                'ma_lich_khoi_hanh'     => 'LKH42',
                'ma_tour'               => 'TOUR28', // Tour 28 - Đối tác 6 (Explorer Corp)
                'ngay_khoi_hanh'        => $today->copy()->subDays(6)->toDateString(),
                'ngay_ket_thuc_du_kien' => $today->copy()->subDays(5)->toDateString(),
                'gio_khoi_hanh'         => '14:00:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 3,
                'trang_thai'            => 'mo_ban',
            ],
        ];

        // Gán hướng dẫn viên của đối tác quản lý tour cho từng lịch khởi hành
        $tourDoiTacMap = DB::table('tour_du_lichs')->pluck('ma_doi_tac', 'ma_tour');
        $guides = DB::table('nhan_vien_doi_tacs')
            ->select('ma_nhan_vien', 'ma_doi_tac')
            ->get()
            ->groupBy('ma_doi_tac');

        $todayStr = $today->toDateString();
        foreach ($lichs as &$item) {
            if ($item['ngay_khoi_hanh'] < $todayStr && $item['trang_thai'] !== 'da_huy') {
                $item['trang_thai'] = 'hoan_thanh';
            }

            $doiTacId = $tourDoiTacMap[$item['ma_tour']] ?? null;
            if ($doiTacId && isset($guides[$doiTacId]) && $guides[$doiTacId]->isNotEmpty()) {
                $partnerGuides = $guides[$doiTacId];
                $lkhNum = (int) preg_replace('/\D+/', '', (string) $item['ma_lich_khoi_hanh']);
                $idx = $lkhNum % $partnerGuides->count();
                $item['ma_huong_dan_vien'] = $partnerGuides[$idx]->ma_nhan_vien;
            } else {
                $item['ma_huong_dan_vien'] = null;
            }
        }
        unset($item);

        DB::table('lich_khoi_hanhs')->upsert($lichs, ['ma_lich_khoi_hanh']);
    }
}
