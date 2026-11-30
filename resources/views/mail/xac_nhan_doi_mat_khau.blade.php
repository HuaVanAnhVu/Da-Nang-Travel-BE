<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="vi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Mã Xác Nhận Đổi Mật Khẩu - Đà Nẵng Smart Travel</title>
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
                                    BẢO MẬT TÀI KHOẢN • SMARTTRIP AI
                                </span>
                            </div>
                            <h1 style="margin: 0; color: #FFFFFF; font-size: 21px; font-weight: 800; text-transform: uppercase;">
                                XÁC NHẬN ĐỔI MẬT KHẨU
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px;">
                            <p style="margin: 0 0 12px 0; font-size: 15px; font-weight: 700; color: #17324D;">
                                Xin chào <span style="color: #126782;">{{ $data['ho_va_ten'] ?? 'Quý khách' }}</span>,
                            </p>
                            <p style="margin: 0 0 22px 0; font-size: 14px; line-height: 1.65; color: #4A5E70;">
                                Hệ thống vừa nhận được yêu cầu cập nhật mật khẩu cho tài khoản <strong>{{ $data['vai_tro'] ?? 'SmartTrip' }}</strong> của bạn. Vui lòng nhập mã xác nhận 6 chữ số bên dưới để hoàn tất:
                            </p>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 22px 0;">
                                <tr>
                                    <td align="center" style="background-color: #F4FAFC; border: 2px dashed #17BEBB; border-radius: 14px; padding: 20px;">
                                        <span style="font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #126782; font-family: monospace;">
                                            {{ $data['otp'] ?? '000000' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 12.5px; color: #5F7A91; text-align: center;">
                                Mã xác nhận có hiệu lực trong <strong>10 phút</strong>. Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email và giữ an toàn cho mật khẩu hiện tại.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
