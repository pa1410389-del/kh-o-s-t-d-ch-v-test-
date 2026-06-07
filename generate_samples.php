<?php
// generate_samples.php
define('ROOT_DIR', __DIR__);

// 1. Setup Autoloader
if (file_exists(ROOT_DIR . '/vendor/autoload.php')) {
    require_once ROOT_DIR . '/vendor/autoload.php';
} else {
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $base_dir = ROOT_DIR . '/app/';
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    });
}

require_once ROOT_DIR . '/config/database.php';

use App\Models\Survey;
use App\Models\Branch;
use App\Models\Question;
use App\Models\Report;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

try {
    $surveyModel = new Survey();
    $branchModel = new Branch();
    $questionModel = new Question();
    $reportModel = new Report();

    // Lấy thông tin Khảo sát 1 làm dữ liệu mẫu
    $surveyId = 1;
    $survey = $surveyModel->getById($surveyId);
    if (!$survey) {
        throw new Exception("Không tìm thấy khảo sát ID 1!");
    }

    $questions = $questionModel->getBySurveyId($surveyId);
    $responses = $reportModel->getResponsesBySurvey($surveyId, null);
    $totalResponses = count($responses);

    echo "Đang sinh file mẫu cho khảo sát: '{$survey['Title']}'...\n";
    echo "Tổng số phản hồi trong CSDL: {$totalResponses} lượt.\n";

    // ==========================================
    // PHẦN 1: GENERATE EXCEL REPORT
    // ==========================================
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Phản hồi chi tiết');

    // Header styling
    $headerStyle = [
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
        'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']], // Navy-800
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
    ];

    // Write metadata
    $sheet->setCellValue('A1', 'BÁO CÁO PHẢN HỒI KHẢO SÁT CHI TIẾT');
    $sheet->mergeCells('A1:E1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    
    $sheet->setCellValue('A2', 'Khảo sát: ' . $survey['Title']);
    $sheet->setCellValue('A3', 'Thời gian xuất: ' . date('d/m/Y H:i:s'));
    $sheet->setCellValue('A4', 'Phạm vi: Toàn hệ thống');
    $sheet->getStyle('A2:A4')->getFont()->setItalic(true);

    // Headers row (Row 6)
    $headers = ['STT', 'Mã phản hồi', 'Chi nhánh', 'Thời gian gửi', 'Địa chỉ IP'];
    foreach ($questions as $q) {
        $headers[] = $q['QuestionText'] . ' (' . $q['QuestionType'] . ')';
    }

    $colIdx = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($colIdx . '6', $header);
        $colIdx++;
    }

    // Apply header styles
    $lastCol = chr(ord('A') + count($headers) - 1);
    $sheet->getStyle('A6:' . $lastCol . '6')->applyFromArray($headerStyle);

    // Data rows
    $rowIdx = 7;
    $stt = 1;
    foreach ($responses as $resp) {
        $sheet->setCellValue('A' . $rowIdx, $stt);
        $sheet->setCellValue('B' . $rowIdx, $resp['ResponseID']);
        $sheet->setCellValue('C' . $rowIdx, $resp['BranchName']);
        $sheet->setCellValue('D' . $rowIdx, date('d/m/Y H:i:s', strtotime($resp['SubmittedAt'])));
        $sheet->setCellValue('E' . $rowIdx, $resp['IPAddress']);

        // Fetch answers for this response
        $stmtAnswers = Database::getConnection()->prepare("
            SELECT a.QuestionID, a.OptionID, a.AnswerText, a.RatingValue, q.QuestionType, qo.OptionText 
            FROM Answers a
            JOIN Questions q ON a.QuestionID = q.QuestionID
            LEFT JOIN QuestionOptions qo ON a.OptionID = qo.OptionID
            WHERE a.ResponseID = :resp_id
        ");
        $stmtAnswers->execute(['resp_id' => $resp['ResponseID']]);
        $ansData = $stmtAnswers->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);

        $curCol = 'F';
        foreach ($questions as $q) {
            $qId = $q['QuestionID'];
            $ans = $ansData[$qId] ?? null;
            $val = '';

            if ($ans) {
                if ($q['QuestionType'] === 'Rating') {
                    $val = $ans['RatingValue'] !== null ? $ans['RatingValue'] . ' Sao' : '';
                } elseif ($q['QuestionType'] === 'SingleChoice') {
                    $val = $ans['OptionText'] ?? '';
                } elseif ($q['QuestionType'] === 'Text') {
                    $val = $ans['AnswerText'] ?? '';
                }
            }
            $sheet->setCellValue($curCol . $rowIdx, $val);
            $curCol++;
        }
        $rowIdx++;
        $stt++;
    }

    // Auto fit column width
    for ($col = 'A'; $col !== $curCol; $col++) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $excelPath = ROOT_DIR . '/BaoCao_Mau_Khaosat.xlsx';
    $writer = new Xlsx($spreadsheet);
    $writer->save($excelPath);
    echo "-> Đã xuất Excel mẫu thành công: " . basename($excelPath) . "\n";


    // ==========================================
    // PHẦN 2: GENERATE PDF REPORT
    // ==========================================
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #333; line-height: 1.5; }
            .header-table { width: 100%; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; margin-bottom: 20px; }
            .logo-title { font-size: 16px; font-weight: bold; color: #1e3a8a; }
            .doc-title { font-size: 14px; font-weight: bold; text-align: center; text-transform: uppercase; margin-top: 15px; margin-bottom: 5px; color: #111; }
            .doc-subtitle { text-align: center; font-style: italic; color: #666; margin-bottom: 20px; }
            .info-block { background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 6px; margin-bottom: 20px; }
            .info-block td { padding: 3px 0; }
            .section-title { font-size: 12px; font-weight: bold; color: #1e3a8a; margin-top: 20px; margin-bottom: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; }
            .q-block { margin-bottom: 18px; background: #fff; border: 1px solid #f1f5f9; padding: 10px; border-radius: 4px; }
            .q-text { font-weight: bold; color: #1e293b; margin-bottom: 6px; }
            .stat-table { width: 100%; border-collapse: collapse; margin-top: 5px; }
            .stat-table th, .stat-table td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
            .stat-table th { background: #f1f5f9; font-weight: bold; }
            .rating-pill { background: #fef3c7; border: 1px solid #fde047; padding: 2px 6px; border-radius: 4px; font-weight: bold; color: #b45309; }
            .text-log { font-size: 10px; color: #475569; border-left: 3px solid #cbd5e1; padding-left: 8px; margin-top: 5px; font-style: italic; }
        </style>
    </head>
    <body>
        <table class="header-table">
            <tr>
                <td class="logo-title">SurveySystem</td>
                <td style="text-align: right; color: #666;">Báo cáo phân tích tự động</td>
            </tr>
        </table>

        <div class="doc-title">BÁO CÁO PHÂN TÍCH CHẤT LƯỢNG KHẢO SÁT</div>
        <div class="doc-subtitle">Chiến dịch: ' . htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') . '</div>

        <div class="info-block">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 18%; font-weight: bold;">Khảo sát:</td>
                    <td>' . htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td style="width: 18%; font-weight: bold;">Tổng phản hồi:</td>
                    <td><strong>' . $totalResponses . ' lượt</strong></td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Thời hạn:</td>
                    <td>Từ ' . date('d/m/Y', strtotime($survey['StartDate'])) . ' đến ' . date('d/m/Y', strtotime($survey['EndDate'])) . '</td>
                    <td style="font-weight: bold;">Địa điểm:</td>
                    <td>Toàn hệ thống</td>
                </tr>
            </table>
        </div>

        <div class="section-title">CHI TIẾT KẾT QUẢ THEO CÂU HỎI</div>';

    $qIndex = 1;
    foreach ($questions as $q) {
        $html .= '<div class="q-block">
                    <div class="q-text">Câu ' . $qIndex++ . ': ' . htmlspecialchars($q['QuestionText'], ENT_QUOTES, 'UTF-8') . '</div>';

        if ($q['QuestionType'] === 'Rating') {
            $stats = $reportModel->getRatingStats($q['QuestionID'], null);
            $html .= '<table class="stat-table">
                        <tr>
                            <th style="width: 60%;">Phân bổ điểm đánh giá</th>
                            <th style="text-align: center;">Thông số phân tích</th>
                        </tr>
                        <tr>
                            <td>
                                <ul style="list-style: none; padding-left: 0; margin: 0;">';
            for ($s = 5; $s >= 1; $s--) {
                $count = $stats['distribution'][$s] ?? 0;
                $percent = $stats['total'] > 0 ? round(($count / $stats['total']) * 100, 1) : 0;
                $html .= '<li style="margin-bottom: 3px;">' . $s . ' Sao: ' . $count . ' lượt (' . $percent . '%)</li>';
            }
            $html .= '          </ul>
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <div style="font-size: 10px; color: #666;">Điểm trung bình:</div>
                                <div style="font-size: 20px; font-weight: bold; color: #b45309; margin: 5px 0;">' . number_format($stats['avg'], 2) . ' / 5.0</div>
                                <div style="font-size: 10px; color: #666;">(Tổng: ' . $stats['total'] . ' lượt đánh giá)</div>
                            </td>
                        </tr>
                      </table>';

        } elseif ($q['QuestionType'] === 'SingleChoice') {
            $options = $reportModel->getSingleChoiceStats($q['QuestionID'], null);
            $totalVotes = array_sum(array_column($options, 'VoteCount'));

            $html .= '<table class="stat-table">
                        <thead>
                            <tr>
                                <th>Phương án lựa chọn</th>
                                <th style="width: 20%; text-align: center;">Số bình chọn</th>
                                <th style="width: 20%; text-align: center;">Tỷ lệ (%)</th>
                            </tr>
                        </thead>
                        <tbody>';
            foreach ($options as $opt) {
                $percent = $totalVotes > 0 ? round(($opt['VoteCount'] / $totalVotes) * 100, 1) : 0;
                $html .= '<tr>
                            <td>' . htmlspecialchars($opt['OptionText'], ENT_QUOTES, 'UTF-8') . '</td>
                            <td style="text-align: center;">' . $opt['VoteCount'] . '</td>
                            <td style="text-align: center;">' . $percent . '%</td>
                          </tr>';
            }
            $html .= '  </tbody>
                      </table>';

        } elseif ($q['QuestionType'] === 'Text') {
            $textAnswers = $reportModel->getTextAnswers($q['QuestionID'], null, 5); // Xuất 5 ý kiến mới nhất
            $html .= '<div style="margin-top: 5px; font-weight: bold; color: #475569;">Một số phản hồi tự luận gần đây:</div>';
            
            if (empty($textAnswers)) {
                $html .= '<p class="text-log" style="color: #999;">Chưa có phản hồi văn bản nào.</p>';
            } else {
                foreach ($textAnswers as $ans) {
                    $html .= '<div class="text-log">
                                " ' . htmlspecialchars($ans['AnswerText'], ENT_QUOTES, 'UTF-8') . ' " 
                                <span style="font-size: 8px; color: #999; display: block; margin-top: 2px;">
                                    Gửi từ: ' . htmlspecialchars($ans['BranchName'], ENT_QUOTES, 'UTF-8') . ' - lúc ' . date('d/m/Y H:i', strtotime($ans['SubmittedAt'])) . '
                                </span>
                              </div>';
                }
            }
        }

        $html .= '</div>';
    }

    $html .= '
        <div style="margin-top: 40px; text-align: center; color: #999; font-size: 9px; border-top: 1px dashed #e2e8f0; padding-top: 10px;">
            Báo cáo tự động được tạo bởi SurveySystem. Bản quyền thuộc về Tập đoàn CommUnity.
        </div>
    </body>
    </html>';

    $pdfPath = ROOT_DIR . '/BaoCao_Mau_Khaosat.pdf';
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    file_put_contents($pdfPath, $dompdf->output());
    echo "-> Đã xuất PDF mẫu thành công: " . basename($pdfPath) . "\n";

    echo "\n===> THÀNH CÔNG: Đã sinh thành công 2 file báo cáo mẫu!\n";

} catch (Exception $e) {
    echo "\nSINH FILE BÁO CÁO THẤT BẠI: " . $e->getMessage() . "\n";
}
