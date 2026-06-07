from pptx import Presentation
from pptx.util import Inches, Pt
from pptx.dml.color import RGBColor
from pptx.enum.text import PP_ALIGN
from pptx.enum.shapes import MSO_SHAPE

# --- CẤU HÌNH HỆ THỐNG MÀU SẮC ---
COLOR_PRIMARY = RGBColor(30, 58, 138)    # Blue 900
COLOR_ACCENT = RGBColor(79, 70, 229)     # Indigo 600
COLOR_SUCCESS = RGBColor(16, 185, 129)    # Emerald 500
COLOR_TEXT = RGBColor(15, 23, 42)        # Slate 900
COLOR_MUTED = RGBColor(100, 116, 139)    # Slate 500
COLOR_BG_CARD = RGBColor(248, 250, 252)  # Slate 50

def create_slide(prs, title_text):
    slide_layout = prs.slide_layouts[6] # Blank layout
    slide = prs.slides.add_slide(slide_layout)
    
    # Vẽ Header Line
    line = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.5), Inches(0.4), Inches(0.1), Inches(0.6))
    line.fill.solid()
    line.fill.fore_color.rgb = COLOR_ACCENT
    line.line.fill.background()
    
    # Thêm Tiêu đề Slide
    title_box = slide.shapes.add_textbox(Inches(0.7), Inches(0.4), Inches(11), Inches(0.7))
    tf = title_box.text_frame
    p = tf.paragraphs[0]
    p.text = title_text.upper()
    p.font.bold = True
    p.font.size = Pt(28)
    p.font.color.rgb = COLOR_TEXT
    return slide

# Khởi tạo Presentation 16:9
prs = Presentation()
prs.slide_width = Inches(13.333)
prs.slide_height = Inches(7.5)

# --- SLIDE 1: TRANG TIÊU ĐỀ ---
slide = prs.slides.add_slide(prs.slide_layouts[6])
# Nền Gradient giả lập bằng Rectangle
bg = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, prs.slide_width, prs.slide_height)
bg.fill.solid()
bg.fill.fore_color.rgb = COLOR_PRIMARY
bg.line.fill.background()

title_box = slide.shapes.add_textbox(Inches(1), Inches(2.5), Inches(11.3), Inches(2))
tf = title_box.text_frame
p = tf.paragraphs[0]
p.text = "XÂY DỰNG HỆ THỐNG KHẢO SÁT VÀ PHÂN TÍCH\nCHẤT LƯỢNG DỊCH VỤ KHÁCH HÀNG ĐA CHI NHÁNH"
p.font.size = Pt(38)
p.font.bold = True
p.font.color.rgb = RGBColor(255, 255, 255)
p.alignment = PP_ALIGN.CENTER

sub_box = slide.shapes.add_textbox(Inches(1), Inches(4.5), Inches(11.3), Inches(1))
p = sub_box.text_frame.paragraphs[0]
p.text = "Công nghệ: PHP 8 MVC • MS SQL Server • Tailwind CSS • Chart.js"
p.font.size = Pt(18)
p.font.color.rgb = RGBColor(199, 210, 254)
p.alignment = PP_ALIGN.CENTER

# --- SLIDE 2: LÝ DO CHỌN ĐỀ TÀI & THỰC TRẠNG ---
slide = create_slide(prs, "Lý do chọn đề tài & Thực trạng")
left_box = slide.shapes.add_textbox(Inches(0.8), Inches(1.8), Inches(5.5), Inches(4))
tf = left_box.text_frame
tf.word_wrap = True
p = tf.paragraphs[0]
p.text = "THỰC TRẠNG KHÓ KHĂN:"
p.font.bold = True
p.font.color.rgb = RGBColor(185, 28, 28)

issues = [
    "Khảo sát giấy gây tốn kém, khó tổng hợp dữ liệu.",
    "Doanh nghiệp đa chi nhánh thiếu cái nhìn tập trung.",
    "Phản hồi tiêu cực không được phát hiện kịp thời."
]
for issue in issues:
    p = tf.add_paragraph()
    p.text = f"• {issue}"
    p.font.size = Pt(16)
    p.space_before = Pt(15)

right_box = slide.shapes.add_textbox(Inches(7), Inches(1.8), Inches(5.5), Inches(4))
tf = right_box.text_frame
p = tf.paragraphs[0]
p.text = "GIẢI PHÁP ĐỀ XUẤT:"
p.font.bold = True
p.font.color.rgb = COLOR_SUCCESS

sol = [
    "Số hóa khảo sát qua QR Code định danh chi nhánh.",
    "Dashboard tập trung so sánh hiệu suất thời gian thực.",
    "Tự động hóa phát hiện sắc thái (Sentiment Analysis)."
]
for s in sol:
    p = tf.add_paragraph()
    p.text = f"✔ {s}"
    p.font.size = Pt(16)
    p.space_before = Pt(15)

# --- SLIDE 3: MỤC TIÊU DỰ ÁN ---
slide = create_slide(prs, "Mục tiêu dự án")
box = slide.shapes.add_textbox(Inches(1), Inches(1.8), Inches(11), Inches(4))
tf = box.text_frame
goals = [
    ("Thu thập phản hồi đa dạng", "Rating, Single/Multiple Choice, Text tự luận."),
    ("Quản trị đa chi nhánh", "So sánh chất lượng dịch vụ giữa các cơ sở đồng bộ."),
    ("Phân tích sắc thái thông minh", "Tự động phân loại Tích cực/Tiêu cực từ nhận xét."),
    ("Xử lý khiếu nại (Ticket)", "Quy trình Resolved khiếu nại chuyên nghiệp."),
    ("Dashboard & Báo cáo", "Trực quan hóa biểu đồ và xuất file Excel/PDF.")
]
for t, d in goals:
    p = tf.add_paragraph()
    p.text = f"◆ {t}: "
    p.font.bold = True
    p.font.size = Pt(18)
    p.font.color.rgb = COLOR_PRIMARY
    run = p.add_run()
    run.text = d
    run.font.bold = False
    run.font.color.rgb = COLOR_TEXT
    p.space_before = Pt(12)

# --- SLIDE 4: CÔNG CỤ & CÔNG NGHỆ ---
slide = create_slide(prs, "Công cụ & Công nghệ sử dụng")
techs = [
    ("BACKEND", "PHP 8+, Kiến trúc MVC, PDO Security"),
    ("FRONTEND", "Tailwind CSS, JavaScript, HTML5"),
    ("DATABASE", "Microsoft SQL Server (T-SQL)"),
    ("THƯ VIỆN", "Chart.js, DomPDF, PhpSpreadsheet, QR Code")
]
for i, (name, detail) in enumerate(techs):
    x = Inches(0.8 + (i % 2) * 6)
    y = Inches(2.2 + (i // 2) * 2)
    shape = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, x, y, Inches(5.5), Inches(1.5))
    shape.fill.solid()
    shape.fill.fore_color.rgb = COLOR_BG_CARD
    shape.line.color.rgb = COLOR_ACCENT
    
    tb = slide.shapes.add_textbox(x + Inches(0.2), y + Inches(0.2), Inches(5), Inches(1))
    tf = tb.text_frame
    p = tf.paragraphs[0]
    p.text = name
    p.font.bold = True
    p.font.size = Pt(16)
    p.font.color.rgb = COLOR_ACCENT
    p = tf.add_paragraph()
    p.text = detail
    p.font.size = Pt(14)

# --- SLIDE 5: KIẾN TRÚC HỆ THỐNG (MVC) ---
slide = create_slide(prs, "Kiến trúc hệ thống (Mô hình MVC)")
box = slide.shapes.add_textbox(Inches(1), Inches(2), Inches(11), Inches(4))
tf = box.text_frame
mvc = [
    ("MODEL", "Xử lý Database SQL Server, thực thi các logic dữ liệu và ràng buộc."),
    ("VIEW", "Giao diện người dùng Responsive, hiển thị form khảo sát và Dashboard."),
    ("CONTROLLER", "Điều phối dữ liệu giữa Model và View, xử lý phân tích sắc thái.")
]
for m, c in mvc:
    p = tf.add_paragraph()
    p.text = f"[{m}] "
    p.font.bold = True
    p.font.color.rgb = COLOR_ACCENT
    run = p.add_run()
    run.text = c
    p.font.size = Pt(18)
    p.space_before = Pt(20)

# --- SLIDE 6: CHỨC NĂNG CHO TỪNG ĐỐI TƯỢNG ---
slide = create_slide(prs, "Phân quyền & Chức năng")
roles = [
    ("SUPER ADMIN", "Quản lý chi nhánh, tài khoản, cấu hình khảo sát tổng thể."),
    ("BRANCH MANAGER", "Theo dõi thống kê chi nhánh, xử lý ticket khiếu nại."),
    ("KHÁCH HÀNG", "Quét mã QR, làm khảo sát đa ngôn ngữ (VIE/ENG).")
]
for i, (r, f) in enumerate(roles):
    y_pos = Inches(2 + i * 1.5)
    rect = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.8), y_pos, Inches(11.7), Inches(1.2))
    rect.fill.solid()
    rect.fill.fore_color.rgb = COLOR_BG_CARD
    rect.line.fill.background()
    
    tb = slide.shapes.add_textbox(Inches(1), y_pos + Inches(0.2), Inches(11), Inches(0.8))
    p = tb.text_frame.paragraphs[0]
    p.text = f"{r}: "
    p.font.bold = True
    p.font.size = Pt(18)
    p.font.color.rgb = COLOR_PRIMARY
    run = p.add_run()
    run.text = f
    run.font.bold = False

# --- SLIDE 7: PHÂN TÍCH SẮC THÁI & TICKET ---
slide = create_slide(prs, "Tính năng thông minh & Xử lý khiếu nại")
box = slide.shapes.add_textbox(Inches(1), Inches(2), Inches(11), Inches(4))
tf = box.text_frame
smarts = [
    "Sentiment Analysis: Tự động phân loại Tích cực/Tiêu cực từ văn bản tiếng Việt.",
    "Negative Alert: Gửi cảnh báo ngay khi nhận Rating thấp hoặc ý kiến xấu.",
    "Ticket Workflow: Tạo Ticket tự động -> Pending -> In Progress -> Resolved.",
    "QR Branching: Mỗi chi nhánh có một QR riêng để định danh dữ liệu chính xác."
]
for item in smarts:
    p = tf.add_paragraph()
    p.text = f"★ {item}"
    p.font.size = Pt(18)
    p.space_before = Pt(15)

# --- SLIDE 8: KẾT THÚC ---
slide = prs.slides.add_slide(prs.slide_layouts[6])
bg = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, prs.slide_width, prs.slide_height)
bg.fill.solid()
bg.fill.fore_color.rgb = COLOR_PRIMARY

box = slide.shapes.add_textbox(Inches(1), Inches(3), Inches(11.3), Inches(1.5))
p = box.text_frame.paragraphs[0]
p.text = "CẢM ƠN QUÝ THẦY CÔ VÀ CÁC BẠN\nĐÃ THEO DÕI!"
p.font.size = Pt(44)
p.font.bold = True
p.font.color.rgb = RGBColor(255, 255, 255)
p.alignment = PP_ALIGN.CENTER

prs.save("DoAn_HeThongKhaoSat.pptx")
print("Đã tạo file DoAn_HeThongKhaoSat.pptx thành công!")