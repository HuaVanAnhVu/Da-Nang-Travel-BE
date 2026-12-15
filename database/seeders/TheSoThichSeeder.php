<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TheSoThichSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('the_so_thichs')->insert([
            ['ma_the' => 'THE01', 'ten_the' => 'Biển đảo', 'nhom_the' => 'thien_nhien', 'mo_ta' => 'Các bãi biển, vịnh đảo xanh, lặn ngắm san hô'],
            ['ma_the' => 'THE02', 'ten_the' => 'Núi rừng & Thác', 'nhom_the' => 'thien_nhien', 'mo_ta' => 'Khí hậu mát mẻ, đồi núi, suối khoáng, thiên nhiên'],
            ['ma_the' => 'THE03', 'ten_the' => 'Di sản & Lịch sử', 'nhom_the' => 'van_hoa', 'mo_ta' => 'Chùa chiền, phố cổ, tháp Chăm, di tích lịch sử'],
            ['ma_the' => 'THE04', 'ten_the' => 'Check-in sống ảo', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Điểm chụp ảnh đẹp, view triệu đô, kiến trúc độc đáo'],
            ['ma_the' => 'THE05', 'ten_the' => 'Ẩm thực đặc sản', 'nhom_the' => 'am_thuc', 'mo_ta' => 'Thưởng thức món ngon đường phố, Mì Quảng, Cao Lầu, bánh tráng'],
            ['ma_the' => 'THE06', 'ten_the' => 'Nghỉ dưỡng & Cafe', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Thư giãn resort, cafe chill ngắm cảnh ngắm hoàng hôn'],
            ['ma_the' => 'THE07', 'ten_the' => 'Thể thao & Mạo hiểm', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Dù lượn, lướt sóng, chèo SUP, trekking rừng già'],
            ['ma_the' => 'THE08', 'ten_the' => 'Chữa lành & Tâm linh', 'nhom_the' => 'van_hoa', 'mo_ta' => 'Thanh tịnh, vãn cảnh chùa, thiền tịnh, suối khoáng'],
            ['ma_the' => 'THE09', 'ten_the' => 'Du lịch gia đình', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Công viên giải trí, khu vui chơi thân thiện trẻ nhỏ'],
            ['ma_the' => 'THE10', 'ten_the' => 'Cuộc sống về đêm', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Chợ đêm nhộn nhịp, du thuyền sông Hàn, quán bar pub'],
            ['ma_the' => 'THE11', 'ten_the' => 'Làng nghề truyền thống', 'nhom_the' => 'van_hoa', 'mo_ta' => 'Làng gốm Thanh Hà, mộc Kim Bồng, rau Trà Quế, đá Non Nước'],
            ['ma_the' => 'THE12', 'ten_the' => 'Kiến trúc & Cầu biểu tượng', 'nhom_the' => 'van_hoa', 'mo_ta' => 'Cầu Rồng, Cầu Sông Hàn, Cầu Vàng, Cầu Trần Thị Lý'],
            ['ma_the' => 'THE13', 'ten_the' => 'Cà phê & Sống chậm', 'nhom_the' => 'am_thuc', 'mo_ta' => 'Quán cà phê sân vườn, rooftop view biển sông, thưởng trà phố cổ'],
            ['ma_the' => 'THE14', 'ten_the' => 'Hải sản tươi sống', 'nhom_the' => 'am_thuc', 'mo_ta' => 'Nhà hàng hải sản ven biển Mỹ Khê, Sơn Trà, Cửa Đại, Cù Lao Chàm'],
            ['ma_the' => 'THE15', 'ten_the' => 'Cắm trại & Glamping', 'nhom_the' => 'thien_nhien', 'mo_ta' => 'Cắm trại bên suối Hòa Bắc, hồ Hòa Trung, hồ Phú Ninh, đồi núi'],
            ['ma_the' => 'THE16', 'ten_the' => 'Sinh thái & Rừng dừa', 'nhom_the' => 'thien_nhien', 'mo_ta' => 'Rừng dừa Bảy Mẫu, chèo thuyền thúng, khám phá miệt vườn sinh thái'],
            ['ma_the' => 'THE17', 'ten_the' => 'Săn mây & Bình minh', 'nhom_the' => 'thien_nhien', 'mo_ta' => 'Đỉnh Bàn Cờ, đèo Hải Vân, đỉnh Quế Tây Giang, bãi biển sớm mai'],
            ['ma_the' => 'THE18', 'ten_the' => 'Nghệ thuật & Thực cảnh', 'nhom_the' => 'van_hoa', 'mo_ta' => 'Show Ký Ức Hội An, Bảo tàng Chăm, mỹ thuật, biểu diễn văn hóa'],
            ['ma_the' => 'THE19', 'ten_the' => 'Chợ địa phương & Quà đặc sản', 'nhom_the' => 'am_thuc', 'mo_ta' => 'Chợ Hàn, Chợ Cồn, Chợ Hội An, mua sắm đặc sản miền Trung'],
            ['ma_the' => 'THE20', 'ten_the' => 'Suối khoáng & Spa thư giãn', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Tắm khoáng nóng Núi Thần Tài, tắm bùn, spa trị liệu thảo dược'],
            ['ma_the' => 'THE21', 'ten_the' => 'Phố cổ & Đèn lồng', 'nhom_the' => 'van_hoa', 'mo_ta' => 'Dạo phố cổ Hội An, thả hoa đăng sông Hoài, nhà cổ trăm năm'],
            ['ma_the' => 'THE22', 'ten_the' => 'Phượt & Cung đèo đẹp', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Cung đường bán đảo Sơn Trà, đèo Hải Vân, đường Tây Quảng Nam'],
            ['ma_the' => 'THE23', 'ten_the' => 'Nghỉ dưỡng 5 sao sang trọng', 'nhom_the' => 'hoat_dong', 'mo_ta' => 'Resort biển cao cấp, biệt thự hồ bơi riêng, dịch vụ chuẩn quốc tế'],
            ['ma_the' => 'THE24', 'ten_the' => 'Ngắm hoàng hôn & View sông biển', 'nhom_the' => 'thien_nhien', 'mo_ta' => 'Bờ sông Hàn, bán đảo Sơn Trà, biển An Bàng, cửa biển lúc chiều tà'],
        ]);
    }
}
