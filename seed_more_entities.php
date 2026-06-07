<?php
// seed_more_entities.php
require_once 'config/database.php';

try {
    $db = Database::getConnection();
    $db->beginTransaction();
    
    echo "=== BẮT ĐẦU SEED CHI NHÁNH & KHẢO SÁT MẪU ===\n";

    // 1. Thêm các chi nhánh mới nếu chưa tồn tại
    $newBranches = [
        [
            'name' => 'Chi nhánh Cầu Giấy',
            'address' => '123 Cầu Giấy, Hà Nội',
            'phone' => '0243123456',
            'email' => 'caugiay@surveysystem.com',
            'status' => 'Active'
        ],
        [
            'name' => 'Chi nhánh Quận 1',
            'address' => '456 Lê Lợi, Quận 1, TP. HCM',
            'phone' => '0283987654',
            'email' => 'quan1@surveysystem.com',
            'status' => 'Active'
        ],
        [
            'name' => 'Chi nhánh Đà Nẵng',
            'address' => '789 Nguyễn Văn Linh, Đà Nẵng',
            'phone' => '02363555666',
            'email' => 'danang@surveysystem.com',
            'status' => 'Active'
        ],
        [
            'name' => 'Chi nhánh Hải Phòng',
            'address' => '101 Lạch Tray, Hải Phòng',
            'phone' => '02253444555',
            'email' => 'haiphong@surveysystem.com',
            'status' => 'Inactive' // Chi nhánh ngưng hoạt động để test
        ]
    ];

    $branchIds = [];
    
    // Lấy danh sách chi nhánh cũ
    $stmtExistBranches = $db->query("SELECT BranchID, BranchName FROM Branches");
    $existingBranches = $stmtExistBranches->fetchAll(PDO::FETCH_KEY_PAIR);

    $sqlInsertBranch = "INSERT INTO Branches (BranchName, Address, Phone, Email, Status, CreatedAt, UpdatedAt) 
                        VALUES (:name, :address, :phone, :email, :status, GETDATE(), GETDATE())";
    $stmtInsertBranch = $db->prepare($sqlInsertBranch);

    foreach ($newBranches as $b) {
        $foundId = array_search($b['name'], $existingBranches);
        if ($foundId !== false) {
            echo "Chi nhánh '{$b['name']}' đã tồn tại (ID: $foundId).\n";
            $branchIds[$b['name']] = $foundId;
        } else {
            $stmtInsertBranch->execute([
                'name' => $b['name'],
                'address' => $b['address'],
                'phone' => $b['phone'],
                'email' => $b['email'],
                'status' => $b['status']
            ]);
            $newId = $db->lastInsertId();
            echo "Đã thêm chi nhánh '{$b['name']}' (ID: $newId).\n";
            $branchIds[$b['name']] = $newId;
        }
    }

    // Lấy tất cả chi nhánh để làm danh sách seed phản hồi
    $stmtAllBranches = $db->query("SELECT BranchID, BranchName FROM Branches WHERE Status = 'Active'");
    $activeBranches = $stmtAllBranches->fetchAll(PDO::FETCH_ASSOC);

    // 2. Thêm các mẫu khảo sát mới
    // Khảo sát 2: Khảo sát ý kiến sản phẩm mới
    $survey2Title = 'Khảo sát ý kiến sản phẩm mới (Thử nghiệm)';
    $stmtExistSurvey = $db->prepare("SELECT SurveyID FROM Surveys WHERE Title = :title");
    $stmtExistSurvey->execute(['title' => $survey2Title]);
    $survey2Id = $stmtExistSurvey->fetchColumn();

    if ($survey2Id) {
        echo "Khảo sát '{$survey2Title}' đã tồn tại (ID: $survey2Id).\n";
    } else {
        $sqlSurvey = "INSERT INTO Surveys (BranchID, Title, Description, StartDate, EndDate, Status, CreatedAt, UpdatedAt) 
                      VALUES (NULL, :title, :desc, :start, :end, 1, GETDATE(), GETDATE())";
        $stmtSurvey = $db->prepare($sqlSurvey);
        $stmtSurvey->execute([
            'title' => $survey2Title,
            'desc' => 'Khảo sát khách hàng về dòng sản phẩm mới ra mắt trong tháng 6.',
            'start' => '2026-06-01 00:00:00',
            'end' => '2026-06-30 23:59:59'
        ]);
        $survey2Id = $db->lastInsertId();
        echo "Đã tạo khảo sát '{$survey2Title}' (ID: $survey2Id).\n";

        // Thêm câu hỏi cho Khảo sát 2
        $questionsS2 = [
            ['text' => 'Quý khách đánh giá thế nào về thiết kế bao bì mới?', 'type' => 'Rating', 'order' => 1],
            ['text' => 'Mức độ hài lòng của quý khách về hương vị của sản phẩm?', 'type' => 'Rating', 'order' => 2],
            ['text' => 'Quý khách nhận được sản phẩm mẫu từ nguồn nào?', 'type' => 'SingleChoice', 'order' => 3],
            ['text' => 'Vui lòng để lại góp ý khác để chúng tôi hoàn thiện sản phẩm.', 'type' => 'Text', 'order' => 4]
        ];

        $sqlQuestion = "INSERT INTO Questions (SurveyID, QuestionText, QuestionType, SortOrder, Status, CreatedAt, UpdatedAt) 
                        VALUES (:survey_id, :text, :type, :order, 'Active', GETDATE(), GETDATE())";
        $stmtQuestion = $db->prepare($sqlQuestion);

        $qIdsS2 = [];
        foreach ($questionsS2 as $q) {
            $stmtQuestion->execute([
                'survey_id' => $survey2Id,
                'text' => $q['text'],
                'type' => $q['type'],
                'order' => $q['order']
            ]);
            $qIdsS2[$q['order']] = $db->lastInsertId();
        }

        // Thêm options cho câu hỏi SingleChoice (Câu 3)
        $q3Id = $qIdsS2[3];
        $optionsS2 = ['Tại quầy giao dịch', 'Sự kiện ngoài trời', 'Được giao tận nơi', 'Khác'];
        $sqlOption = "INSERT INTO QuestionOptions (QuestionID, OptionText, SortOrder) VALUES (:q_id, :text, :order)";
        $stmtOption = $db->prepare($sqlOption);
        $optIdsS2 = [];
        foreach ($optionsS2 as $idx => $optText) {
            $stmtOption->execute([
                'q_id' => $q3Id,
                'text' => $optText,
                'order' => $idx + 1
            ]);
            $optIdsS2[] = $db->lastInsertId();
        }

        // Seed phản hồi cho Khảo sát 2
        // Mỗi chi nhánh active nhận 10 phản hồi
        $goodComments = ["Bao bì đẹp mắt, hương vị thơm ngon.", "Thực sự rất thích sản phẩm này.", "Hy vọng sớm bán rộng rãi.", "Hương vị vừa miệng."];
        $badComments = ["Vị hơi ngọt quá.", "Bao bì mở hơi khó.", "Không ấn tượng lắm.", "Cần cải thiện chất lượng thêm."];
        
        $sqlResponse = "INSERT INTO Responses (SurveyID, BranchID, SubmittedAt, IPAddress, CookieToken) VALUES (:survey_id, :branch_id, :sub_time, :ip, :token)";
        $stmtResponse = $db->prepare($sqlResponse);
        $sqlAnswer = "INSERT INTO Answers (ResponseID, QuestionID, OptionID, AnswerText, RatingValue) VALUES (:resp_id, :q_id, :opt_id, :text, :rating)";
        $stmtAnswer = $db->prepare($sqlAnswer);

        foreach ($activeBranches as $branch) {
            $bId = $branch['BranchID'];
            for ($k = 1; $k <= 10; $k++) {
                $subDate = date('Y-m-d H:i:s', strtotime("2026-06-02 08:00:00") + ($k * 7200) + rand(100, 1800));
                $ip = "192.168.{$bId}." . rand(50, 150);
                $token = "token_s2_{$bId}_{$k}_" . uniqid();
                
                $stmtResponse->execute(['survey_id' => $survey2Id, 'branch_id' => $bId, 'sub_time' => $subDate, 'ip' => $ip, 'token' => $token]);
                $respId = $db->lastInsertId();
                
                // Q1: Rating thiết kế (random 3-5)
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdsS2[1], 'opt_id' => null, 'text' => null, 'rating' => rand(3, 5)]);
                
                // Q2: Rating hương vị (random 2-5)
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdsS2[2], 'opt_id' => null, 'text' => null, 'rating' => rand(2, 5)]);
                
                // Q3: SingleChoice
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $q3Id, 'opt_id' => $optIdsS2[array_rand($optIdsS2)], 'text' => null, 'rating' => null]);
                
                // Q4: Text
                $cmt = (rand(1, 10) <= 6) ? (($bId % 2 == 0) ? $badComments[array_rand($badComments)] : $goodComments[array_rand($goodComments)]) : null;
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdsS2[4], 'opt_id' => null, 'text' => $cmt, 'rating' => null]);
            }
        }
        echo "-> Đã sinh phản hồi cho Khảo sát 2.\n";
    }

    // Khảo sát 3: Đánh giá Dịch vụ Bảo hành & Hỗ trợ kỹ thuật
    $survey3Title = 'Đánh giá Dịch vụ Bảo hành & Hỗ trợ kỹ thuật';
    $stmtExistSurvey->execute(['title' => $survey3Title]);
    $survey3Id = $stmtExistSurvey->fetchColumn();

    if ($survey3Id) {
        echo "Khảo sát '{$survey3Title}' đã tồn tại (ID: $survey3Id).\n";
    } else {
        $sqlSurvey = "INSERT INTO Surveys (BranchID, Title, Description, StartDate, EndDate, Status, CreatedAt, UpdatedAt) 
                      VALUES (NULL, :title, :desc, :start, :end, 1, GETDATE(), GETDATE())";
        $stmtSurvey = $db->prepare($sqlSurvey);
        $stmtSurvey->execute([
            'title' => $survey3Title,
            'desc' => 'Thu thập ý kiến đóng góp của quý khách khi thực hiện bảo hành thiết bị tại các chi nhánh.',
            'start' => '2026-05-15 00:00:00',
            'end' => '2026-06-15 23:59:59'
        ]);
        $survey3Id = $db->lastInsertId();
        echo "Đã tạo khảo sát '{$survey3Title}' (ID: $survey3Id).\n";

        // Thêm câu hỏi cho Khảo sát 3
        $questionsS3 = [
            ['text' => 'Tác phong và năng lực xử lý của kỹ thuật viên bảo hành?', 'type' => 'Rating', 'order' => 1],
            ['text' => 'Mức độ khắc phục lỗi sản phẩm của chúng tôi?', 'type' => 'Rating', 'order' => 2],
            ['text' => 'Ý kiến đóng góp khác của quý khách?', 'type' => 'Text', 'order' => 3]
        ];

        $sqlQuestion = "INSERT INTO Questions (SurveyID, QuestionText, QuestionType, SortOrder, Status, CreatedAt, UpdatedAt) 
                        VALUES (:survey_id, :text, :type, :order, 'Active', GETDATE(), GETDATE())";
        $stmtQuestion = $db->prepare($sqlQuestion);

        $qIdsS3 = [];
        foreach ($questionsS3 as $q) {
            $stmtQuestion->execute([
                'survey_id' => $survey3Id,
                'text' => $q['text'],
                'type' => $q['type'],
                'order' => $q['order']
            ]);
            $qIdsS3[$q['order']] = $db->lastInsertId();
        }

        // Seed phản hồi cho Khảo sát 3
        $sqlResponse = "INSERT INTO Responses (SurveyID, BranchID, SubmittedAt, IPAddress, CookieToken) VALUES (:survey_id, :branch_id, :sub_time, :ip, :token)";
        $stmtResponse = $db->prepare($sqlResponse);
        $sqlAnswer = "INSERT INTO Answers (ResponseID, QuestionID, OptionID, AnswerText, RatingValue) VALUES (:resp_id, :q_id, :opt_id, :text, :rating)";
        $stmtAnswer = $db->prepare($sqlAnswer);

        foreach ($activeBranches as $branch) {
            $bId = $branch['BranchID'];
            for ($k = 1; $k <= 8; $k++) {
                $subDate = date('Y-m-d H:i:s', strtotime("2026-05-20 09:00:00") + ($k * 15300) + rand(100, 1800));
                $ip = "192.168.{$bId}." . rand(10, 99);
                $token = "token_s3_{$bId}_{$k}_" . uniqid();
                
                $stmtResponse->execute(['survey_id' => $survey3Id, 'branch_id' => $bId, 'sub_time' => $subDate, 'ip' => $ip, 'token' => $token]);
                $respId = $db->lastInsertId();
                
                // Q1: Rating Tác phong (random 3-5, riêng chi nhánh 2 thì 1-3)
                $ratingVal = ($bId == 2) ? rand(1, 3) : rand(3, 5);
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdsS3[1], 'opt_id' => null, 'text' => null, 'rating' => $ratingVal]);
                
                // Q2: Rating khắc phục lỗi
                $ratingVal2 = ($bId == 2) ? rand(1, 3) : rand(4, 5);
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdsS3[2], 'opt_id' => null, 'text' => null, 'rating' => $ratingVal2]);
                
                // Q3: Text
                $cmt = ($ratingVal < 3) ? "Kỹ thuật viên chưa nhiệt tình lắm." : "Dịch vụ nhanh gọn, kỹ thuật tay nghề cao.";
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdsS3[3], 'opt_id' => null, 'text' => (rand(1, 2) == 1) ? $cmt : null, 'rating' => null]);
            }
        }
        echo "-> Đã sinh phản hồi cho Khảo sát 3.\n";
    }

    // Khảo sát 4: Khảo sát nội bộ nhân viên (Draft)
    $survey4Title = 'Khảo sát mức độ gắn kết của nhân viên 2026';
    $stmtExistSurvey->execute(['title' => $survey4Title]);
    $survey4Id = $stmtExistSurvey->fetchColumn();

    if ($survey4Id) {
        echo "Khảo sát '{$survey4Title}' đã tồn tại (ID: $survey4Id).\n";
    } else {
        $sqlSurvey = "INSERT INTO Surveys (BranchID, Title, Description, StartDate, EndDate, Status, CreatedAt, UpdatedAt) 
                      VALUES (NULL, :title, :desc, :start, :end, 0, GETDATE(), GETDATE())"; // Status = 0 (Draft)
        $stmtSurvey = $db->prepare($sqlSurvey);
        $stmtSurvey->execute([
            'title' => $survey4Title,
            'desc' => 'Khảo sát nội bộ khảo sát định kỳ về môi trường làm việc.',
            'start' => '2026-07-01 00:00:00',
            'end' => '2026-07-31 23:59:59'
        ]);
        $survey4Id = $db->lastInsertId();
        echo "Đã tạo khảo sát Draft '{$survey4Title}' (ID: $survey4Id).\n";

        // Thêm câu hỏi
        $sqlQuestion = "INSERT INTO Questions (SurveyID, QuestionText, QuestionType, SortOrder, Status, CreatedAt, UpdatedAt) 
                        VALUES (:survey_id, :text, :type, :order, 'Active', GETDATE(), GETDATE())";
        $stmtQuestion = $db->prepare($sqlQuestion);
        $stmtQuestion->execute([
            'survey_id' => $survey4Id,
            'text' => 'Bạn cảm thấy môi trường làm việc hiện tại như thế nào?',
            'type' => 'Text',
            'order' => 1
        ]);
    }

    // Khảo sát 5: Khảo sát chương trình khuyến mãi cuối năm 2025 (Closed)
    $survey5Title = 'Khảo sát Ý kiến Khách hàng về Chương trình Tri ân 2025';
    $stmtExistSurvey->execute(['title' => $survey5Title]);
    $survey5Id = $stmtExistSurvey->fetchColumn();

    if ($survey5Id) {
        echo "Khảo sát '{$survey5Title}' đã tồn tại (ID: $survey5Id).\n";
    } else {
        $sqlSurvey = "INSERT INTO Surveys (BranchID, Title, Description, StartDate, EndDate, Status, CreatedAt, UpdatedAt) 
                      VALUES (NULL, :title, :desc, :start, :end, 2, GETDATE(), GETDATE())"; // Status = 2 (Closed)
        $stmtSurvey = $db->prepare($sqlSurvey);
        $stmtSurvey->execute([
            'title' => $survey5Title,
            'desc' => 'Đánh giá hiệu quả chương trình khuyến mãi cuối năm 2025.',
            'start' => '2025-12-01 00:00:00',
            'end' => '2025-12-31 23:59:59'
        ]);
        $survey5Id = $db->lastInsertId();
        echo "Đã tạo khảo sát Closed '{$survey5Title}' (ID: $survey5Id).\n";

        // Thêm câu hỏi
        $sqlQuestion = "INSERT INTO Questions (SurveyID, QuestionText, QuestionType, SortOrder, Status, CreatedAt, UpdatedAt) 
                        VALUES (:survey_id, :text, :type, :order, 'Active', GETDATE(), GETDATE())";
        $stmtQuestion = $db->prepare($sqlQuestion);
        $stmtQuestion->execute([
            'survey_id' => $survey5Id,
            'text' => 'Mức độ hài lòng của quý khách về các quà tặng tri ân?',
            'type' => 'Rating',
            'order' => 1
        ]);
        $qIdS5 = $db->lastInsertId();

        $stmtQuestion->execute([
            'survey_id' => $survey5Id,
            'text' => 'Ý kiến đóng góp khác?',
            'type' => 'Text',
            'order' => 2
        ]);
        $qIdS5_2 = $db->lastInsertId();

        // Seed phản hồi lịch sử năm 2025 cho khảo sát này
        $sqlResponse = "INSERT INTO Responses (SurveyID, BranchID, SubmittedAt, IPAddress, CookieToken) VALUES (:survey_id, :branch_id, :sub_time, :ip, :token)";
        $stmtResponse = $db->prepare($sqlResponse);
        $sqlAnswer = "INSERT INTO Answers (ResponseID, QuestionID, OptionID, AnswerText, RatingValue) VALUES (:resp_id, :q_id, :opt_id, :text, :rating)";
        $stmtAnswer = $db->prepare($sqlAnswer);

        foreach ($activeBranches as $branch) {
            $bId = $branch['BranchID'];
            for ($k = 1; $k <= 5; $k++) {
                $subDate = date('Y-m-d H:i:s', strtotime("2025-12-15 10:00:00") + ($k * 3600 * 4) + rand(100, 1800));
                $ip = "192.168.{$bId}." . rand(151, 200);
                $token = "token_s5_{$bId}_{$k}_" . uniqid();
                
                $stmtResponse->execute(['survey_id' => $survey5Id, 'branch_id' => $bId, 'sub_time' => $subDate, 'ip' => $ip, 'token' => $token]);
                $respId = $db->lastInsertId();
                
                // Q1: Rating
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdS5, 'opt_id' => null, 'text' => null, 'rating' => rand(4, 5)]);
                // Q2: Text
                $stmtAnswer->execute(['resp_id' => $respId, 'q_id' => $qIdS5_2, 'opt_id' => null, 'text' => "Quà tặng ý nghĩa.", 'rating' => null]);
            }
        }
        echo "-> Đã sinh phản hồi cho Khảo sát 5 (Khảo sát cũ đã đóng).\n";
    }

    $db->commit();
    echo "\n=== SEED THÀNH CÔNG TẤT CẢ CHI NHÁNH & KHẢO SÁT MẪU MỚI ===\n";
    
} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    echo "\nSEED THẤT BẠI: " . $e->getMessage() . "\n";
}
