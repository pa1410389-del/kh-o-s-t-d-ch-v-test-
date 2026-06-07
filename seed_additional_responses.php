<?php
// seed_additional_responses.php
require_once 'config/database.php';

try {
    $db = Database::getConnection();
    
    // 1. Lấy tất cả khảo sát đang hoạt động (Status = 1)
    $stmt = $db->query("SELECT SurveyID, Title, BranchID FROM Surveys WHERE Status = 1");
    $surveys = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($surveys)) {
        echo "Không tìm thấy khảo sát nào đang ở trạng thái hoạt động (Status = 1).\n";
        exit;
    }
    
    // 2. Lấy danh sách chi nhánh hoạt động
    $stmtBranches = $db->query("SELECT BranchID, BranchName FROM Branches WHERE Status = 'Active'");
    $allBranches = $stmtBranches->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($allBranches)) {
        echo "Không tìm thấy chi nhánh nào đang hoạt động (Status = 'Active').\n";
        exit;
    }
    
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

    $neutralComments = [
        "Dịch vụ bình thường, không có gì nổi bật.",
        "Thủ tục tạm ổn, nhưng phòng chờ hơi chật.",
        "Nhân viên làm việc nhanh nhưng mặt hơi nghiêm nghị.",
        "Cần cải thiện tốc độ làm thủ tục vào giờ cao điểm.",
        "Không gian sạch sẽ nhưng hơi ồn ào."
    ];

    $db->beginTransaction();
    
    $sqlResponse = "INSERT INTO Responses (SurveyID, BranchID, SubmittedAt, IPAddress, CookieToken) 
                    VALUES (:survey_id, :branch_id, :sub_time, :ip, :token)";
    $stmtResponse = $db->prepare($sqlResponse);

    $sqlAnswer = "INSERT INTO Answers (ResponseID, QuestionID, OptionID, AnswerText, RatingValue) 
                  VALUES (:resp_id, :q_id, :opt_id, :text, :rating)";
    $stmtAnswer = $db->prepare($sqlAnswer);

    $totalResponsesSeeded = 0;
    
    foreach ($surveys as $survey) {
        $surveyId = $survey['SurveyID'];
        echo "Đang xử lý khảo sát ID {$surveyId}: '{$survey['Title']}'...\n";
        
        // Lấy tất cả câu hỏi của khảo sát này
        $stmtQuestions = $db->prepare("SELECT QuestionID, QuestionType FROM Questions WHERE SurveyID = :survey_id AND Status = 'Active'");
        $stmtQuestions->execute(['survey_id' => $surveyId]);
        $questions = $stmtQuestions->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($questions)) {
            echo "-> Khảo sát này không có câu hỏi hoạt động. Bỏ qua.\n";
            continue;
        }
        
        // Lấy các tùy chọn cho các câu hỏi trắc nghiệm
        $questionOptions = [];
        foreach ($questions as $q) {
            if ($q['QuestionType'] === 'SingleChoice') {
                $stmtOpts = $db->prepare("SELECT OptionID FROM QuestionOptions WHERE QuestionID = :q_id ORDER BY SortOrder");
                $stmtOpts->execute(['q_id' => $q['QuestionID']]);
                $questionOptions[$q['QuestionID']] = $stmtOpts->fetchAll(PDO::FETCH_COLUMN);
            }
        }
        
        // Xác định chi nhánh áp dụng
        $targetBranches = [];
        if ($survey['BranchID'] !== null) {
            // Khảo sát riêng của 1 chi nhánh
            foreach ($allBranches as $b) {
                if ($b['BranchID'] == $survey['BranchID']) {
                    $targetBranches[] = $b;
                    break;
                }
            }
        } else {
            // Khảo sát chung -> áp dụng cho tất cả chi nhánh
            $targetBranches = $allBranches;
        }
        
        // Sinh 15 phản hồi cho mỗi chi nhánh
        foreach ($targetBranches as $branch) {
            $branchId = $branch['BranchID'];
            $branchName = $branch['BranchName'];
            echo "   -> Sinh 15 dữ liệu mẫu cho chi nhánh: '{$branchName}' (ID: {$branchId})\n";
            
            for ($i = 1; $i <= 15; $i++) {
                // Thời gian nộp phản hồi ngẫu nhiên trong vòng 7 ngày qua
                $daysAgo = rand(0, 7);
                $hour = rand(8, 17);
                $minute = rand(0, 59);
                $second = rand(0, 59);
                $subDate = date('Y-m-d H:i:s', strtotime("-$daysAgo days") + ($hour * 3600) + ($minute * 60) + $second);
                
                $ip = "192.168.{$branchId}." . rand(10, 250);
                $token = "cookie_token_gen_" . $branchId . "_" . uniqid();
                
                $stmtResponse->execute([
                    'survey_id' => $surveyId,
                    'branch_id' => $branchId,
                    'sub_time' => $subDate,
                    'ip' => $ip,
                    'token' => $token
                ]);
                $respId = $db->lastInsertId();
                $totalResponsesSeeded++;
                
                // Trả lời từng câu hỏi
                foreach ($questions as $q) {
                    $qId = $q['QuestionID'];
                    $qType = $q['QuestionType'];
                    
                    $optId = null;
                    $text = null;
                    $rating = null;
                    
                    if ($qType === 'Rating') {
                        // Phân tách hiệu suất dựa trên tên chi nhánh hoặc ID chi nhánh
                        // Chi nhánh 1 (Trung tâm) thường được đánh giá tốt (4-5 sao)
                        // Chi nhánh 2 (Ngoại thành) thường được đánh giá kém (1-2 sao)
                        // Các chi nhánh khác đánh giá ngẫu nhiên/trung bình (3-4 sao)
                        $rand = rand(1, 100);
                        if ($branchId == 1) {
                            $rating = ($rand <= 75) ? 5 : (($rand <= 95) ? 4 : 3);
                        } elseif ($branchId == 2) {
                            $rating = ($rand <= 60) ? 1 : (($rand <= 85) ? 2 : 3);
                        } else {
                            $rating = ($rand <= 40) ? 4 : (($rand <= 70) ? 3 : (($rand <= 90) ? 5 : rand(1, 2)));
                        }
                    } elseif ($qType === 'SingleChoice') {
                        $opts = $questionOptions[$qId] ?? [];
                        if (!empty($opts)) {
                            $optId = $opts[array_rand($opts)];
                        }
                    } elseif ($qType === 'Text') {
                        // Chọn loại nhận xét tương ứng với điểm rating
                        $commentRand = rand(1, 100);
                        if ($commentRand <= 60) { // 60% có nhận xét
                            if ($branchId == 1) {
                                $text = $goodComments[array_rand($goodComments)];
                            } elseif ($branchId == 2) {
                                $text = $badComments[array_rand($badComments)];
                            } else {
                                $text = $neutralComments[array_rand($neutralComments)];
                            }
                        }
                    }
                    
                    $stmtAnswer->execute([
                        'resp_id' => $respId,
                        'q_id' => $qId,
                        'opt_id' => $optId,
                        'text' => $text,
                        'rating' => $rating
                    ]);
                }
            }
        }
    }
    
    $db->commit();
    echo "\n===> THÀNH CÔNG: Đã sinh thêm {$totalResponsesSeeded} lượt phản hồi mẫu vào hệ thống!\n";
    
} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    echo "\nSEED THẤT BẠI: " . $e->getMessage() . "\n";
}
