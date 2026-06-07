<div class="space-y-6">
    <!-- Breadcrumbs -->
    <div class="mb-4">
        <a href="index.php?controller=survey&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Quay lại danh sách khảo sát</span>
        </a>
    </div>

    <!-- Survey info panel -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="space-y-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                Sinh mã QR Code khảo sát
            </span>
            <h2 class="text-xl font-bold text-slate-900"><?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-xs text-slate-500"><?= htmlspecialchars($survey['Description'] ?: 'Không có mô tả chi tiết', ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>

    <!-- QR Codes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($qrCodes as $index => $qr): ?>
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col items-center text-center space-y-4">
                <!-- Branch Title -->
                <div>
                    <h3 class="font-bold text-slate-800 flex items-center justify-center gap-1.5">
                        <i data-lucide="store" class="w-4 h-4 text-blue-500"></i>
                        <span><?= htmlspecialchars($qr['branch']['BranchName'], ENT_QUOTES, 'UTF-8') ?></span>
                    </h3>
                    <p class="text-[10px] text-slate-400 mt-0.5"><?= htmlspecialchars($qr['branch']['Address'] ?: 'Không có địa chỉ', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <!-- QR SVG Container -->
                <div id="qr-svg-<?= $index ?>" class="w-48 h-48 bg-white p-2 border border-slate-100 rounded-xl shadow-inner flex items-center justify-center">
                    <?= $qr['svg'] ?>
                </div>

                <!-- URL Info -->
                <div class="w-full text-[10px] bg-slate-50 p-2.5 rounded-lg border border-slate-100 text-slate-400 font-mono break-all text-center select-all">
                    <?= htmlspecialchars($qr['url'], ENT_QUOTES, 'UTF-8') ?>
                </div>

                <!-- Download Buttons -->
                <div class="flex items-center space-x-2 w-full">
                    <button onclick="printQRCode(<?= $index ?>, '<?= htmlspecialchars($qr['branch']['BranchName'], ENT_QUOTES, 'UTF-8') ?>')" 
                            class="w-1/2 flex items-center justify-center gap-1.5 py-2 px-3 border border-slate-200 hover:border-slate-300 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-all cursor-pointer">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>In ấn</span>
                    </button>
                    
                    <button onclick="downloadQRCode(<?= $index ?>, '<?= htmlspecialchars($qr['branch']['BranchName'], ENT_QUOTES, 'UTF-8') ?>')" 
                            class="w-1/2 flex items-center justify-center gap-1.5 py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-blue-500/10 transition-all cursor-pointer">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Tải về SVG</span>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    // Download SVG function
    function downloadQRCode(index, branchName) {
        const svgContainer = document.getElementById('qr-svg-' + index);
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
        downloadLink.download = "QR_Khaosat_" + branchName.replace(/\s+/g, '_') + ".svg";
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }

    // Print SVG function
    function printQRCode(index, branchName) {
        const svgContainer = document.getElementById('qr-svg-' + index);
        const svgHTML = svgContainer.innerHTML;
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>In mã QR Code</title>');
        printWindow.document.write('<style>body{display:flex;flex-direction:column;align-items:center;justify-content:center;height:90vh;font-family:sans-serif;text-align:center;} svg{width:300px;height:300px;} h2{margin-bottom:5px;} p{margin-top:0;color:#666;font-size:14px;}</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<h2>Khảo sát chất lượng dịch vụ</h2>');
        printWindow.document.write('<p>Chi nhánh: ' + branchName + '</p>');
        printWindow.document.write(svgHTML);
        printWindow.document.write('<p style="font-size:12px;margin-top:20px;color:#999;">Quét mã để gửi phản hồi của bạn</p>');
        printWindow.document.write('<script>window.onload = function() { window.print(); window.close(); }<\/script>');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
    }
</script>
