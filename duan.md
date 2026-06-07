# PROJECT.md

# XÂY DỰNG HỆ THỐNG KHẢO SÁT VÀ PHÂN TÍCH CHẤT LƯỢNG DỊCH VỤ KHÁCH HÀNG ĐA CHI NHÁNH

---

# 1. Giới thiệu dự án

## Tên đề tài

Xây dựng Hệ thống Khảo sát và Phân tích Chất lượng Dịch vụ Khách hàng Đa Chi nhánh

## Mô tả

Hệ thống hỗ trợ doanh nghiệp thu thập phản hồi của khách hàng sau khi sử dụng dịch vụ thông qua khảo sát trực tuyến hoặc QR Code tại từng chi nhánh.

Dữ liệu khảo sát được tổng hợp, phân tích và trực quan hóa dưới dạng biểu đồ nhằm giúp nhà quản lý đánh giá chất lượng dịch vụ, so sánh hiệu suất hoạt động giữa các chi nhánh và đưa ra quyết định cải thiện trải nghiệm khách hàng.

---

# 2. Mục tiêu dự án

* Thu thập phản hồi khách hàng nhanh chóng.
* Đánh giá mức độ hài lòng của khách hàng.
* So sánh chất lượng dịch vụ giữa các chi nhánh.
* Phân tích dữ liệu theo thời gian.
* Hỗ trợ quản lý thông qua Dashboard trực quan.
* Xuất báo cáo phục vụ công tác quản trị.

---

# 3. Đối tượng sử dụng

## Super Admin

* Quản lý hệ thống.
* Quản lý tài khoản.
* Quản lý chi nhánh.
* Quản lý khảo sát.
* Xem báo cáo toàn hệ thống.

## Branch Manager

* Xem dữ liệu chi nhánh.
* Theo dõi thống kê.
* Xuất báo cáo.

## Khách hàng

* Quét QR Code.
* Tham gia khảo sát.
* Gửi phản hồi.

---

# 4. Công nghệ sử dụng

## Backend

* PHP 8+
* MVC Architecture
* PDO

## Frontend

* HTML5
* Tailwind CSS
* JavaScript

## Database

* Microsoft SQL Server

## Thư viện

* Chart.js
* PhpSpreadsheet
* DomPDF
* PHP QR Code

---

# 5. Kiến trúc hệ thống

```text
project/

├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│
├── config/
│
├── public/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── qr_codes/
│
├── routes/
│
├── storage/
│
└── index.php
```

---

# 6. Chức năng hệ thống

## 6.1 Xác thực và phân quyền

### Chức năng

* Đăng nhập
* Đăng xuất
* Đổi mật khẩu

### Vai trò

* Super Admin
* Branch Manager

---

## 6.2 Quản lý chi nhánh

### Chức năng

* Thêm chi nhánh
* Cập nhật chi nhánh
* Khóa/Mở chi nhánh
* Xem danh sách chi nhánh

### Thông tin

* Tên chi nhánh
* Địa chỉ
* Số điện thoại
* Email
* Trạng thái

---

## 6.3 Quản lý khảo sát

### Chức năng

* Tạo khảo sát (hỗ trợ nhập song ngữ VIE/ENG, chọn Banner Logo, Theme Color, Thông điệp cảm ơn)
* Cập nhật khảo sát
* Đóng khảo sát
* Mở khảo sát
* Xóa mềm khảo sát

### Thông tin

* Tiêu đề & Tiêu đề tiếng Anh (Title_EN)
* Mô tả & Mô tả tiếng Anh (Description_EN)
* Ngày bắt đầu & Ngày kết thúc
* Cấu hình giao diện (ThemeColor, BannerLogo, ThankYouMessage)
* Trạng thái

### Trạng thái khảo sát

| Mã | Trạng thái |
| -- | ---------- |
| 0  | Draft      |
| 1  | Open       |
| 2  | Closed     |
| 3  | Deleted    |

---

## 6.4 Quản lý câu hỏi & Đáp án

### Single Choice (Trắc nghiệm 1 lựa chọn)

Lựa chọn đáp án đơn (ví dụ: Rất hài lòng, Hài lòng, Bình thường, Không hài lòng). Hỗ trợ nhập bản dịch tiếng Anh tương ứng cho từng dòng.

### Multiple Choice (Trắc nghiệm chọn nhiều lựa chọn)

Lựa chọn đáp án dạng checkbox cho phép khách hàng chọn nhiều phương án. Hỗ trợ nhập bản dịch tiếng Anh tương ứng.

### Rating (Đánh giá sao)

Thang điểm từ 1 đến 5 sao để đánh giá nhanh chất lượng dịch vụ.

### Text (Tự luận)

Ý kiến đóng góp tự luận tự do của khách hàng.

---

## 6.5 QR Code

Mỗi khảo sát được tạo QR Code riêng theo từng chi nhánh cụ thể để ghi nhận phản hồi chính xác về địa điểm.

Quy trình:

Khách hàng

↓

Quét QR chi nhánh

↓

Mở khảo sát đúng chi nhánh

↓

Gửi phản hồi

↓

Lưu dữ liệu

---

## 6.6 Thu thập phản hồi

### Chức năng

* Lưu phản hồi khách hàng (hỗ trợ trả lời dạng mảng cho Multiple Choice)
* Kiểm tra thời gian khảo sát hợp lệ
* Chống gửi trùng bằng IP + Cookie
* Ghi nhận thời gian phản hồi

### Cấu hình

Cho phép bật/tắt cơ chế chống gửi trùng khi test trên localhost từ bảng Settings.

---

## 6.7 Dashboard

### Tổng quan

* Tổng số chi nhánh
* Tổng số khảo sát
* Tổng số phản hồi
* Điểm hài lòng trung bình

### Biểu đồ

#### Pie Chart

Tỷ lệ mức độ hài lòng của thang điểm Rating.

#### Bar Chart

So sánh điểm hài lòng trung bình giữa các chi nhánh.

#### Line Chart

Xu hướng phản hồi nhận được theo thời gian.

### Xếp hạng

* Top 5 chi nhánh tốt nhất
* Top 5 chi nhánh cần cải thiện

---

## 6.8 Báo cáo & Xuất dữ liệu

### Excel

* Kết xuất danh sách phản hồi (gộp nhiều đáp án của Multiple Choice phân tách bằng dấu phẩy)
* Thống kê tần số và phần trăm cho các câu hỏi trắc nghiệm

### PDF

* Báo cáo tổng hợp toàn hệ thống
* Báo cáo chi tiết từng chi nhánh

---

## 6.9 Tùy biến thương hiệu & Giao diện

* Chọn 1 trong 5 màu chủ đạo (Blue, Emerald, Indigo, Purple, Rose) cho từng khảo sát. Giao diện khách hàng tự động cập nhật màu sắc gradient, button, border và icon star hover tương ứng.
* Tải lên hoặc chèn URL Banner Logo riêng của thương hiệu để hiển thị trên form khảo sát và trang cảm ơn.
* Tùy biến thông điệp cảm ơn (Thank You Message) sau khi khách gửi biểu mẫu.

---

## 6.10 Khảo sát đa ngôn ngữ

* Tích hợp nút chuyển ngữ (VIE / ENG) ở trên cùng biểu mẫu khảo sát của khách hàng.
* Chuyển đổi ngôn ngữ hiển thị động (Title, Description, các câu hỏi và các lựa chọn đáp án) sang phiên bản tiếng Anh nếu có cấu hình dịch thuật.
* Dịch các thông báo hệ thống và nhãn tĩnh trên giao diện.

---

## 6.11 Phân tích sắc thái & Cảnh báo phản hồi tiêu cực

* Tự động phân tích sắc thái (Sentiment Analysis) của nhận xét tự luận (Text) sang các nhóm: Tích cực (Positive), Trung lập (Neutral), Tiêu cực (Negative) dựa trên thuật toán so khớp từ khóa tiếng Việt.
* Tự động gửi email cảnh báo phản hồi tiêu cực (Negative Star hoặc Negative Sentiment) về cho địa chỉ email quản trị cấu hình sẵn (giả lập ghi nhận lịch sử vào tệp tin `sent_emails.log`).

---

## 6.12 Quy trình xử lý khiếu nại (Ticket Resolution Workflow)

* Tự động tạo một ticket khiếu nại với trạng thái Chờ xử lý (Pending) khi nhận phản hồi xấu hoặc nhận xét tiêu cực.
* Admin/Branch Manager xem danh sách ticket khiếu nại, lọc theo trạng thái và chi nhánh, tiến hành cập nhật trạng thái (Pending, InProgress, Resolved) và thêm ghi chú giải quyết.
* Hiển thị số lượng ticket chưa xử lý ngay trên menu Sidebar của trang Admin.

# 7. Thiết kế cơ sở dữ liệu (SurveySystemU)

## 1. Branches (Chi nhánh)

```sql
BranchID
BranchName
Address
Phone
Email
Status
CreatedAt
UpdatedAt
```

---

## 2. Users (Tài khoản quản trị)

```sql
UserID
Username
PasswordHash
FullName
Role
BranchID
Status
CreatedAt
UpdatedAt
```

---

## 3. Surveys (Khảo sát)

```sql
SurveyID
BranchID
Title
Title_EN
Description
Description_EN
StartDate
EndDate
ThemeColor
BannerLogo
ThankYouMessage
Status
CreatedAt
UpdatedAt
```

Ghi chú:

* BranchID = NULL → khảo sát dùng chung toàn hệ thống.
* BranchID có giá trị → khảo sát nội bộ riêng cho chi nhánh đó.
* Hỗ trợ các trường `_EN` để phục vụ chuyển ngữ tiếng Anh.
* ThemeColor nhận các giá trị: blue, emerald, indigo, purple, rose.

---

## 4. Questions (Câu hỏi)

```sql
QuestionID
SurveyID
QuestionText
QuestionText_EN
QuestionType
SortOrder
Status
CreatedAt
UpdatedAt
```

Ghi chú:
* QuestionType nhận các giá trị: SingleChoice, MultipleChoice, Rating, Text.
* Hỗ trợ `QuestionText_EN` cho bản dịch tiếng Anh.

---

## 5. QuestionOptions (Tùy chọn trắc nghiệm)

```sql
OptionID
QuestionID
OptionText
OptionText_EN
SortOrder
```

Ghi chú:
* Dùng cho câu hỏi loại SingleChoice và MultipleChoice.
* Hỗ trợ `OptionText_EN` cho bản dịch tiếng Anh.

---

## 6. Responses (Lượt phản hồi)

```sql
ResponseID
SurveyID
BranchID
SubmittedAt
IPAddress
CookieToken
```

---

## 7. Answers (Chi tiết câu trả lời)

```sql
AnswerID
ResponseID
QuestionID
OptionID
AnswerText
RatingValue
Sentiment
```

Quy tắc lưu trữ:
* OptionID lưu lựa chọn được chọn (SingleChoice và MultipleChoice). Đối với MultipleChoice, mỗi lựa chọn của khách hàng sẽ được chèn thành một dòng riêng biệt với cùng ResponseID và QuestionID.
* RatingValue lưu số sao đánh giá (1->5) cho Rating.
* AnswerText lưu nội dung nhận xét cho Text.
* Sentiment lưu kết quả phân tích sắc thái nhận xét (Positive, Neutral, Negative).

---

## 8. ActivityLogs (Nhật ký hoạt động)

```sql
LogID
UserID
Action
Description
IPAddress
CreatedAt
```

---

## 9. Settings (Cấu hình tham số)

```sql
SettingKey
SettingValue
```

Ví dụ cấu hình:

```text
SYSTEM_NAME                     - Tên hệ thống hiển thị ở trang Admin
COMPANY_NAME                    - Tên công ty/doanh nghiệp
ALLOW_DUPLICATE_RESPONSE        - Bật/Tắt chống spam (0: Bật chống trùng, 1: Cho phép trùng)
ALERT_NEGATIVE_RESPONSE         - Bật/Tắt gửi mail cảnh báo phản hồi tiêu cực
ALERT_EMAIL_RECIPIENT           - Địa chỉ email nhận cảnh báo tiêu cực
ALERT_NEGATIVE_STAR_THRESHOLD   - Ngưỡng điểm đánh giá bị coi là tiêu cực (1-5 sao)
```

---

## 10. FeedbackResolutions (Xử lý khiếu nại)

```sql
ResolutionID
ResponseID
Status
Notes
ResolvedBy
ResolvedAt
CreatedAt
UpdatedAt
```

Quy tắc:
* Liên kết 1-1 với bảng Responses (`ResponseID` UNIQUE).
* Trạng thái `Status` gồm các giá trị: Pending, InProgress, Resolved.
* `ResolvedBy` liên kết với bảng Users (người cập nhật xử lý).

# 8. Bảo mật hệ thống

## Mật khẩu

```php
password_hash()
password_verify()
```

---

## SQL Injection

Bắt buộc sử dụng:

```php
PDO Prepared Statement
```

---

## XSS

```php
htmlspecialchars()
```

---

## Session

* Kiểm tra đăng nhập.
* Kiểm tra quyền truy cập.
* Tự động chuyển hướng khi hết phiên làm việc.

---

# 9. Nhật ký hệ thống

Ghi nhận:

* Đăng nhập
* Đăng xuất
* Tạo khảo sát
* Sửa khảo sát
* Xóa khảo sát
* Thêm chi nhánh
* Sửa chi nhánh

Lưu trong:

```text
ActivityLogs
```

---

# 10. Giao diện

## Yêu cầu

* Responsive
* Mobile First
* Hiện đại
* Dễ sử dụng

## Màu sắc

Primary:

* Blue

Secondary:

* White

Accent:

* Emerald

---

# 11. Phạm vi không triển khai

Không thực hiện:

* AI/Machine Learning nâng cao (sử dụng các mô hình đám mây trả phí bên ngoài)
* Ứng dụng di động độc lập (Mobile App Native)
* Kiến trúc Microservices
* Đăng nhập bên thứ ba (OAuth Google/Facebook)
* Kết nối WebSocket Realtime
* Cung cấp REST API công khai cho bên thứ ba

---

# 12. Tiêu chí đánh giá

## Kiến trúc

* MVC chuẩn
* Tách biệt Controller, Model, View

## Database

* SQL Server chuẩn hóa
* Quan hệ dữ liệu hợp lý
* Hỗ trợ đa chi nhánh

## Giao diện

* Tailwind CSS
* Responsive

## Chức năng

* Quản lý khảo sát & câu hỏi
* Sinh mã QR tự động
* Dashboard phân tích và trực quan hóa dữ liệu
* Quy trình xử lý khiếu nại và sắc thái phản hồi
* Thiết lập đa ngôn ngữ (VIE/ENG) & Thương hiệu chủ đạo
* Kết xuất báo cáo Excel & PDF

## Bảo mật

* Password Hash
* Prepared Statement
* XSS Protection

---

# 13. Kết quả mong đợi

Sau khi hoàn thành, hệ thống cho phép:

* Thu thập phản hồi khách hàng hiệu quả qua nhiều hình thức (Rating, Trắc nghiệm đơn, Trắc nghiệm chọn nhiều, Tự luận).
* Tùy biến linh hoạt giao diện và đa ngôn ngữ cho từng chiến dịch khảo sát.
* Tự động phát hiện và cảnh báo các ý kiến tiêu cực, đưa vào quy trình xử lý khiếu nại.
* Đánh giá chất lượng dịch vụ theo từng chi nhánh.
* Phân tích dữ liệu khảo sát theo thời gian.
* So sánh hiệu suất giữa các chi nhánh.
* Hỗ trợ nhà quản lý đưa ra quyết định cải thiện chất lượng dịch vụ.
* Có khả năng triển khai thực tế cho doanh nghiệp nhiều chi nhánh.

---

# 14. Phạm vi đồ án

Quy mô hệ thống:

* 10 bảng dữ liệu chi tiết
* 2 vai trò quản trị (SuperAdmin và BranchManager)
* 1 nhóm đối tượng khách hàng làm khảo sát ẩn danh
* Phân tích sắc thái (Sentiment Analysis) tiếng Việt dựa trên từ khóa
* Ticket quy trình xử lý khiếu nại (Feedback Resolution Workflow)
* Dashboard phân tích (Chart.js)
* Mã QR Code khảo sát cho từng chi nhánh
* Xuất báo cáo Excel/PDF chuyên nghiệp

Mức độ phù hợp:

* Đồ án môn học
* Đồ án cuối kỳ
* Dự án PHP MVC thực tế quy mô vừa và lớn
