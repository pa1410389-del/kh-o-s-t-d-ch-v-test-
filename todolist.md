# TO-DO LIST — HỆ THỐNG KHẢO SÁT ĐA CHI NHÁNH

- [x] **Phase 1: Setup Project Foundation**
  - [x] Khởi tạo dự án, thiết lập cấu trúc thư mục MVC
  - [x] Khởi tạo `package.json`, cài đặt Tailwind CSS qua npm và cấu hình build CLI (`tailwind.config.js`, `src/input.css`)
  - [x] Thiết lập file cấu hình kết nối CSDL SQL Server `config/database.php`
  - [x] Xây dựng hệ thống Routing cơ bản (`routes/web.php` và `index.php` làm Front Controller)
  - [x] Thiết lập base layouts: Admin layout (sidebar, topbar) & Public layout
- [x] **Phase 2: Authentication (Xác thực và phân quyền)**
  - [x] Tạo bảng & dữ liệu mẫu cho Admin/BranchManager
  - [x] Xây dựng `AuthController` (Đăng nhập, đăng xuất, đổi mật khẩu)
  - [x] Xây dựng `User` model, hỗ trợ xác thực mật khẩu bằng `password_verify`
  - [x] Thiết lập session protection và phân quyền truy cập
- [x] **Phase 3: Branch Management (Quản lý chi nhánh)**
  - [x] Xây dựng `BranchController` & `Branch` model cho các tác vụ CRUD
  - [x] Chức năng Khóa/Mở chi nhánh (Cập nhật trạng thái Active/Inactive)
  - [x] Xây dựng giao diện danh sách chi nhánh (sử dụng Tailwind CSS, định dạng bảng chuyên nghiệp)
- [x] **Phase 4: Survey & Question Management (Quản lý Khảo sát & Câu hỏi)**
  - [x] Xây dựng CRUD cho Khảo sát (Surveys)
  - [x] Áp dụng quy tắc xóa mềm (Soft Delete: chuyển Status -> 3)
  - [x] Xây dựng CRUD cho Câu hỏi (Questions) & Lựa chọn (QuestionOptions)
  - [x] Áp dụng quy tắc xóa mềm cho câu hỏi (Status -> 'Deleted')
- [x] **Phase 5: QR Code Generation (Sinh mã QR)**
  - [x] Cài đặt thư viện sinh mã QR thông qua Composer
  - [x] Tạo chức năng tự động tạo QR Code cho từng Khảo sát và Chi nhánh
  - [x] Thiết kế trang hiển thị và tải xuống QR Code cho Admin/Manager
- [x] **Phase 6: Public Survey Form (Thu thập phản hồi)**
  - [x] Xây dựng giao diện Form khảo sát cho khách hàng làm (2 cột, responsive)
  - [x] Lưu phản hồi vào CSDL (bảng `Responses` và `Answers`) theo cấu hình loại câu hỏi
  - [x] Cấu hình cơ chế chống gửi trùng bằng IP + Cookie (đọc cấu hình `ALLOW_DUPLICATE_RESPONSE` từ settings)
- [x] **Phase 7: Dashboard & Charts (Bảng điều khiển trực quan)**
  - [x] Thiết lập trang thống kê trực quan bằng Chart.js (Pie Chart, Bar Chart, Line Chart)
  - [x] So sánh điểm hài lòng trung bình giữa các chi nhánh (áp dụng hàm `ISNULL` chống chia cho 0)
  - [x] Hiển thị Top 5 chi nhánh tốt nhất và Top 5 chi nhánh cần cải thiện
- [x] **Phase 8: Export Reports (Xuất báo cáo)**
  - [x] Cài đặt DomPDF và PhpSpreadsheet qua Composer
  - [x] Chức năng xuất dữ liệu khảo sát ra Excel
  - [x] Chức năng xuất báo cáo tổng hợp / báo cáo chi nhánh ra PDF
- [x] **Phase 9: User Management, Activity Logs & System Settings**
  - [x] Xây dựng CRUD Quản lý tài khoản Admin/BranchManager
  - [x] Tích hợp ghi nhận nhật ký hoạt động hệ thống (`ActivityLogs`)
  - [x] Xây dựng trang cấu hình tham số hệ thống (`Settings`)
- [x] **Phase 10: Polish UI & Mock Data**
  - [x] Tối ưu hóa UI/UX, thêm hiệu ứng chuyển động vi mô (micro-animations), hiệu ứng hover
  - [x] Thiết lập bộ dữ liệu mẫu (Mock Data) phân tách hiệu suất giữa các chi nhánh để demo
  - [x] Kiểm thử toàn diện toàn bộ các chức năng (End-to-End)

- [x] **Phase 11: Hoàn thiện Trắc nghiệm chọn nhiều (Multiple Choice)**
  - [x] Cập nhật CSDL hỗ trợ các cột cấu hình và tạo bảng xử lý khiếu nại
  - [x] Sửa đổi public form render checkbox cho MultipleChoice ở views
  - [x] Cập nhật controller và model xử lý lưu trữ câu trả lời dạng mảng
  - [x] Tích hợp hiển thị thống kê chọn nhiều ở Report Detail, Excel và PDF

- [x] **Phase 12: Cảnh báo phản hồi tiêu cực & Phân tích sắc thái**
  - [x] Xây dựng Helper phân tích sắc thái nhận xét tiếng Việt (SentimentAnalyzer)
  - [x] Lưu trữ kết quả phân tích sắc thái vào cơ sở dữ liệu khi khách gửi phản hồi
  - [x] Xây dựng Mock Mailer tự động ghi log email cảnh báo khi nhận phản hồi tiêu cực

- [x] **Phase 13: Quy trình Xử lý khiếu nại (Ticket Resolution)**
  - [x] Thiết lập Model FeedbackResolution xử lý dữ liệu ticket khiếu nại
  - [x] Xây dựng ResolutionController & các View xử lý (Danh sách, Cập nhật trạng thái)
  - [x] Tích hợp nút điều hướng và hiển thị số lượng ticket chưa xử lý trên Sidebar Admin

- [x] **Phase 14: Thương hiệu riêng & Đa ngôn ngữ (Theme & Multilingual)**
  - [x] Cập nhật Form quản trị khảo sát cho phép nhập tiếng Anh & Logo, màu chủ đạo
  - [x] Tích hợp nút chuyển ngữ (VIE / ENG) ở Form khảo sát công cộng và đổi từ ngữ tương ứng
  - [x] Áp dụng Theme Color động và hiển thị Logo riêng của khảo sát tại trang gửi và cảm ơn

