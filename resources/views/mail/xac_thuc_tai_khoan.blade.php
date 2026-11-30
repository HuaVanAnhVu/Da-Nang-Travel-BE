<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="vi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Mã Xác Thực Kích Hoạt Tài Khoản - Đà Nẵng Smart Travel</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F0F6F9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #F0F6F9; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- Main Container Card (600px) -->
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="max-width: 600px; background-color: #FFFFFF; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(23, 50, 77, 0.08); border: 1px solid #DCE9EE;">
                    
                    <!-- Top Brand Header Banner -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #17324D 0%, #126782 55%, #17BEBB 100%); padding: 40px 30px 35px 30px; text-align: center;">
                            <!-- Pill Badge -->
                            <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto 16px auto;">
                                <tr>
                                    <td style="background-color: rgba(255, 180, 84, 0.2); border: 1px solid #FFB454; border-radius: 50px; padding: 5px 16px;">
                                        <span style="color: #FFB454; font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase;">
                                            ✦ DA NANG SMART TRIP PLANNER • DU KHÁCH 4.0
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <!-- Logo Icon -->
                            <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto 14px auto;">
                                <tr>
                                    <td align="center" style="width: 54px; height: 54px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; border: 1.5px solid rgba(255, 255, 255, 0.35);">
                                        <span style="font-size: 26px; line-height: 54px;">✈️</span>
                                    </td>
                                </tr>
                            </table>

                            <!-- Main Title -->
                            <h1 style="margin: 0; color: #FFFFFF; font-size: 24px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase;">
                                KÍCH HOẠT TÀI KHOẢN
                            </h1>
                            <p style="margin: 8px 0 0 0; color: #E8F5F8; font-size: 13.5px; opacity: 0.95;">
                                Nền tảng Hỗ trợ Lập Lịch Trình Du Lịch Thông Minh Tại Đà Nẵng
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 36px 36px 20px 36px;">
                            <!-- Greeting -->
                            <p style="margin: 0 0 14px 0; font-size: 16px; font-weight: 700; color: #17324D;">
                                Xin chào <span style="color: #126782;">{{ $data['ho_va_ten'] ?? 'Quý khách' }}</span> 👋,
                            </p>
                            <p style="margin: 0 0 22px 0; font-size: 14px; line-height: 1.65; color: #4A5E70;">
                                Chúc mừng bạn đã đăng ký tài khoản thành công tại <strong>Đà Nẵng Smart Travel</strong>. Để hoàn tất kích hoạt tài khoản và mở khóa trải nghiệm trợ lý du lịch AI cá nhân hóa, vui lòng nhập mã xác thực gồm <strong>8 chữ số</strong> bên dưới:
                            </p>

                            <!-- Big 8-digit OTP Card -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px 0;">
                                <tr>
                                    <td align="center" style="background-color: #F5FAFC; border: 2px dashed #17BEBB; border-radius: 16px; padding: 26px 20px;">
                                        <div style="color: #126782; font-size: 11.5px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 12px;">
                                            MÃ XÁC THỰC CỦA BẠN (8 CHỮ SỐ)
                                        </div>
                                        
                                        <!-- OTP Display Box -->
                                        <table border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td align="center" style="background-color: #FFFFFF; border: 1.5px solid #17BEBB; border-radius: 12px; padding: 10px 24px; box-shadow: 0 6px 18px rgba(23, 190, 187, 0.18);">
                                                    <span style="font-family: 'Courier New', Courier, Consolas, monospace; font-size: 38px; font-weight: 900; color: #17324D; letter-spacing: 8px;">
                                                        {{ $data['ma_xac_thuc'] ?? '' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>

                                        <div style="margin-top: 12px; color: #D98200; font-size: 12px; font-weight: 700;">
                                            ⏱ Mã có hiệu lực trong vòng 15 phút
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- 3 Value Props Pill Icons -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px 0; background-color: #FAFCFD; border: 1px solid #E6EFF3; border-radius: 12px; padding: 14px 10px;">
                                <tr>
                                    <td align="center" width="33%" style="font-size: 11.5px; color: #17324D; font-weight: 600; padding: 4px;">
                                        🤖 Trợ Lý AI 24/7
                                    </td>
                                    <td align="center" width="33%" style="font-size: 11.5px; color: #17324D; font-weight: 600; padding: 4px; border-left: 1px solid #E6EFF3; border-right: 1px solid #E6EFF3;">
                                        🏖️ Lịch Trình Tối Ưu
                                    </td>
                                    <td align="center" width="33%" style="font-size: 11.5px; color: #17324D; font-weight: 600; padding: 4px;">
                                        🎁 Ưu Đãi Tour & Vé
                                    </td>
                                </tr>
                            </table>

                            <!-- Security Warning Box -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 20px 0;">
                                <tr>
                                    <td style="background-color: rgba(255, 180, 84, 0.12); border-left: 4px solid #FFB454; padding: 12px 16px; border-radius: 0 10px 10px 0;">
                                        <p style="margin: 0; font-size: 12.5px; line-height: 1.5; color: #8A5700;">
                                            <strong>Lưu ý bảo mật:</strong> Tuyệt đối không cung cấp mã 8 chữ số này cho bất kỳ ai. Nhân viên hệ thống sẽ không bao giờ yêu cầu bạn cung cấp mã xác thực.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Support note -->
                            <p style="margin: 0; font-size: 12.5px; line-height: 1.5; color: #7B8F9F;">
                                Nếu bạn không thực hiện yêu cầu đăng ký này, vui lòng bỏ qua thư này hoặc gửi phản hồi cho chúng tôi tại <a href="mailto:voquoctrieu2k4@gmail.com" style="color: #126782; text-decoration: underline;">voquoctrieu2k4@gmail.com</a>.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #F5FAFC; border-top: 1px solid #E6EFF3; padding: 22px 24px; text-align: center;">
                            <p style="margin: 0 0 5px 0; font-size: 12px; font-weight: 700; color: #126782;">
                                © {{ date('Y') }} ĐÀ NẴNG SMART TRAVEL • AI TRAVEL COMPANION
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #8C9EA8; line-height: 1.5;">
                                Hệ thống xác thực danh tính mã hoá đa tầng SSL 256-Bit<br/>
                                TP. Đà Nẵng, Việt Nam • Website Smart City Gov API
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
