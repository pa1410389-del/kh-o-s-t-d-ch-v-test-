<div class="space-y-6">
    <!-- Breadcrumbs -->
    <div class="mb-4">
        <a href="index.php?controller=branch&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Quay lại danh sách chi nhánh</span>
        </a>
    </div>

    <!-- Branch info panel -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="space-y-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                Mã QR Code Cổng Khảo sát Chi nhánh
            </span>
            <h2 class="text-xl font-bold text-slate-900"><?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-xs text-slate-500">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 inline mr-1 text-slate-400"></i>
                <?= htmlspecialchars($branch['Address'] ?: 'Không có địa chỉ chi nhánh', ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    </div>

    <!-- QR Detail Card -->
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-100 p-8 shadow-sm flex flex-col items-center text-center space-y-6">
        <div>
            <h3 class="font-bold text-slate-800 text-lg flex items-center justify-center gap-2">
                <i data-lucide="qr-code" class="w-5 h-5 text-blue-500"></i>
                <span>Cổng Khảo sát Chung</span>
            </h3>
            <p class="text-xs text-slate-400 mt-1">Quét mã này để xem danh sách toàn bộ khảo sát đang diễn ra tại chi nhánh</p>
        </div>

        <!-- QR SVG Container -->
        <div id="qr-svg-container" class="w-56 h-56 bg-white p-3 border border-slate-100 rounded-2xl shadow-inner flex items-center justify-center">
            <?= $svg ?>
        </div>

        <!-- URL Info -->
        <div class="w-full text-xs bg-slate-50 p-3 rounded-xl border border-slate-100 text-slate-500 font-mono break-all text-center select-all">
            <?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>
        </div>

        <!-- Download & Print Buttons -->
        <div class="flex items-center space-x-3 w-full">
            <button onclick="printQRCode('<?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?>')" 
                    class="w-1/2 flex items-center justify-center gap-1.5 py-2.5 px-4 border border-slate-200 hover:border-slate-300 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-all cursor-pointer">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>In ấn</span>
            </button>
            
            <button onclick="downloadQRCode('<?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?>')" 
                    class="w-1/2 flex items-center justify-center gap-1.5 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-blue-500/10 transition-all cursor-pointer">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Tải về SVG</span>
            </button>
        </div>
    </div>
</div>

<script>
    // Download SVG function
    function downloadQRCode(branchName) {
        const svgContainer = document.getElementById('qr-svg-container');
        const svgElement = svgContainer.querySelector('svg');
        
        if (!svgElement) return;

        // Serialize SVG element
        const serializer = new XMLSerializer();
        let source = serializer.serializeToString(svgElement);

        // Add namespaces if not present
        if (!source.match(/^<svg[^>]+xmlns="http:\/\/www\.w3\.org\/2000\/svg"/)) {
            source = source.replace(/^<svg/, '<svg xmlns="http://www.w3.org/2000/svg"');
        }
        if (!source.match(/^<svg[^>]+xmlns:xlink="http:\/\/www\.w3\.org\/1999\/xlink"/)) {
            source = source.replace(/^<svg/, '<svg xmlns:xlink="http://www.w3.org/1999/xlink"');
        }

        // Add XML declaration
        source = '<?xml version="1.0" encoding="utf-8"?>\n' + source;

        // Convert svg source to blob
        const url = "data:image/svg+xml;charset=utf-8," + encodeURIComponent(source);
        
        // Create virtual download link
        const downloadLink = document.createElement("a");
        downloadLink.href = url;
        downloadLink.download = "QR_ChiNhanh_" + branchName.replace(/\s+/g, '_') + ".svg";
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }

    // Print SVG function
    function printQRCode(branchName) {
        const svgContainer = document.getElementById('qr-svg-container');
        const svgHTML = svgContainer.innerHTML;
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>In mã QR Code Chi nhánh</title>');
        printWindow.document.write('<style>body{display:flex;flex-direction:column;align-items:center;justify-content:center;height:90vh;font-family:sans-serif;text-align:center;} svg{width:300px;height:300px;} h2{margin-bottom:5px;} p{margin-top:0;color:#666;font-size:14px;}</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<h2>Khảo sát chất lượng dịch vụ khách hàng</h2>');
        printWindow.document.write('<p>Đơn vị: ' + branchName + '</p>');
        printWindow.document.write(svgHTML);
        printWindow.document.write('<p style="font-size:12px;margin-top:20px;color:#999;">Quét mã để chọn khảo sát và gửi phản hồi của bạn</p>');
        printWindow.document.write('<script>window.onload = function() { window.print(); window.close(); }<\/script>');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
    }
</script>
