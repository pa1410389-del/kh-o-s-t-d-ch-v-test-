# QUY TẮC THIẾT KẾ VÀ PHÁT TRIỂN HỆ THỐNG (RULES.md)

Tài liệu này quy định các nguyên tắc bắt buộc phải tuân thủ trong quá trình viết code (Coding Conventions), thiết kế luồng nghiệp vụ và chuẩn bị dữ liệu thử nghiệm trên môi trường Localhost.

---
## 0 
- liên tục cập nhật todolist.md
- luôn tạo kế hoạch trước khi thực hiện
- ghi lại lịch sử thay đổi vào his.md

## 1. Quy tắc Thiết kế Cơ sở dữ liệu (Database Rules)

### 1.1 Ràng buộc Khóa ngoại & Xóa dữ liệu (Soft Delete)
* **TUYỆT ĐỐI KHÔNG** dùng lệnh `DELETE` cứng đối với các bảng `Surveys` và `Questions`. Khi người dùng bấm xóa trên giao diện, hệ thống chỉ cập nhật trường `Status` (Survey đổi sang `3`, Question đổi sang `'Deleted'`).
* Các câu lệnh SQL truy vấn danh sách khảo sát/câu hỏi ở phía Khách hàng hoặc Dashboard Admin bắt buộc phải kèm điều kiện lọc: `WHERE Status != 3` hoặc `WHERE Status != 'Deleted'`.
* Mục đích: Đảm bảo toàn vẹn dữ liệu cho bảng `Responses` và `Answers`. Nếu xóa cứng, toàn bộ biểu đồ thống kê quá khứ sẽ bị lỗi dữ liệu hoặc mất dấu vết.

### 1.2 Quy tắc Trống dữ liệu (Allow Null)
* Trong bảng `Answers`, ba trường `OptionID`, `AnswerText`, và `RatingValue` bắt buộc phải cấu hình `ALLOW NULL`.
* Khi thực hiện hàm `INSERT` câu trả lời:
    * Nếu câu hỏi dạng *Single Choice*: Chỉ truyền `OptionID`, hai trường còn lại để `NULL`.
    * Nếu câu hỏi dạng *Rating*: Chỉ truyền `RatingValue`, hai trường còn lại để `NULL`.
    * Nếu câu hỏi dạng *Text*: Chỉ truyền `AnswerText`, hai trường còn lại để `NULL`.

### 1.3 Phòng chống lỗi Toán học trên Dashboard
* Khi viết câu lệnh SQL tính điểm trung bình (`AVG(RatingValue)`), bắt buộc phải bọc trong hàm kiểm tra giá trị trống của SQL Server để tránh lỗi chia cho 0 (`Division by zero`) khi chi nhánh mới chưa có lượt đánh giá nào.
* *Cú pháp chuẩn:* `SELECT ISNULL(AVG(CAST(RatingValue AS FLOAT)), 0) FROM Answers ...`

---

## 2. Quy tắc Viết Code & Kiến trúc (Coding & Architecture Rules)

### 2.1 Chuẩn mô hình MVC thuần
* **Model:** Chỉ chứa các hàm tương tác với Database (gọi các câu lệnh SQL thông qua PDO Prepared Statement). Không chứa mã nguồn HTML hoặc xử lý điều hướng `header()`.
* **Controller:** Tiếp nhận yêu cầu từ URL, gọi Model thích hợp để lấy dữ liệu, xử lý các thuật toán logic (như tính toán, kiểm tra quyền Session) và gọi View để hiển thị.
* **View:** Chỉ chứa giao diện HTML, Tailwind CSS và mã PHP thuần dùng để lặp dữ liệu (`foreach`, `if/else`). Không viết câu lệnh kết nối database trực tiếp trong View.

### 2.2 Quy tắc Bảo mật bắt buộc
* **XSS Protection:** Mọi dữ liệu văn bản do khách hàng tự nhập (`AnswerText` trong bảng `Answers`) khi hiển thị lên giao diện Admin bắt buộc phải bọc qua hàm `htmlspecialchars($data, ENT_QUOTES, 'UTF-8')`.
* **SQL Injection Protection:** Tất cả các tham số truyền từ URL hoặc Form đi vào câu lệnh SQL bắt buộc phải sử dụng cơ chế liên kết tham số của PDO:
    ```php
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE Username = :username");
    $stmt->execute(['username' => $inputUsername]);
    ```

---

## 3. Quy tắc Vận hành & Cấu hình trên Localhost (Testing Rules)

### 3.1 Cấu hình Chống Spam linh hoạt
* Hệ thống sử dụng bảng `Settings` làm cổng cấu hình ứng dụng.
* Trường `ALLOW_DUPLICATE_RESPONSE` nhận hai giá trị:
    * `0 (False):` Bật chế độ chặn trùng (Kiểm tra IP + Cookie). Khách hàng chỉ được gửi 1 lần.
    * `1 (True):` Tắt chế độ chặn trùng. Khách hàng có thể gửi liên tiếp nhiều phản hồi.
* *Quy tắc áp dụng:* Hãy chuyển giá trị về `1` trong suốt quá trình phát triển và lúc Demo để thuận tiện cho việc nhập liệu thử nghiệm liên tục trên một máy tính.

### 3.2 Quy tắc Thiết lập Dữ liệu Mẫu (Mock Data) để Demo
Để hệ thống Dashboard trực quan và "ăn tiền" nhất khi báo cáo, bộ dữ liệu mẫu trong DB cần tuân thủ quy tắc phân tách hiệu suất:
* **Chi nhánh 1 (Ví dụ: Chi nhánh Trung tâm):** Nhập dữ liệu phần lớn là điểm 4 sao và 5 sao (`RatingValue = 4` hoặc `5`).
* **Chi nhánh 2 (Ví dụ: Chi nhánh Ngoại thành):** Nhập dữ liệu phần lớn là điểm 1 sao và 2 sao (`RatingValue = 1` hoặc `2`).
* Mục đích: Khi mở biểu đồ so sánh (`Bar Chart`) trên Dashboard, sự chênh lệch rõ rệt giữa các cột sẽ chứng minh tính năng phân tích của hệ thống hoạt động chính xác và thực tế.

---

## 4. Quy tắc Sinh mã QR Code
* Đường dẫn tích hợp trong mã QR Code bắt buộc phải sử dụng mô hình truyền tham số rõ ràng bao gồm ID chiến dịch khảo sát và ID chi nhánh tương ứng.
* *Cấu trúc URL mẫu trên Localhost:* `http://localhost/project/index.php?controller=survey&action=view&id={SurveyID}&branch_id={BranchID}`