QR CAMPUS - Hướng dẫn
1. Chép thư mục qr_attendance vào D:\vertrigo\www hoặc htdocs của XAMPP.
2. Bật Apache và MySQL. Import database.sql bằng phpMyAdmin vào máy thử nghiệm mới. Sửa config.php theo tài khoản MySQL thực tế.
3. Mở http://localhost/qr_attendance/ . Tài khoản mẫu: admin@example.test, teacher@example.test, student@example.test; mật khẩu chung Demo12345. Chỉ dùng thử nghiệm, đổi mật khẩu trước khi triển khai thật.
4. Điện thoại và PC cùng Wi-Fi. ipconfig trên PC để xem IPv4. Mở http://IP-PC/qr_attendance/ trên điện thoại. Đặt $baseUrl trong config.php thành http://IP-PC/qr_attendance/index.php (thêm cổng nếu cần). Apache phải cho phép LAN; Windows Firewall chỉ cho Apache trên mạng Private đáng tin cậy. Không tắt firewall. Nếu Wi-Fi cô lập thiết bị, dùng mạng riêng phù hợp.
5. Giảng viên tạo phiên; camera mặc định điện thoại quét QR, mở link, đăng nhập sinh viên và xác nhận. Camera tích hợp trong web yêu cầu HTTPS và quyền camera. Thư viện QR dùng CDN nên cần Internet. Không mở cổng router ra Internet.
6. Kiểm thử: đúng lớp, sai lớp, mã sai, hết hạn, trùng, phân quyền, CSV, sửa/xóa dữ liệu. Mã nguồn đã kiểm tra cú pháp PHP, chưa chạy MySQL hoặc điện thoại thực tế.
Phân công gợi ý: SV1 CSDL, đăng nhập, admin, lớp; SV2 phiên QR, sinh viên, giao diện, CSV. Cả hai kiểm thử và giải thích code. Đây là mã mẫu để học và phát triển, cần tự chỉnh sửa theo quy định giảng viên.
