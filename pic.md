# Sơ đồ ERD và Biểu đồ UML của hệ thống

Dưới đây là mã nguồn PlantUML để vẽ Sơ đồ cơ sở dữ liệu quan hệ (Entity Relationship Diagram - ERD). Bạn có thể copy toàn bộ mã trong khối code dưới đây và dán vào trang [plantuml.com](https://www.plantuml.com/) để kết xuất ảnh sơ đồ tự động.

## 1. Sơ đồ thực thể liên kết (ERD) - Cơ sở dữ liệu

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
skinparam class {
    BackgroundColor White
    BorderColor Black
    ArrowColor Black
}

entity "Branches (Chi nhánh)" as Branches {
    * BranchID : INT <<PK>> (IDENTITY)
    --
    * BranchName : NVARCHAR(150)
    Address : NVARCHAR(255)
    Phone : VARCHAR(20)
    Email : VARCHAR(100)
    Status : VARCHAR(20) ('Active', 'Inactive')
    CreatedAt : DATETIME
    UpdatedAt : DATETIME
}

entity "Users (Người dùng)" as Users {
    * UserID : INT <<PK>> (IDENTITY)
    --
    * Username : VARCHAR(50) <<UNIQUE>>
    * PasswordHash : VARCHAR(255)
    FullName : NVARCHAR(100)
    * Role : VARCHAR(20) ('SuperAdmin', 'BranchManager')
    BranchID : INT <<FK>>
    Status : VARCHAR(20) ('Active', 'Locked')
    CreatedAt : DATETIME
    UpdatedAt : DATETIME
}

entity "Surveys (Khảo sát)" as Surveys {
    * SurveyID : INT <<PK>> (IDENTITY)
    --
    BranchID : INT <<FK>> (NULL nếu dùng chung toàn hệ thống)
    * Title : NVARCHAR(255)
    Description : NVARCHAR(MAX)
    * StartDate : DATETIME
    * EndDate : DATETIME
    Status : INT (0:Draft, 1:Open, 2:Closed, 3:Deleted)
    CreatedAt : DATETIME
    UpdatedAt : DATETIME
}

entity "Questions (Câu hỏi)" as Questions {
    * QuestionID : INT <<PK>> (IDENTITY)
    --
    * SurveyID : INT <<FK>>
    * QuestionText : NVARCHAR(MAX)
    * QuestionType : VARCHAR(20) ('SingleChoice', 'Rating', 'Text')
    SortOrder : INT
    Status : VARCHAR(20) ('Active', 'Deleted')
    CreatedAt : DATETIME
    UpdatedAt : DATETIME
}

entity "QuestionOptions (Tùy chọn câu hỏi)" as QuestionOptions {
    * OptionID : INT <<PK>> (IDENTITY)
    --
    * QuestionID : INT <<FK>>
    * OptionText : NVARCHAR(255)
    SortOrder : INT
}

entity "Responses (Lượt phản hồi)" as Responses {
    * ResponseID : INT <<PK>> (IDENTITY)
    --
    * SurveyID : INT <<FK>>
    * BranchID : INT <<FK>>
    SubmittedAt : DATETIME
    IPAddress : VARCHAR(45)
    CookieToken : VARCHAR(255)
}

entity "Answers (Câu trả lời chi tiết)" as Answers {
    * AnswerID : INT <<PK>> (IDENTITY)
    --
    * ResponseID : INT <<FK>>
    * QuestionID : INT <<FK>>
    OptionID : INT <<FK>> (NULL nếu không phải SingleChoice)
    AnswerText : NVARCHAR(MAX) (NULL nếu không phải Text)
    RatingValue : INT (NULL nếu không phải Rating)
}

entity "ActivityLogs (Nhật ký)" as ActivityLogs {
    * LogID : INT <<PK>> (IDENTITY)
    --
    * UserID : INT <<FK>>
    * Action : NVARCHAR(100)
    Description : NVARCHAR(MAX)
    IPAddress : VARCHAR(45)
    CreatedAt : DATETIME
}

entity "Settings (Cấu hình)" as Settings {
    * SettingKey : VARCHAR(50) <<PK>>
    --
    * SettingValue : NVARCHAR(MAX)
}

' Định nghĩa quan hệ giữa các bảng
Branches ||--o{ Users : "Quản lý nhân sự tại chi nhánh"
Branches ||--o{ Surveys : "Khảo sát riêng của chi nhánh"
Branches ||--o{ Responses : "Nhận phản hồi tại chi nhánh"
Surveys ||--o{ Questions : "Chứa các câu hỏi"
Surveys ||--o{ Responses : "Thu thập lượt phản hồi"
Questions ||--o{ QuestionOptions : "Có các phương án lựa chọn"
Questions ||--o{ Answers : "Lưu trữ câu trả lời cho câu hỏi"
QuestionOptions ||--o{ Answers : "Lựa chọn đáp án trắc nghiệm"
Responses ||--o{ Answers : "Chi tiết các câu trả lời"
Users ||--o{ ActivityLogs : "Ghi nhận thao tác người dùng"
@endum
```

## 2. Sơ đồ Use Case tổng thể hệ thống

Dưới đây là mã nguồn PlantUML để vẽ Sơ đồ Use Case (Biểu đồ ca sử dụng) phiên bản tối giản và thu gọn. Các ca sử dụng đã được phân nhóm theo phân hệ để sơ đồ hiển thị cân đối, vừa vặn trên trang A4 khi in ấn:

```plantuml
@startuml
' Cấu hình sơ đồ gọn gàng, đơn sắc (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
left to right direction
scale 0.85

actor "Khách hàng\n(Customer)" as Customer
actor "Quản lý Chi nhánh\n(BranchManager)" as BranchManager
actor "Quản trị viên\n(SuperAdmin)" as SuperAdmin

' Mối quan hệ kế thừa vai trò quản trị
SuperAdmin -up-|> BranchManager

rectangle "Hệ thống Khảo sát Đa Chi nhánh" {
    package "Phân hệ Khách hàng" {
        usecase "Quét QR & Xem Portal" as UC_Portal
        usecase "Thực hiện Khảo sát" as UC_Survey
    }
    
    package "Phân hệ Quản lý Chi nhánh" {
        usecase "Đăng nhập & Đổi mật khẩu" as UC_Auth
        usecase "Xem Dashboard chi nhánh" as UC_Dashboard_Branch
        usecase "Tải/In QR Code Chi nhánh" as UC_QR_Branch
        usecase "Xuất Báo cáo Chi nhánh" as UC_Report_Branch
    }
    
    package "Phân hệ Hệ thống (Admin)" {
        usecase "Quản lý Chi nhánh & Users" as UC_Admin_Users
        usecase "Quản lý Khảo sát & Câu hỏi" as UC_Admin_Surveys
        usecase "Cấu hình & Nhật ký hệ thống" as UC_Admin_Settings
    }
}

Customer --> UC_Portal
Customer --> UC_Survey

BranchManager --> UC_Auth
BranchManager --> UC_Dashboard_Branch
BranchManager --> UC_QR_Branch
BranchManager --> UC_Report_Branch

SuperAdmin --> UC_Admin_Users
SuperAdmin --> UC_Admin_Surveys
SuperAdmin --> UC_Admin_Settings
@endum
```

## 3. Sơ đồ phân cấp chức năng (Functional Decomposition Diagram - FDD)

Dưới đây là mã nguồn PlantUML dạng WBS (Work Breakdown Structure) để vẽ Sơ đồ phân cấp chức năng của hệ thống. Bạn có thể copy dán vào [plantuml.com](https://www.plantuml.com/) để nhận sơ đồ cây phân cấp chức năng trắng đen phục vụ in ấn photo:

```plantuml
@startwbs
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0

* HỆ THỐNG KHẢO SÁT CHẤT LƯỢNG DỊCH VỤ
** Phân hệ Khách hàng (Public)
*** Quét mã QR Chi nhánh
*** Xem cổng khảo sát (Branch Portal)
*** Thực hiện biểu mẫu khảo sát
**** Đánh giá sao (Rating)
**** Chọn trắc nghiệm (Single Choice)
**** Nhập ý kiến tự luận (Text)
*** Gửi phản hồi & Nhận trang cảm ơn
** Phân hệ Quản lý Chi nhánh (BranchManager)
*** Đăng nhập & Đổi mật khẩu cá nhân
*** Xem Dashboard thống kê chi nhánh
**** Biểu đồ phân bố sao
**** Biểu đồ xu hướng phản hồi
*** Quản lý & Lấy mã QR Code chi nhánh
*** Kết xuất báo cáo chi nhánh (Excel/PDF)
** Phân hệ Quản trị hệ thống (SuperAdmin)
*** Quản lý tài khoản quản trị (Users)
*** Quản lý danh mục Chi nhánh (Branches)
*** Quản lý Chiến dịch khảo sát (Surveys)
**** Tạo, sửa, đóng/mở chiến dịch
**** Thiết lập bộ câu hỏi khảo sát
*** Xem Dashboard toàn cảnh hệ thống
**** So sánh điểm trung bình các chi nhánh
**** Xếp hạng Top 5 tốt nhất/cần cải thiện
*** Xem Nhật ký hệ thống (ActivityLogs)
*** Cấu hình cài đặt Anti-Spam & thương hiệu
*** Kết xuất báo cáo hệ thống (Excel/PDF)
@endwbs
```

## 4. Sơ đồ luồng dữ liệu (Data Flow Diagram - DFD)

Dưới đây là mã nguồn PlantUML để vẽ Sơ đồ luồng dữ liệu (gồm DFD Cấp 0 - Sơ đồ ngữ cảnh và DFD Cấp 1 - Quy trình chi tiết). Bạn có thể sao chép và dán vào [plantuml.com](https://www.plantuml.com/) để nhận sơ đồ trắng đen phục vụ in ấn photo:

### 4.1 DFD Cấp 0 (Context Diagram - Sơ đồ ngữ cảnh)

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
left to right direction
scale 0.9

actor "Khách hàng\n(Public Customer)" as Customer
actor "Quản lý Chi nhánh\n(BranchManager)" as BranchManager
actor "Quản trị viên\n(SuperAdmin)" as SuperAdmin

rectangle "Hệ thống Khảo sát & Phân tích Đa Chi nhánh" as System

Customer --> System : 1. Quét mã QR Chi nhánh\n2. Gửi phản hồi khảo sát
System --> Customer : 3. Hiển thị form khảo sát\n4. Trang cảm ơn

BranchManager --> System : 1. Yêu cầu in/tải QR Code\n2. Yêu cầu xem thống kê chi nhánh\n3. Yêu cầu xuất báo cáo
System --> BranchManager : 4. Cung cấp ảnh QR Code\n5. Hiển thị số liệu Dashboard\n6. Trả về file báo cáo (Excel/PDF)

SuperAdmin --> System : 1. Tạo chiến dịch & câu hỏi\n2. Cấu hình hệ thống & User/Chi nhánh\n3. Yêu cầu xem báo cáo toàn hệ thống
System --> SuperAdmin : 4. Phản hồi trạng thái thao tác\n5. Hiển thị Dashboard toàn cảnh\n6. Trả về file báo cáo (Excel/PDF)
@endum
```

### 4.2 DFD Cấp 1 (Sơ đồ luồng dữ liệu chi tiết)

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
scale 0.9

actor "Khách hàng\n(Public Customer)" as Customer
actor "Quản lý / Quản trị viên\n(Admin / Manager)" as Admin

rectangle "Quy trình hệ thống (DFD Level 1)" {
    usecase "1.0\nXác thực & Phân quyền" as P1
    usecase "2.0\nQuản lý Danh mục\n(User, Chi nhánh, Khảo sát)" as P2
    usecase "3.0\nPhân phối QR & Làm khảo sát" as P3
    usecase "4.0\nTổng hợp & Báo cáo" as P4
}

database "Branches CSDL" as D1
database "Users CSDL" as D2
database "Surveys / Questions CSDL" as D3
database "Responses / Answers CSDL" as D4

Admin --> P1 : Gửi thông tin đăng nhập
P1 --> Admin : Phản hồi trạng thái Session
P1 ..> D2 : Đối chiếu thông tin mật khẩu

Admin --> P2 : Thêm/sửa chi nhánh, user, khảo sát
P2 ..> D1 : Ghi/đọc chi nhánh
P2 ..> D2 : Ghi/đọc user
P2 ..> D3 : Ghi/đọc khảo sát & câu hỏi

Customer --> P3 : Quét mã QR chi nhánh
P3 ..> D1 : Kiểm tra trạng thái hoạt động chi nhánh
P3 ..> D3 : Tải câu hỏi khảo sát hoạt động
P3 --> Customer : Hiển thị form khảo sát trực tuyến
Customer --> P3 : Gửi phản hồi đánh giá
P3 ..> D4 : Lưu Response & Answers (Transaction)

Admin --> P4 : Yêu cầu xem Dashboard / Xuất báo cáo
P4 ..> D4 : Đọc dữ liệu phản hồi thô
P4 ..> D3 : Đọc thông tin cấu trúc câu hỏi
P4 ..> D1 : Đọc thông tin chi nhánh
P4 --> Admin : Biểu đồ trực quan & File báo cáo (Excel/PDF)
@endum
```

## 5. Các biểu đồ tuần tự (Sequence Diagrams)

Dưới đây là mã nguồn PlantUML để vẽ các Biểu đồ tuần tự cho 3 luồng hoạt động quan trọng nhất hệ thống. Bạn có thể sao chép và dán vào [plantuml.com](https://www.plantuml.com/) để nhận sơ đồ trắng đen phục vụ in ấn photo:

### 5.1 Biểu đồ tuần tự: Khách hàng làm khảo sát và Gửi phản hồi (Anti-Spam & Transaction)

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
scale 0.9

actor "Khách hàng" as Customer
boundary "Trình duyệt (Browser)" as Browser
control "ResponseController" as Controller
entity "Response / Answer Model" as Model
database "SQL Server" as DB

Customer -> Browser : 1. Truy cập Link Khảo sát
Browser -> Controller : 2. GET /index.php?controller=response&action=survey
activate Controller
Controller -> Model : 3. Đọc thông tin khảo sát & câu hỏi
activate Model
Model -> DB : 4. SELECT Surveys, Questions
activate DB
DB --> Model : Kết quả câu hỏi
deactivate DB
Model --> Controller : Dữ liệu khảo sát & bộ câu hỏi
deactivate Model
Controller --> Browser : 5. Hiển thị Form khảo sát
deactivate Controller

Customer -> Browser : 6. Điền câu trả lời & bấm "Gửi"
Browser -> Controller : 7. POST /index.php?controller=response&action=submit
activate Controller
Controller -> Controller : 8. Kiểm tra Anti-Spam (IP + Cookie Token)
alt Phát hiện Spam (ALLOW_DUPLICATE_RESPONSE = 0)
    Controller --> Browser : Hiển thị trang báo lỗi chặn Spam
else Hợp lệ
    Controller -> Model : 9. Ghi nhận phản hồi (Begin Transaction)
    activate Model
    Model -> DB : 10. INSERT INTO Responses
    activate DB
    DB --> Model : Trả về ResponseID
    deactivate DB
    Model -> DB : 11. INSERT INTO Answers (Lặp theo câu hỏi)
    activate DB
    DB --> Model : Ghi thành công
    deactivate DB
    Model -> Model : 12. Commit Transaction
    Model --> Controller : Ghi phản hồi thành công
    deactivate Model
    Controller -> Browser : 13. Lưu Cookie Token mới & Chuyển hướng
    deactivate Controller
    Browser --> Customer : Hiển thị trang Cảm ơn
end
@endum
```

### 5.2 Biểu đồ tuần tự: Xem Dashboard thống kê (SuperAdmin / BranchManager)

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
scale 0.9

actor "Quản lý / Admin" as User
boundary "Trình duyệt (Browser)" as Browser
control "DashboardController" as Controller
entity "Dashboard Model" as Model
database "SQL Server" as DB

User -> Browser : 1. Truy cập Trang Dashboard
Browser -> Controller : 2. GET /index.php?controller=dashboard&action=index
activate Controller
Controller -> Controller : 3. Kiểm tra Session (đã đăng nhập?)
alt Chưa đăng nhập
    Controller --> Browser : Redirect sang trang Login
else Đã đăng nhập
    Controller -> Model : 4. Lấy dữ liệu thống kê (Role, BranchID)
    activate Model
    Model -> DB : 5. SELECT COUNT, AVG, GROUP BY...
    activate DB
    DB --> Model : Trả về số liệu tổng hợp
    deactivate DB
    Model --> Controller : Trả về mảng dữ liệu thống kê
    deactivate Model
    Controller --> Browser : 6. Render Dashboard view + Truyền số liệu JSON
    deactivate Controller
    Browser -> Browser : 7. Chart.js vẽ biểu đồ (Pie, Bar, Line)
    Browser --> User : Hiển thị Dashboard trực quan kèm biểu đồ
end
@endum
```

### 5.3 Biểu đồ tuần tự: Đăng nhập hệ thống (Xác thực & Session)

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
scale 0.9

actor "Người dùng (Admin/Manager)" as Actor
boundary "Giao diện Login (View)" as View
control "AuthController" as Controller
entity "User Model" as Model
database "SQL Server" as DB

Actor -> View : 1. Nhập Username & Password -> Bấm Đăng nhập
View -> Controller : 2. POST /index.php?controller=auth&action=login
activate Controller
Controller -> Model : 3. Tìm người dùng theo Username
activate Model
Model -> DB : 4. SELECT * FROM Users WHERE Username = ?
activate DB
DB --> Model : Bản ghi thông tin người dùng
deactivate DB
Model --> Controller : Đối tượng User
deactivate Model
Controller -> Controller : 5. Xác thực password_verify(Password, PasswordHash)
alt Xác thực Thất bại
    Controller --> View : Hiển thị thông báo sai tài khoản/mật khẩu
else Xác thực Thành công
    Controller -> Controller : 6. Ghi thông tin User, Role, BranchID vào Session
    Controller -> Model : 7. Ghi nhật ký đăng nhập (ActivityLog)
    activate Model
    Model -> DB : 8. INSERT INTO ActivityLogs (User đăng nhập thành công)
    activate DB
    DB --> Model : Ghi log thành công
    deactivate DB
    Model --> Controller : Hoàn thành ghi log
    deactivate Model
    Controller --> View : 9. Chuyển hướng sang trang Dashboard (Redirect)
    deactivate Controller
    View --> Actor : Hiển thị Dashboard tương ứng
end
@endum
```

### 5.4 Biểu đồ tuần tự: Quản trị viên khởi tạo khảo sát và sinh mã QR Code (Admin / Manager)

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
scale 0.9

actor "Quản trị viên" as Admin
boundary "Giao diện Quản lý Khảo sát (View)" as View
control "SurveyController" as Controller
entity "Survey Model" as Model
control "PHPQRCode Library" as QR
database "SQL Server" as DB

Admin -> View : 1. Điền thông tin khảo sát & bấm "Lưu"
View -> Controller : 2. POST /index.php?controller=survey&action=create
activate Controller
Controller -> Model : 3. Tạo mới khảo sát
activate Model
Model -> DB : 4. INSERT INTO Surveys (Title, StartDate, EndDate...)
activate DB
DB --> Model : Trả về SurveyID
deactivate DB
Model --> Controller : Khởi tạo khảo sát thành công
deactivate Model

Controller -> QR : 5. Yêu cầu sinh mã QR Code cho chi nhánh/khảo sát
activate QR
QR -> QR : 6. Tạo nội dung URL chuyển tiếp\n(Ví dụ: index.php?controller=response&action=branch&branch_id=X)
QR -> QR : 7. Sinh ảnh vector SVG mã QR Code
QR --> Controller : Trả về dữ liệu ảnh SVG
deactivate QR

Controller -> View : 8. Hiển thị trang Xem QR Code
deactivate Controller
View --> Admin : Hiển thị mã QR Code & cho phép In/Tải xuống (SVG)
@endum
```

### 5.5 Biểu đồ tuần tự: Kết xuất báo cáo thống kê Excel / PDF (Admin / Manager)

```plantuml
@startuml
' Cấu hình giao diện sơ đồ trắng đen (Monochrome) phục vụ in ấn photo
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
scale 0.9

actor "Quản trị viên / Quản lý" as User
boundary "Giao diện Báo cáo (View)" as View
control "ReportController" as Controller
entity "Report Model" as Model
control "PhpSpreadsheet / DomPDF" as Lib
database "SQL Server" as DB

User -> View : 1. Chọn Khảo sát/Chi nhánh & Chọn kiểu xuất (Excel/PDF)
View -> Controller : 2. GET /index.php?controller=report&action=exportExcel (hoặc exportPDF)
activate Controller
Controller -> Model : 3. Truy vấn dữ liệu chi tiết câu trả lời
activate Model
Model -> DB : 4. SELECT * FROM Responses R JOIN Answers A...
activate DB
DB --> Model : Dữ liệu thô câu trả lời khách hàng
deactivate DB
Model --> Controller : Mảng dữ liệu kết quả
deactivate Model

alt Lựa chọn Xuất Excel
    Controller -> Lib : 5. Gọi thư viện PhpSpreadsheet
    activate Lib
    Lib -> Lib : 6. Đổ dữ liệu vào các Sheet & căn chỉnh định dạng cột
    Lib --> Controller : Trả về tệp tin Excel (.xlsx)
    deactivate Lib
    Controller --> View : 7. Gửi luồng dữ liệu file về Browser tải xuống
else Lựa chọn Xuất PDF
    Controller -> Lib : 5. Gọi thư viện DomPDF
    activate Lib
    Lib -> Lib : 6. Biên dịch mã HTML/CSS báo cáo A4 sang tệp PDF
    Lib --> Controller : Trả về tệp tin PDF (.pdf)
    deactivate Lib
    Controller --> View : 7. Gửi luồng dữ liệu file về Browser tải xuống
end
deactivate Controller
View --> User : Tải xuống file thành công (.xlsx hoặc .pdf)
@endum
```

## 6. Sơ đồ lớp chi tiết (Class Diagram - MVC Architecture)

Dưới đây là mã nguồn PlantUML để vẽ Sơ đồ lớp mô tả cấu trúc tĩnh của các Controller và Model trong kiến trúc MVC của hệ thống. Bạn có thể copy dán vào [plantuml.com](https://www.plantuml.com/) để nhận sơ đồ lớp đen trắng phục vụ in ấn photo:

```plantuml
@startuml
' Cấu hình sơ đồ lớp (Class Diagram) đơn sắc trắng đen
skinparam monochrome true
skinparam shadowing false
skinparam roundcorner 0
left to right direction
scale 0.8

package "Controllers (Lớp điều phối)" {
    class AuthController {
        + login() : void
        + logout() : void
        + changePassword() : void
    }
    class BranchController {
        + index() : void
        + create() : void
        + edit() : void
        + toggleStatus() : void
    }
    class SurveyController {
        + index() : void
        + create() : void
        + edit() : void
        + qrcode() : void
        + delete() : void
    }
    class QuestionController {
        + manage() : void
        + save() : void
        + delete() : void
    }
    class ResponseController {
        + survey() : void
        + submit() : void
        + thanks() : void
        + branch() : void
    }
    class DashboardController {
        + index() : void
    }
    class ReportController {
        + index() : void
        + detail() : void
        + exportExcel() : void
        + exportPDF() : void
    }
    class SettingController {
        + index() : void
        + save() : void
    }
}

package "Models (Lớp dữ liệu)" {
    class User {
        + UserID : int
        + Username : string
        + PasswordHash : string
        + Role : string
        + findByUsername(username) : User
        + create() : bool
        + verifyPassword() : bool
    }
    class Branch {
        + BranchID : int
        + BranchName : string
        + Status : string
        + getAll() : array
        + findById(id) : Branch
    }
    class Survey {
        + SurveyID : int
        + Title : string
        + Status : int
        + getActiveSurveys() : array
    }
    class Question {
        + QuestionID : int
        + QuestionType : string
        + getQuestionsBySurvey(surveyId) : array
    }
    class QuestionOption {
        + OptionID : int
        + OptionText : string
    }
    class Response {
        + ResponseID : int
        + saveResponseWithAnswers(data) : bool
    }
    class Answer {
        + AnswerID : int
        + OptionID : int
        + AnswerText : string
        + RatingValue : int
    }
    class ActivityLog {
        + LogID : int
        + log(userId, action, desc) : bool
    }
    class Setting {
        + SettingKey : string
        + SettingValue : string
        + getVal(key) : string
    }
}

' Mối quan hệ giữa Controllers và Models
AuthController --> User
AuthController --> ActivityLog

BranchController --> Branch
BranchController --> ActivityLog

SurveyController --> Survey
SurveyController --> Branch

QuestionController --> Question
QuestionController --> QuestionOption

ResponseController --> Survey
ResponseController --> Question
ResponseController --> Response
ResponseController --> Branch

DashboardController --> Survey
DashboardController --> Branch
DashboardController --> Response

ReportController --> Survey
ReportController --> Branch
ReportController --> Response
ReportController --> Answer

SettingController --> Setting
SettingController --> ActivityLog
@endum
```
