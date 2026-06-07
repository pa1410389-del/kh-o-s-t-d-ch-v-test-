<?php
// app/controllers/ReportController.php

namespace App\Controllers;

use App\Models\Survey;
use App\Models\Branch;
use App\Models\Question;
use App\Models\Report;
use App\Models\ActivityLog;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends Controller {
    private $surveyModel;
    private $branchModel;
    private $questionModel;
    private $reportModel;
    private $logModel;

    public function __construct() {
        $this->surveyModel = new Survey();
        $this->branchModel = new Branch();
        $this->questionModel = new Question();
        $this->reportModel = new Report();
        $this->logModel = new ActivityLog();
    }

    /**
     * Giao diện chọn chiến dịch xuất báo cáo
     */
    public function index() {
        $branchId = ($_SESSION['user_role'] === 'SuperAdmin') ? null : $_SESSION['branch_id'];
        $surveys = $this->surveyModel->getAll($branchId);
        
        $branches = [];
        if ($_SESSION['user_role'] === 'SuperAdmin') {
            $branches = $this->branchModel->getAll();
        }

        $this->render('reports/index', [
            'pageTitle' => 'Xuất báo cáo khảo sát',
            'pageHeader' => 'Kết xuất Báo cáo',
            'surveys' => $surveys,
            'branches' => $branches
        ], 'admin');
    }

    /**
     * Xuất dữ liệu phản hồi ra file Excel
     */
    public function excel() {
        $surveyId = isset($_GET['survey_id']) ? intval($_GET['survey_id']) : 0;
        $branchId = isset($_GET['branch_id']) && $_GET['branch_id'] !== '' ? intval($_GET['branch_id']) : null;

        // Phân quyền
        if ($_SESSION['user_role'] === 'BranchManager') {
            $branchId = $_SESSION['branch_id'];
        }

        $survey = $this->surveyModel->getById($surveyId);
        if (!$survey) {
            die("Không tìm thấy khảo sát!");
        }

        // Lấy danh sách câu hỏi để làm Header cột
        $questions = $this->questionModel->getBySurveyId($surveyId);
        
        // Lấy danh sách phản hồi
        $responses = $this->reportModel->getResponsesBySurvey($surveyId, $branchId);

        // Khởi tạo Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Phản hồi chi tiết');

        // Styles cấu hình header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']], // Navy-800
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];

        // 1. Viết thông tin chung trên đầu file
        $sheet->setCellValue('A1', 'BÁO CÁO PHẢN HỒI KHẢO SÁT CHI TIẾT');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        
        $sheet->setCellValue('A2', 'Khảo sát: ' . $survey['Title']);
        $sheet->setCellValue('A3', 'Thời gian xuất: ' . date('d/m/Y H:i:s'));
        $sheet->setCellValue('A4', 'Phạm vi: ' . ($branchId ? 'Chi nhánh ID ' . $branchId : 'Toàn hệ thống'));
        
        $sheet->getStyle('A2:A4')->getFont()->setItalic(true);

        // 2. Viết hàng Headers của bảng dữ liệu (Bắt đầu từ dòng 6)
        $headers = ['STT', 'Mã phản hồi', 'Chi nhánh', 'Thời gian gửi', 'Địa chỉ IP'];
        foreach ($questions as $q) {
            $headers[] = $q['QuestionText'] . ' (' . $q['QuestionType'] . ')';
        }

        $colChar = 'A';
        foreach ($headers as $headerText) {
            $sheet->setCellValue($colChar . '6', $headerText);
            $colChar++;
        }
        
        // Style cho Header row (từ A6 đến cột cuối cùng)
        $lastHeaderCol = chr(ord('A') + count($headers) - 1);
        $sheet->getStyle('A6:' . $lastHeaderCol . '6')->applyFromArray($headerStyle);

        // 3. Viết dữ liệu phản hồi
        $rowIdx = 7;
        $stt = 1;
        foreach ($responses as $res) {
            $sheet->setCellValue('A' . $rowIdx, $stt++);
            $sheet->setCellValue('B' . $rowIdx, 'RES_' . $res['ResponseID']);
            $sheet->setCellValue('C' . $rowIdx, $res['BranchName']);
            $sheet->setCellValue('D' . $rowIdx, date('d/m/Y H:i', strtotime($res['SubmittedAt'])));
            $sheet->setCellValue('E' . $rowIdx, $res['IPAddress']);

            // Lấy chi tiết câu trả lời của lượt phản hồi này
            $answersRaw = $this->reportModel->getAnswersByResponse($res['ResponseID']);
            $answersMap = [];
            foreach ($answersRaw as $ans) {
                $ansVal = '';
                if ($ans['QuestionType'] === 'SingleChoice') {
                    $ansVal = $ans['OptionText'];
                    $answersMap[$ans['QuestionID']] = $ansVal;
                } elseif ($ans['QuestionType'] === 'MultipleChoice') {
                    $ansVal = $ans['OptionText'];
                    if (isset($answersMap[$ans['QuestionID']])) {
                        $answersMap[$ans['QuestionID']] .= ', ' . $ansVal;
                    } else {
                        $answersMap[$ans['QuestionID']] = $ansVal;
                    }
                } elseif ($ans['QuestionType'] === 'Rating') {
                    $ansVal = $ans['RatingValue'] . ' Sao';
                    $answersMap[$ans['QuestionID']] = $ansVal;
                } elseif ($ans['QuestionType'] === 'Text') {
                    $ansVal = $ans['AnswerText'];
                    $answersMap[$ans['QuestionID']] = $ansVal;
                }
            }

            // Ghi câu trả lời vào các cột tương ứng câu hỏi
            $ansColChar = 'F';
            foreach ($questions as $q) {
                $sheet->setCellValue($ansColChar . $rowIdx, $answersMap[$q['QuestionID']] ?? '');
                $ansColChar++;
            }

            // Kẻ viền cho dòng dữ liệu
            $sheet->getStyle('A' . $rowIdx . ':' . chr(ord('A') + count($headers) - 1) . $rowIdx)
                  ->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            $rowIdx++;
        }

        // Tự động căn chỉnh độ rộng cột
        $colLimit = chr(ord('A') + count($headers));
        for ($col = 'A'; $col !== $colLimit; $col++) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Ghi log hoạt động
        $this->logModel->log($_SESSION['user_id'], 'Xuất Excel', "Xuất file Excel báo cáo khảo sát ID $surveyId");

        // Gửi header và kết xuất file tải về
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Bao_cao_khao_sat_' . $surveyId . '.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    /**
     * Xuất báo cáo phân tích tổng hợp dưới dạng file PDF chuyên nghiệp
     */
    public function pdf() {
        $surveyId = isset($_GET['survey_id']) ? intval($_GET['survey_id']) : 0;
        $branchId = isset($_GET['branch_id']) && $_GET['branch_id'] !== '' ? intval($_GET['branch_id']) : null;

        if ($_SESSION['user_role'] === 'BranchManager') {
            $branchId = $_SESSION['branch_id'];
        }

        $survey = $this->surveyModel->getById($surveyId);
        if (!$survey) {
            die("Không tìm thấy khảo sát!");
        }

        $questions = $this->questionModel->getBySurveyId($surveyId);
        $responses = $this->reportModel->getResponsesBySurvey($surveyId, $branchId);
        $totalResponses = count($responses);

        // Tạo chuỗi HTML thiết kế báo cáo PDF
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
            <!-- Header -->
            <table class="header-table">
                <tr>
                    <td class="logo-title">SurveySystem</td>
                    <td style="text-align: right; color: #666;">Báo cáo phân tích tự động</td>
                </tr>
            </table>

            <!-- Title -->
            <div class="doc-title">BÁO CÁO PHÂN TÍCH CHẤT LƯỢNG KHẢO SÁT</div>
            <div class="doc-subtitle">Chiến dịch: ' . htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') . '</div>

            <!-- Info Block -->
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
                        <td>' . ($branchId ? 'Chi nhánh ID ' . $branchId : 'Toàn hệ thống') . '</td>
                    </tr>
                </table>
            </div>

            <!-- Content -->
            <div class="section-title">CHI TIẾT KẾT QUẢ THEO CÂU HỎI</div>';

        $qIndex = 1;
        foreach ($questions as $q) {
            $html .= '<div class="q-block">
                        <div class="q-text">Câu ' . $qIndex++ . ': ' . htmlspecialchars($q['QuestionText'], ENT_QUOTES, 'UTF-8') . '</div>';

            if ($q['QuestionType'] === 'Rating') {
                $stats = $this->reportModel->getRatingStats($q['QuestionID']);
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

            } elseif ($q['QuestionType'] === 'SingleChoice' || $q['QuestionType'] === 'MultipleChoice') {
                $options = $this->reportModel->getSingleChoiceStats($q['QuestionID']);
                $denom = $totalResponses > 0 ? $totalResponses : array_sum(array_column($options, 'VoteCount'));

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
                    $percent = $denom > 0 ? round(($opt['VoteCount'] / $denom) * 100, 1) : 0;
                    $html .= '<tr>
                                <td>' . htmlspecialchars($opt['OptionText'], ENT_QUOTES, 'UTF-8') . '</td>
                                <td style="text-align: center;">' . $opt['VoteCount'] . '</td>
                                <td style="text-align: center;">' . $percent . '%</td>
                              </tr>';
                }
                $html .= '  </tbody>
                          </table>';

            } elseif ($q['QuestionType'] === 'Text') {
                $textAnswers = $this->reportModel->getTextAnswers($q['QuestionID'], 5); // Xuất 5 ý kiến mới nhất
                $html .= '<div style="margin-top: 5px; font-weight: bold; color: #475569;">Một số phản hồi tự luận gần đây:</div>';
                
                if (empty($textAnswers)) {
                    $html .= '<p class="text-log" style="color: #999;">Chưa có phản hồi văn bản nào.</p>';
                } else {
                    foreach ($textAnswers as $ans) {
                        $sentimentTag = '';
                        if (($ans['Sentiment'] ?? '') === 'Positive') {
                            $sentimentTag = ' [Tích cực]';
                        } elseif (($ans['Sentiment'] ?? '') === 'Negative') {
                            $sentimentTag = ' [Tiêu cực]';
                        }
                        $html .= '<div class="text-log">
                                    " ' . htmlspecialchars($ans['AnswerText'], ENT_QUOTES, 'UTF-8') . ' "' . $sentimentTag . ' 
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

        // Ghi log hoạt động
        $this->logModel->log($_SESSION['user_id'], 'Xuất PDF', "Xuất file PDF báo cáo phân tích khảo sát ID $surveyId");

        // Cấu hình Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Tải xuống file PDF
        $dompdf->stream("Bao_cao_khao_sat_" . $surveyId . ".pdf", ["Attachment" => true]);
        exit();
    }

    /**
     * Xem thống kê chi tiết trực tuyến cho từng câu hỏi trong khảo sát
     */
    public function detail() {
        $surveyId = isset($_GET['survey_id']) ? intval($_GET['survey_id']) : 0;
        $branchId = isset($_GET['branch_id']) && $_GET['branch_id'] !== '' ? intval($_GET['branch_id']) : null;

        // Phân quyền: BranchManager chỉ xem được chi nhánh của mình
        if ($_SESSION['user_role'] === 'BranchManager') {
            $branchId = $_SESSION['branch_id'];
        }

        $survey = $this->surveyModel->getById($surveyId);
        if (!$survey) {
            die("Không tìm thấy khảo sát!");
        }

        // Lấy danh sách câu hỏi
        $questions = $this->questionModel->getBySurveyId($surveyId);
        
        // Tính tổng lượt phản hồi (lọc theo chi nhánh)
        $responses = $this->reportModel->getResponsesBySurvey($surveyId, $branchId);
        $totalResponses = count($responses);

        // Lấy chi tiết thống kê cho từng câu hỏi
        $surveyStats = [];
        foreach ($questions as $q) {
            $qId = $q['QuestionID'];
            $type = $q['QuestionType'];
            $stats = [];

            if ($type === 'Rating') {
                $stats = $this->reportModel->getRatingStats($qId, $branchId);
            } elseif ($type === 'SingleChoice' || $type === 'MultipleChoice') {
                $stats = $this->reportModel->getSingleChoiceStats($qId, $branchId);
            } elseif ($type === 'Text') {
                $stats = $this->reportModel->getTextAnswers($qId, $branchId, 50); // Lấy tối đa 50 ý kiến phản hồi tự luận
            }

            $surveyStats[$qId] = [
                'question' => $q,
                'stats' => $stats
            ];
        }

        // Lấy tên chi nhánh được chọn (nếu có)
        $selectedBranchName = 'Toàn hệ thống';
        if ($branchId !== null) {
            $branch = $this->branchModel->getById($branchId);
            if ($branch) {
                $selectedBranchName = $branch['BranchName'];
            }
        }

        $this->render('reports/detail', [
            'pageTitle' => 'Thống kê chi tiết khảo sát',
            'pageHeader' => 'Thống kê Chi tiết',
            'survey' => $survey,
            'surveyStats' => $surveyStats,
            'totalResponses' => $totalResponses,
            'selectedBranchName' => $selectedBranchName,
            'branchId' => $branchId
        ], 'admin');
    }
}
