# HƯỚNG DẪN SỬ DỤNG HỆ THỐNG KHẢO SÁT CHẤT LƯỢNG DỊCH VỤ

Tài liệu này hướng dẫn chi tiết cách cài đặt, chạy máy chủ cục bộ và cách sử dụng các tính năng trên hệ thống dành cho cả 3 đối tượng: Khách hàng, Quản trị viên (SuperAdmin) và Quản lý Chi nhánh (BranchManager).

---

## 1. Cài đặt & Khởi chạy hệ thống

### Yêu cầu hệ thống (Prerequisites)
- **PHP 8.1+** (đã kích hoạt tiện ích mở rộng `pdo_sqlsrv` và `sqlsrv`).
- **Microsoft SQL Server (Local Express)** (đã tạo CSDL `SurveySystemU` và import `schema.sql`).
- **Composer** (để quản lý thư viện PHP: QR Code, PhpSpreadsheet, DomPDF).
- **Node.js & npm** (nếu muốn biên dịch lại Tailwind CSS v4).

### Khởi chạy môi trường phát triển nhanh
1. Mở terminal tại thư mục gốc của dự án (`d:\DAKTN\SurveySystemU`).
2. Chạy máy chủ PHP built-in:
   ```bash
   php -S localhost:8000
   ```
   npx localtunnel --port 8000

3. Truy cập hệ thống thông qua trình duyệt tại địa chỉ: **`http://localhost:8000`**

*(Hệ thống sẽ tự động chuyển hướng bạn đến trang đăng nhập quản trị)*.

---

## 2. Tài khoản đăng nhập kiểm thử (Mock Accounts)

Hệ thống đã được thiết lập sẵn bộ tài khoản phân quyền với mật khẩu mặc định là **`123456`**:

| Tài khoản (Username) | Mật khẩu | Quyền truy cập (Role) | Phạm vi quản lý |
| :--- | :--- | :--- | :--- |
| **`admin`** | `123456` | **SuperAdmin** | Toàn bộ hệ thống (Tất cả chi nhánh) |
| **`manager1`** | `123456` | **BranchManager** | Chỉ quản lý **Chi nhánh Trung tâm** |
| **`manager2`** | `123456` | **BranchManager** | Chỉ quản lý **Chi nhánh Ngoại thành** |

---

## 3. Hướng dẫn các luồng chức năng

### 3.1. Dành cho Khách hàng (Làm Khảo sát công khai)
Khách hàng tham gia khảo sát bằng cách **Quét mã QR** tại các quầy giao dịch chi nhánh hoặc truy cập trực tiếp bằng liên kết.

#### A. Truy cập trực tiếp một Khảo sát cụ thể:
- **Đường dẫn kiểm thử Chi nhánh Trung tâm**:
  [http://localhost:8000/index.php?controller=response&action=survey&id=1&branch_id=1](http://localhost:8000/index.php?controller=response&action=survey&id=1&branch_id=1)
- **Đường dẫn kiểm thử Chi nhánh Ngoại thành**:
  [http://localhost:8000/index.php?controller=response&action=survey&id=1&branch_id=2](http://localhost:8000/index.php?controller=response&action=survey&id=1&branch_id=2)

#### B. Truy cập Cổng Khảo sát Chung của Chi nhánh (Branch Portal - Khuyên dùng khi dán tại quầy):
Khi khách hàng quét mã QR chung của Chi nhánh, họ sẽ được dẫn đến trang liệt kê toàn bộ khảo sát đang diễn ra tại chi nhánh đó để tự do chọn lựa:
- **Cổng Khảo sát Chi nhánh Trung tâm**:
  [http://localhost:8000/index.php?controller=response&action=branch&branch_id=1](http://localhost:8000/index.php?controller=response&action=branch&branch_id=1)
- **Cổng Khảo sát Chi nhánh Ngoại thành**:
  [http://localhost:8000/index.php?controller=response&action=branch&branch_id=2](http://localhost:8000/index.php?controller=response&action=branch&branch_id=2)

**Các bước thực hiện:**
1. Khách hàng lựa chọn số sao (1★ - 5★) cho các câu hỏi đánh giá dạng `Rating`.
2. Chọn 1 trong các đáp án trắc nghiệm đối với câu hỏi dạng `SingleChoice`.
3. Nhập ý kiến đóng góp dạng văn bản tự luận đối với câu hỏi dạng `Text`.
4. Nhấn **Gửi phản hồi** để hệ thống ghi nhận kết quả và hiển thị trang cảm ơn.

> [!TIP]
> **Cơ chế chống spam (Anti-Spam)**:
> Nếu cấu hình hệ thống bật **Chặn gửi trùng lặp**, khách hàng sẽ bị ngăn không cho gửi phản hồi lần thứ 2 từ cùng một thiết bị (dựa trên địa chỉ IP và mã Browser Cookie `survey_cookie_token`).

---

### 3.2. Dành cho Quản trị viên hệ thống (SuperAdmin - Tài khoản `admin`)
Đăng nhập tài khoản `admin` để thực hiện quản trị toàn bộ hệ thống:

#### 1. Bảng điều khiển (Dashboard)
- Xem biểu đồ hình tròn (Pie Chart) biểu diễn tỷ lệ phân bố số sao nhận được trên toàn hệ thống.
- Biểu đồ đường (Line Chart) mô tả xu hướng lượng phản hồi trong 7 ngày gần nhất.
- Biểu đồ cột (Bar Chart) so sánh điểm số hài lòng trung bình giữa các chi nhánh (giúp phát hiện chi nhánh có hiệu suất kém).
- Xem danh sách Top 5 chi nhánh tốt nhất và Top 5 chi nhánh cần cải thiện.
- Xem Nhật ký hoạt động hệ thống mới nhất ở cuối trang.

#### 2. Quản lý Khảo sát & Câu hỏi
- Xem danh sách chiến dịch khảo sát hiện có.
- Bật/Tắt nhanh trạng thái khảo sát (Mở/Tạm đóng) ngay tại danh sách.
- Nhấp **Sinh mã QR** để chuyển đến trang xem mã QR riêng biệt cho từng chi nhánh. Tại đây, Admin có thể:
  - In ấn trực tiếp mã QR.
  - Tải mã QR dạng vector SVG sắc nét về máy.
- Nhấp **Thiết lập câu hỏi** để quản lý danh sách câu hỏi:
  - Thêm mới câu hỏi dạng `Rating`, `SingleChoice` hoặc `Text`.
  - Thay đổi thứ tự sắp xếp (`SortOrder`).
  - Đối với câu hỏi trắc nghiệm `SingleChoice`, hệ thống hỗ trợ thêm/sửa các đáp án lựa chọn bằng giao diện Javascript động rất mượt mà.

#### 3. Quản lý Chi nhánh
- Xem danh sách, thêm mới và cập nhật thông tin chi nhánh (Địa chỉ, điện thoại, email).
- Bật/Tắt trạng thái hoạt động của chi nhánh (Nếu tắt trạng thái, khách hàng quét mã QR của chi nhánh đó sẽ nhận được cảnh báo dừng hoạt động).
- **Mã QR Chi nhánh (Cổng Khảo sát Chung)**: Nhấp vào nút **Mã QR** bên cạnh mỗi chi nhánh hoạt động để xem, in ấn hoặc tải về file SVG chứa mã QR dẫn tới Cổng Khảo sát của riêng chi nhánh đó.

#### 4. Báo cáo & Thống kê
- Chọn khảo sát và chi nhánh cần báo cáo.
- **Xuất file Excel**: Tải xuống tệp Excel chứa dữ liệu phẳng chi tiết phục vụ lọc dữ liệu nâng cao.
- **Xuất file PDF**: Tạo tài liệu báo cáo phân tích định dạng A4 gọn gàng, thể hiện thống kê số lượt, phần trăm phân bố sao của từng câu hỏi và danh sách các ý kiến đóng góp dạng chữ.

#### 5. Cấu hình Hệ thống (Cài đặt)
- Cập nhật Tên hệ thống hiển thị.
- Cập nhật Tên doanh nghiệp/Thương hiệu hiển thị.
- Tùy chọn cơ chế **Chống gửi trùng lặp**:
  - *Chặn gửi trùng lặp (Khuyên dùng)*: Bật bộ lọc chống spam bằng IP + Cookie.
  - *Cho phép gửi tự do*: Tắt bộ lọc, phù hợp khi đặt máy tính bảng khảo sát cố định cho nhiều khách hàng làm liên tục.

#### 6. Nhật ký Hoạt động (Logs)
- Giám sát toàn bộ hoạt động của các tài khoản (Đăng nhập, thêm/sửa/xóa, thay đổi cấu hình) kèm theo thời gian và địa chỉ IP cụ thể của người thực hiện.

---

### 3.3. Dành cho Quản lý Chi nhánh (BranchManager - Tài khoản `manager1`, `manager2`)
Đăng nhập tài khoản `manager1` hoặc `manager2` để quản lý chi nhánh của mình:

- **Bảng điều khiển**: Chỉ hiển thị số liệu thống kê, biểu đồ phân bố và xu hướng phản hồi **riêng của chi nhánh quản lý**. Không xem được số liệu của chi nhánh khác.
- **Quản lý Khảo sát**: Chỉ xem được các chiến dịch khảo sát đang chạy và lấy mã QR riêng của chi nhánh mình để in/dán tại quầy. Không thể thêm/sửa/xóa câu hỏi hay khảo sát hệ thống.
- **Báo cáo & Thống kê**: Chỉ xuất được báo cáo thống kê Excel/PDF giới hạn trong phạm vi chi nhánh được giao quản lý.
- **Đổi mật khẩu**: Tự thay đổi mật khẩu đăng nhập cá nhân để tăng tính bảo mật.

---

## 4. Biên dịch lại Giao diện (Dành cho Lập trình viên)
Giao diện của hệ thống được xây dựng trên nền tảng **Tailwind CSS v4**.

Nếu bạn sửa đổi hoặc bổ sung các class Tailwind trong mã nguồn PHP:
1. Đảm bảo đã chạy lệnh cài đặt môi trường Node:
   ```bash
   npm install
   ```
2. Chạy lệnh watch để tự động biên dịch khi lưu file:
   ```bash
   npm run watch
   ```
3. Hoặc chạy lệnh build để đóng gói nén tối ưu (Production Build):
   ```bash
   npm run build
   ```
   *CSS đầu ra sẽ được ghi đè vào file `public/css/style.css` để phục vụ giao diện.*
