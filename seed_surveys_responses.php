<?php
// seed_surveys_responses.php
require_once 'config/database.php';

try {
    $db = Database::getConnection();
    
    // Bắt đầu transaction
    $db->beginTransaction();
    
    // 1. Kiểm tra xem đã có khảo sát nào chưa. Nếu có rồi, xóa đi để seed lại sạch sẽ.
    $db->exec("DELETE FROM Answers");
    $db->exec("DELETE FROM Responses");
    $db->exec("DELETE FROM QuestionOptions");
    $db->exec("DELETE FROM Questions");
    $db->exec("DELETE FROM Surveys");
    
    // Reset identity seed
    $db->exec("DBCC CHECKIDENT ('Surveys', RESEED, 0)");
    $db->exec("DBCC CHECKIDENT ('Questions', RESEED, 0)");
    $db->exec("DBCC CHECKIDENT ('QuestionOptions', RESEED, 0)");
    $db->exec("DBCC CHECKIDENT ('Responses', RESEED, 0)");
    $db->exec("DBCC CHECKIDENT ('Answers', RESEED, 0)");

    echo "Đã làm sạch dữ liệu cũ.\n";

    // 2. Thêm Khảo sát chung
    $sqlSurvey = "INSERT INTO Surveys (BranchID, Title, Description, StartDate, EndDate, Status, CreatedAt, UpdatedAt) 
                  VALUES (NULL, :title, :desc, :start, :end, 1, GETDATE(), GETDATE())";
    $stmtSurvey = $db->prepare($sqlSurvey);
    $stmtSurvey->execute([
        'title' => 'Khảo sát Chất lượng Dịch vụ Khách hàng CommUnity',
        'desc' => 'Để nâng cao trải nghiệm của Quý khách, xin vui lòng dành chút thời gian chia sẻ cảm nhận về dịch vụ của chúng tôi.',
        'start' => '2026-06-01 00:00:00',
        'end' => '2026-06-30 23:59:59'
    ]);
    
    // Lấy ID khảo sát vừa tạo
    $surveyId = $db->lastInsertId();
    echo "Đã tạo khảo sát ID: $surveyId\n";

    // 3. Thêm các câu hỏi
    $questionsData = [
        [
            'text' => 'Thái độ phục vụ của nhân viên tại quầy?',
            'type' => 'Rating',
            'order' => 1
        ],
        [
            'text' => 'Thời gian chờ đợi hoàn thành thủ tục?',
            'type' => 'Rating',
            'order' => 2
        ],
        [
            'text' => 'Không gian giao dịch và cơ sở vật chất?',
            'type' => 'Rating',
            'order' => 3
        ],
        [
            'text' => 'Quý khách biết đến dịch vụ của chúng tôi qua kênh nào?',
            'type' => 'SingleChoice',
            'order' => 4
        ],
        [
            'text' => 'Ý kiến đóng góp khác của quý khách để cải thiện dịch vụ?',
            'type' => 'Text',
            'order' => 5
        ]
    ];

    $questionIds = [];
    $sqlQuestion = "INSERT INTO Questions (SurveyID, QuestionText, QuestionType, SortOrder, Status, CreatedAt, UpdatedAt) 
                    VALUES (:survey_id, :text, :type, :order, 'Active', GETDATE(), GETDATE())";
    $stmtQuestion = $db->prepare($sqlQuestion);

    foreach ($questionsData as $q) {
        $stmtQuestion->execute([
            'survey_id' => $surveyId,
            'text' => $q['text'],
            'type' => $q['type'],
            'order' => $q['order']
        ]);
        $questionIds[$q['order']] = $db->lastInsertId();
    }
    
    echo "Đã tạo 5 câu hỏi thành công.\n";

    // 4. Thêm lựa chọn cho câu hỏi SingleChoice (câu hỏi số 4)
    $singleChoiceQId = $questionIds[4];
    $options = [
        'Mạng xã hội (Facebook, Tik Tok...)',
        'Bạn bè/Người thân giới thiệu',
        'Biển quảng cáo ngoài trời',
        'Khác'
    ];

    $optionIds = [];
    $sqlOption = "INSERT INTO QuestionOptions (QuestionID, OptionText, SortOrder) VALUES (:q_id, :text, :order)";
    $stmtOption = $db->prepare($sqlOption);
    
    foreach ($options as $idx => $optText) {
        $stmtOption->execute([
            'q_id' => $singleChoiceQId,
            'text' => $optText,
            'order' => $idx + 1
        ]);
        $optionIds[] = $db->lastInsertId();
    }
    echo "Đã tạo các tùy chọn cho câu hỏi SingleChoice.\n";

    // 5. Seed lượt phản hồi (Responses & Answers)
    // Branch 1: Chi nhánh Trung tâm - Hài lòng cực kỳ cao (điểm 4-5)
    // Branch 2: Chi nhánh Ngoại thành - Hài lòng cực kỳ thấp (điểm 1-2-3)
    
    $goodComments = [
        "Nhân viên rất thân thiện và nhiệt tình.",
        "Mọi thủ tục đều nhanh chóng, tôi không cần đợi lâu.",
        "Cơ sở vật chất sạch sẽ, có nước uống phục vụ chu đáo.",
        "Rất hài lòng, sẽ tiếp tục sử dụng dịch vụ.",
        "Không gian giao dịch sang trọng, mát mẻ.",
        "Nhân viên hỗ trợ tận tình hướng dẫn điền form.",
        "Dịch vụ chuyên nghiệp vượt mong đợi.",
        "Trải nghiệm tuyệt vời!"
    ];

    $badComments = [
        "Nhân viên nói chuyện cộc lốc, không hướng dẫn rõ ràng.",
        "Đợi hơn 1 tiếng đồng hồ mới đến lượt giao dịch, quá chậm!",
        "Điều hòa hỏng, nóng bức khó chịu.",
        "Thủ tục quá rườm rà phức tạp.",
        "Thái độ bảo vệ giữ xe không tốt.",
        "Cần cải tiến quy trình phục vụ.",
        "Thiếu nhân viên hỗ trợ khi đông khách.",
        "Mất thời gian xếp hàng vô ích."
    ];

    $sqlResponse = "INSERT INTO Responses (SurveyID, BranchID, SubmittedAt, IPAddress, CookieToken) 
                    VALUES (:survey_id, :branch_id, :sub_time, :ip, :token)";
    $stmtResponse = $db->prepare($sqlResponse);

    $sqlAnswer = "INSERT INTO Answers (ResponseID, QuestionID, OptionID, AnswerText, RatingValue) 
                  VALUES (:resp_id, :q_id, :opt_id, :text, :rating)";
    $stmtAnswer = $db->prepare($sqlAnswer);

    // Ngày nộp phản hồi ngẫu nhiên từ ngày 1/6 đến 5/6
    $now = time();

    // --- Seed Branch 1: High Performance (20 Lượt phản hồi) ---
    for ($i = 1; $i <= 20; $i++) {
        $subDate = date('Y-m-d H:i:s', strtotime("2026-06-01 09:00:00") + ($i * 12345) + rand(100, 3600));
        $ip = "192.168.1." . (10 + $i);
        $token = "cookie_token_branch1_" . $i . "_" . uniqid();

        $stmtResponse->execute([
            'survey_id' => $surveyId,
            'branch_id' => 1, // Chi nhánh Trung tâm
            'sub_time' => $subDate,
            'ip' => $ip,
            'token' => $token
        ]);
        $respId = $db->lastInsertId();

        // Trả lời 3 câu hỏi Rating (Điểm cao: 4 hoặc 5, thỉnh thoảng 3)
        for ($qNum = 1; $qNum <= 3; $qNum++) {
            $rand = rand(1, 100);
            if ($rand <= 70) {
                $rating = 5;
            } elseif ($rand <= 95) {
                $rating = 4;
            } else {
                $rating = 3;
            }

            $stmtAnswer->execute([
                'resp_id' => $respId,
                'q_id' => $questionIds[$qNum],
                'opt_id' => null,
                'text' => null,
                'rating' => $rating
            ]);
        }

        // Trả lời câu 4 (SingleChoice)
        $optVal = $optionIds[array_rand($optionIds)];
        $stmtAnswer->execute([
            'resp_id' => $respId,
            'q_id' => $singleChoiceQId,
            'opt_id' => $optVal,
            'text' => null,
            'rating' => null
        ]);

        // Trả lời câu 5 (Text)
        $comment = (rand(1, 100) <= 60) ? $goodComments[array_rand($goodComments)] : '';
        $stmtAnswer->execute([
            'resp_id' => $respId,
            'q_id' => $questionIds[5],
            'opt_id' => null,
            'text' => $comment !== '' ? $comment : null,
            'rating' => null
        ]);
    }

    // --- Seed Branch 2: Low Performance (20 Lượt phản hồi) ---
    for ($i = 1; $i <= 20; $i++) {
        $subDate = date('Y-m-d H:i:s', strtotime("2026-06-01 10:00:00") + ($i * 14321) + rand(100, 3600));
        $ip = "192.168.2." . (20 + $i);
        $token = "cookie_token_branch2_" . $i . "_" . uniqid();

        $stmtResponse->execute([
            'survey_id' => $surveyId,
            'branch_id' => 2, // Chi nhánh Ngoại thành
            'sub_time' => $subDate,
            'ip' => $ip,
            'token' => $token
        ]);
        $respId = $db->lastInsertId();

        // Trả lời 3 câu hỏi Rating (Điểm thấp: 1 hoặc 2, thỉnh thoảng 3)
        for ($qNum = 1; $qNum <= 3; $qNum++) {
            $rand = rand(1, 100);
            if ($rand <= 55) {
                $rating = 1;
            } elseif ($rand <= 85) {
                $rating = 2;
            } else {
                $rating = 3;
            }

            $stmtAnswer->execute([
                'resp_id' => $respId,
                'q_id' => $questionIds[$qNum],
                'opt_id' => null,
                'text' => null,
                'rating' => $rating
            ]);
        }

        // Trả lời câu 4 (SingleChoice)
        $optVal = $optionIds[array_rand($optionIds)];
        $stmtAnswer->execute([
            'resp_id' => $respId,
            'q_id' => $singleChoiceQId,
            'opt_id' => $optVal,
            'text' => null,
            'rating' => null
        ]);

        // Trả lời câu 5 (Text)
        $comment = (rand(1, 100) <= 70) ? $badComments[array_rand($badComments)] : '';
        $stmtAnswer->execute([
            'resp_id' => $respId,
            'q_id' => $questionIds[5],
            'opt_id' => null,
            'text' => $comment !== '' ? $comment : null,
            'rating' => null
        ]);
    }

    $db->commit();
    echo "Đã seed thành công khảo sát và 40 phản hồi có sự chênh lệch hiệu suất rõ rệt!\n";
    
} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    echo "SEED THẤT BẠI: " . $e->getMessage() . "\n";
}
