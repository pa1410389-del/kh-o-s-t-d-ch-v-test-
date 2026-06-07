-- 1. Bảng Chi nhánh (Branches)
CREATE TABLE Branches (
    BranchID INT IDENTITY(1,1) PRIMARY KEY,
    BranchName NVARCHAR(150) NOT NULL,
    Address NVARCHAR(255),
    Phone VARCHAR(20),
    Email VARCHAR(100),
    Status VARCHAR(20) DEFAULT 'Active', -- Active, Inactive
    CreatedAt DATETIME DEFAULT GETDATE(),
    UpdatedAt DATETIME DEFAULT GETDATE()
);

-- 2. Bảng Tài khoản người dùng (Users)
CREATE TABLE Users (
    UserID INT IDENTITY(1,1) PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    PasswordHash VARCHAR(255) NOT NULL,
    FullName NVARCHAR(100),
    Role VARCHAR(20) NOT NULL, -- SuperAdmin, BranchManager
    BranchID INT NULL, -- NULL nếu là SuperAdmin, có giá trị cụ thể nếu là Quản lý chi nhánh
    Status VARCHAR(20) DEFAULT 'Active', -- Active, Locked
    CreatedAt DATETIME DEFAULT GETDATE(),
    UpdatedAt DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (BranchID) REFERENCES Branches(BranchID)
);

-- 3. Bảng Mẫu Khảo sát (Surveys)
CREATE TABLE Surveys (
    SurveyID INT IDENTITY(1,1) PRIMARY KEY,
    BranchID INT NULL, -- NULL: Khảo sát dùng chung toàn hệ thống | Có ID: Khảo sát nội bộ riêng của chi nhánh đó
    Title NVARCHAR(255) NOT NULL,
    Title_EN NVARCHAR(255) NULL,
    Description NVARCHAR(MAX),
    Description_EN NVARCHAR(MAX) NULL,
    StartDate DATETIME NOT NULL,
    EndDate DATETIME NOT NULL,
    ThemeColor VARCHAR(50) DEFAULT 'blue',
    BannerLogo NVARCHAR(255) NULL,
    ThankYouMessage NVARCHAR(MAX) NULL,
    Status INT DEFAULT 1, -- 0: Draft, 1: Open, 2: Closed, 3: Deleted (Dùng để xóa mềm)
    CreatedAt DATETIME DEFAULT GETDATE(),
    UpdatedAt DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (BranchID) REFERENCES Branches(BranchID)
);

-- 4. Bảng Câu hỏi (Questions)
CREATE TABLE Questions (
    QuestionID INT IDENTITY(1,1) PRIMARY KEY,
    SurveyID INT NOT NULL,
    QuestionText NVARCHAR(MAX) NOT NULL,
    QuestionText_EN NVARCHAR(MAX) NULL,
    QuestionType VARCHAR(20) NOT NULL, -- SingleChoice, MultipleChoice, Rating, Text
    SortOrder INT DEFAULT 0,
    Status VARCHAR(20) DEFAULT 'Active', -- Active, Deleted (Dùng để xóa mềm)
    CreatedAt DATETIME DEFAULT GETDATE(),
    UpdatedAt DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (SurveyID) REFERENCES Surveys(SurveyID)
);

-- 5. Bảng Các tùy chọn câu hỏi (QuestionOptions - Chỉ dành cho Single Choice)
CREATE TABLE QuestionOptions (
    OptionID INT IDENTITY(1,1) PRIMARY KEY,
    QuestionID INT NOT NULL,
    OptionText NVARCHAR(255) NOT NULL,
    OptionText_EN NVARCHAR(255) NULL,
    SortOrder INT DEFAULT 0,
    FOREIGN KEY (QuestionID) REFERENCES Questions(QuestionID)
);

-- 6. Bảng Lượt phản hồi (Responses)
CREATE TABLE Responses (
    ResponseID INT IDENTITY(1,1) PRIMARY KEY,
    SurveyID INT NOT NULL,
    BranchID INT NOT NULL, -- Lưu trữ chính xác địa điểm khách hàng quét mã ghi nhận phản hồi
    SubmittedAt DATETIME DEFAULT GETDATE(),
    IPAddress VARCHAR(45),
    CookieToken VARCHAR(255),
    FOREIGN KEY (SurveyID) REFERENCES Surveys(SurveyID),
    FOREIGN KEY (BranchID) REFERENCES Branches(BranchID)
);

-- 7. Bảng Chi tiết câu trả lời (Answers)
-- Cấu hình ALLOW NULL cho OptionID, AnswerText, RatingValue giúp xử lý linh hoạt mọi loại câu hỏi trên 1 bảng
CREATE TABLE Answers (
    AnswerID INT IDENTITY(1,1) PRIMARY KEY,
    ResponseID INT NOT NULL,
    QuestionID INT NOT NULL,
    OptionID INT NULL,             -- Cần ALLOW NULL: Dùng lưu khóa ngoại khi QuestionType = SingleChoice hoặc MultipleChoice
    AnswerText NVARCHAR(MAX) NULL, -- Cần ALLOW NULL: Dùng lưu chuỗi văn bản khi QuestionType = Text
    RatingValue INT NULL,          -- Cần ALLOW NULL: Dùng lưu điểm số (1->5) khi QuestionType = Rating
    Sentiment VARCHAR(20) NULL,    -- Cần ALLOW NULL: Lưu kết quả phân tích sắc thái (Positive, Neutral, Negative)
    FOREIGN KEY (ResponseID) REFERENCES Responses(ResponseID),
    FOREIGN KEY (QuestionID) REFERENCES Questions(QuestionID),
    FOREIGN KEY (OptionID) REFERENCES QuestionOptions(OptionID)
);

-- 8. Nhật ký hoạt động hệ thống (ActivityLogs)
CREATE TABLE ActivityLogs (
    LogID INT IDENTITY(1,1) PRIMARY KEY,
    UserID INT NOT NULL,
    Action NVARCHAR(100) NOT NULL,
    Description NVARCHAR(MAX),
    IPAddress VARCHAR(45),
    CreatedAt DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);

-- 9. Bảng Cấu hình hệ thống (Settings)
CREATE TABLE Settings (
    SettingKey VARCHAR(50) PRIMARY KEY,
    SettingValue NVARCHAR(MAX) NOT NULL
);

-- 10. Bảng Xử lý khiếu nại (FeedbackResolutions)
CREATE TABLE FeedbackResolutions (
    ResolutionID INT IDENTITY(1,1) PRIMARY KEY,
    ResponseID INT NOT NULL UNIQUE,
    Status VARCHAR(20) DEFAULT 'Pending', -- Pending, InProgress, Resolved
    Notes NVARCHAR(MAX) NULL,
    ResolvedBy INT NULL,
    ResolvedAt DATETIME NULL,
    CreatedAt DATETIME DEFAULT GETDATE(),
    UpdatedAt DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (ResponseID) REFERENCES Responses(ResponseID),
    FOREIGN KEY (ResolvedBy) REFERENCES Users(UserID)
);