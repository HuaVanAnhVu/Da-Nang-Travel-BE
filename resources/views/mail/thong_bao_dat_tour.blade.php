<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="vi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>{{ $data['tieu_de'] ?? 'Thông báo đặt tour' }} - Đà Nẵng Smart Travel</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F0F6F9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #F0F6F9; padding: 28px 10px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="max-width: 600px; background-color: #FFFFFF; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 30px rgba(23, 50, 77, 0.08); border: 1px solid #DCE9EE;">
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #17324D 0%, #126782 55%, #17BEBB 100%); padding: 32px 28px; text-align: center;">
                            <div style="display: inline-block; background-color: rgba(255, 180, 84, 0.2); border: 1px solid #FFB454; border-radius: 50px; padding: 4px 14px; margin-bottom: 12px;">
                                <span style="color: #FFB454; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">
                                    DA NANG SMART TRIP PLANNER
                                </span>
                            </div>
                            <h1 style="margin: 0; color: #FFFFFF; font-size: 21px; font-weight: 800; text-transform: uppercase;">
                                {{ $data['tieu_de'] ?? 'THÔNG BÁO ĐƠN ĐẶT TOUR' }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px 32px;">
                            <p style="margin: 0 0 12px 0; font-size: 15px; font-weight: 700; color: #17324D;">
                                Xin chào <span style="color: #126782;">{{ $data['ho_va_ten'] ?? 'Quý khách' }}</span>,
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.65; color: #4A5E70;">
                                {{ $data['noi_dung'] ?? '' }}
                            </p>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #F7FBFD; border: 1px solid #DCE9EE; border-radius: 12px; padding: 16px;">
                                <tr>
                                    <td style="padding: 6px 12px; font-size: 13px; color: #5F7A91;">Mã đặt tour:</td>
                                    <td style="padding: 6px 12px; font-size: 13px; font-weight: 700; color: #126782; text-align: right;">{{ $data['ma_dat_tour'] ?? $data['ma_don_hang'] ?? '-' }}</td>
                                </tr>
                                @if(!empty($data['ten_tour']))
                                <tr>
                                    <td style="padding: 6px 12px; font-size: 13px; color: #5F7A91;">Tour du lịch:</td>
                                    <td style="padding: 6px 12px; font-size: 13px; font-weight: 700; color: #17324D; text-align: right;">{{ $data['ten_tour'] }}</td>
                                </tr>
                                @endif
                                @if(!empty($data['ngay_khoi_hanh']))
                                <tr>
                                    <td style="padding: 6px 12px; font-size: 13px; color: #5F7A91;">Ngày khởi hành:</td>
                                    <td style="padding: 6px 12px; font-size: 13px; font-weight: 600; color: #17324D; text-align: right;">{{ $data['ngay_khoi_hanh'] }}</td>
                                </tr>
                                @endif
                                @if(!empty($data['so_nguoi']))
                                <tr>
                                    <td style="padding: 6px 12px; font-size: 13px; color: #5F7A91;">Số khách:</td>
                                    <td style="padding: 6px 12px; font-size: 13px; font-weight: 600; color: #17324D; text-align: right;">{{ $data['so_nguoi'] }} khách</td>
                                </tr>
                                @endif
                                @if(!empty($data['phuong_thuc']))
                                <tr>
                                    <td style="padding: 6px 12px; font-size: 13px; color: #5F7A91;">Phương thức thanh toán:</td>
                                    <td style="padding: 6px 12px; font-size: 13px; font-weight: 600; color: #17324D; text-align: right;">{{ $data['phuong_thuc'] }}</td>
                                </tr>
                                @endif
                                @if(isset($data['thanh_tien']))
                                <tr>
                                    <td style="padding: 8px 12px 4px 12px; font-size: 13px; font-weight: 700; color: #17324D; border-top: 1px solid #DCE9EE;">Tổng thanh toán:</td>
                                    <td style="padding: 8px 12px 4px 12px; font-size: 15px; font-weight: 800; color: #126782; text-align: right; border-top: 1px solid #DCE9EE;">{{ number_format((float)$data['thanh_tien'], 0, ',', '.') }} đ</td>
                                </tr>
                                @endif
                            </table>

                            <p style="margin: 22px 0 0 0; font-size: 12.5px; color: #5F7A91; text-align: center;">
                                Bạn có thể theo dõi vé điện tử và chi tiết đơn đặt tại mục <strong>Quản Lý Đơn Đặt Tour</strong> trên hệ thống SmartTrip.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
