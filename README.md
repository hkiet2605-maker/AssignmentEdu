🎓 TechVanguard - Hệ thống Quản lý Học tập & Bài tập trực tuyến

Đối với Giáo viên:
Quản lý lớp học:Tạo và quản lý danh sách các khóa học đang giảng dạy.
Giao bài tập: Tạo bài tập mới với tiêu đề, mô tả chi tiết và đặt thời gian hạn chót (Deadline).
Chấm điểm & Phản hồi: Xem danh sách sinh viên đã nộp bài, tải file bài làm và thực hiện chấm điểm, gửi nhận xét trực tiếp.
Thông báo tự động: Hệ thống tự động gửi thông báo đến toàn bộ sinh viên trong lớp khi có bài tập mới.

Đối với Sinh viên:
Theo dõi học tập: Xem danh sách các khóa học đã tham gia và danh sách bài tập cần hoàn thành.
Nộp bài trực tuyến: Tải lên file bài làm trước thời hạn. Hệ thống hỗ trợ cập nhật lại bài nộp nếu chưa hết hạn.
Nhận kết quả: Nhận thông báo ngay lập tức khi giáo viên đã chấm điểm và xem phản hồi chi tiết.

cài đặt thư viện:

composer install
npm install

cấu hình môi trường:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eduassign
DB_USERNAME=root
DB_PASSWORD=

khởi tạo database:

php artisan migrate --seed

chạy server:

php artisan serve

tài khoản và mật khẩu: 

giảng viên: tk: teacher@gmail.com mk: 123123
sinh viên: tk: student@gmail.com mk: 123123
admin: tk: admin@gmail.com mk: 123123


