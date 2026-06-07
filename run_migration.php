<?php
// run_migration.php
require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getConnection();
    echo "Kết nối CSDL thành công. Đang chạy migrations...\n";

    // 1. Tạo bảng FeedbackResolutions nếu chưa có
    $sql1 = "
    IF OBJECT_ID('FeedbackResolutions', 'U') IS NULL
    BEGIN
        CREATE TABLE FeedbackResolutions (
            ResolutionID INT IDENTITY(1,1) PRIMARY KEY,
            ResponseID INT NOT NULL UNIQUE,
            Status VARCHAR(20) DEFAULT 'Pending',
            Notes NVARCHAR(MAX) NULL,
            ResolvedBy INT NULL,
            ResolvedAt DATETIME NULL,
            CreatedAt DATETIME DEFAULT GETDATE(),
            UpdatedAt DATETIME DEFAULT GETDATE(),
            FOREIGN KEY (ResponseID) REFERENCES Responses(ResponseID),
            FOREIGN KEY (ResolvedBy) REFERENCES Users(UserID)
        );
        PRINT 'Da tao bang FeedbackResolutions';
    END
    ELSE
    BEGIN
        PRINT 'Bang FeedbackResolutions da ton tai';
    END
    ";
    $db->exec($sql1);

    // 2. Thêm cột Sentiment vào bảng Answers
    $sql2 = "
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('Answers') AND name = 'Sentiment')
    BEGIN
        ALTER TABLE Answers ADD Sentiment VARCHAR(20) NULL;
        PRINT 'Da them cot Sentiment vao bang Answers';
    END
    ELSE
    BEGIN
        PRINT 'Cot Sentiment da ton tai trong bang Answers';
    END
    ";
    $db->exec($sql2);

    // 3. Thêm cột ThemeColor, BannerLogo, ThankYouMessage, Title_EN, Description_EN vào bảng Surveys
    $sql3 = "
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('Surveys') AND name = 'ThemeColor')
    BEGIN
        ALTER TABLE Surveys ADD ThemeColor VARCHAR(50) DEFAULT 'blue';
        PRINT 'Da them cot ThemeColor vao bang Surveys';
    END
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('Surveys') AND name = 'BannerLogo')
    BEGIN
        ALTER TABLE Surveys ADD BannerLogo NVARCHAR(255) NULL;
        PRINT 'Da them cot BannerLogo vao bang Surveys';
    END
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('Surveys') AND name = 'ThankYouMessage')
    BEGIN
        ALTER TABLE Surveys ADD ThankYouMessage NVARCHAR(MAX) NULL;
        PRINT 'Da them cot ThankYouMessage vao bang Surveys';
    END
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('Surveys') AND name = 'Title_EN')
    BEGIN
        ALTER TABLE Surveys ADD Title_EN NVARCHAR(255) NULL;
        PRINT 'Da them cot Title_EN vao bang Surveys';
    END
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('Surveys') AND name = 'Description_EN')
    BEGIN
        ALTER TABLE Surveys ADD Description_EN NVARCHAR(MAX) NULL;
        PRINT 'Da them cot Description_EN vao bang Surveys';
    END
    ";
    $db->exec($sql3);

    // 4. Thêm cột QuestionText_EN vào bảng Questions
    $sql4 = "
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('Questions') AND name = 'QuestionText_EN')
    BEGIN
        ALTER TABLE Questions ADD QuestionText_EN NVARCHAR(MAX) NULL;
        PRINT 'Da them cot QuestionText_EN vao bang Questions';
    END
    else
    begin
        print 'Cot QuestionText_EN da ton tai';
    end
    ";
    $db->exec($sql4);

    // 5. Thêm cột OptionText_EN vào bảng QuestionOptions
    $sql5 = "
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('QuestionOptions') AND name = 'OptionText_EN')
    BEGIN
        ALTER TABLE QuestionOptions ADD OptionText_EN NVARCHAR(255) NULL;
        PRINT 'Da them cot OptionText_EN vao bang QuestionOptions';
    END
    else
    begin
        print 'Cot OptionText_EN da ton tai';
    end
    ";
    $db->exec($sql5);

    echo "Hoàn thành chạy migrations thành công!\n";

} catch (Exception $e) {
    echo "Lỗi khi chạy migrations: " . $e->getMessage() . "\n";
}
