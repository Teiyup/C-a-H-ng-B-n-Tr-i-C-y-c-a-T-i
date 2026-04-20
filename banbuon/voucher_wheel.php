<?php
/**
 * Giao diện Voucher Wheel - Khách hàng quay để lấy voucher random
 * Tương tự Lazada/Shopee
 */
session_start();

// Kết nối database
require_once 'db/db.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vòng Quay Voucher - Bản Buôn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container-wheel {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            margin: 20px;
        }
        
        .wheel-title {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .wheel-title h1 {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .wheel-title p {
            color: #666;
            font-size: 14px;
        }
        
        .wheel-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            position: relative;
        }
        
        .wheel-canvas {
            max-width: 350px;
            width: 100%;
            height: 350px;
            position: relative;
        }
        
        .spin-pointer {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 15px solid transparent;
            border-right: 15px solid transparent;
            border-top: 25px solid #667eea;
            z-index: 10;
        }
        
        .spin-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: 4px solid white;
            color: white;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            transition: all 0.3s ease;
            z-index: 5;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .spin-button:hover:not(:disabled) {
            transform: translate(-50%, -50%) scale(1.1);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }
        
        .spin-button:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }
        
        .spinning {
            animation: spin 0.1s linear infinite !important;
        }
        
        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        .result-box {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            border: 2px solid #e0e0e0;
            display: none;
        }
        
        .result-box.show {
            display: block;
            animation: slideIn 0.5s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .result-box h3 {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .result-voucher-code {
            background: white;
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
            font-size: 18px;
            font-weight: 700;
            color: #667eea;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        
        .result-discount {
            font-size: 28px;
            color: #ff6b6b;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .save-voucher-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
        }
        
        .save-voucher-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .save-voucher-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .saved-vouchers {
            background: #e8f5e9;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            border: 2px solid #4caf50;
        }
        
        .saved-vouchers h4 {
            color: #4caf50;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .voucher-item {
            background: white;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #4caf50;
        }
        
        .voucher-item-code {
            font-weight: 700;
            color: #667eea;
            font-size: 16px;
            font-family: 'Courier New', monospace;
        }
        
        .voucher-item-discount {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
        }
        
        .use-voucher-btn {
            background: #4caf50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .use-voucher-btn:hover {
            background: #45a049;
        }
        
        .info-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #856404;
        }
        
        .section-divider {
            height: 1px;
            background: #e0e0e0;
            margin: 30px 0;
        }
        
        @media (max-width: 600px) {
            .container-wheel {
                padding: 20px;
            }
            
            .wheel-title h1 {
                font-size: 24px;
            }
            
            .wheel-canvas {
                max-width: 280px;
                height: 280px;
            }
            
            .spin-button {
                width: 65px;
                height: 65px;
                font-size: 12px;
            }
            
            .result-voucher-code {
                font-size: 16px;
            }
            
            .result-discount {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container-wheel">
        <div class="wheel-title">
            <h1>🎡 Vòng Quay Voucher</h1>
            <p>Quay để nhận voucher giảm giá lên đến 20%</p>
        </div>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" class="btn btn-outline-primary" style="font-weight: 700;">← Quay lại trang chính</a>
        </div>
        
        <div class="info-box">
            <strong>ℹ️ Mẹo:</strong> Mỗi ngày bạn có thể quay 3 lần. Voucher sẽ được lưu vào tài khoản của bạn.
        </div>
        
        <div class="wheel-wrapper">
            <div class="spin-pointer"></div>
            <div class="wheel-canvas">
                <canvas id="wheelCanvas" width="350" height="350"></canvas>
                <button class="spin-button" id="spinBtn">QUAY<br>NGAY</button>
            </div>
        </div>
        
        <div class="result-box" id="resultBox">
            <h3>🎉 Xin chúc mừng!</h3>
            <p>Bạn đã nhận được voucher:</p>
            <div class="result-voucher-code" id="resultCode">LUCKY20</div>
            <div class="result-discount" id="resultDiscount">Giảm 20%</div>
            <button class="save-voucher-btn" id="saveVoucherBtn">Lưu Voucher</button>
        </div>
        
        <div id="savedVouchersContainer"></div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="btn btn-primary btn-lg" style="font-weight: 700; padding: 12px 40px;">
                ✓ Đã xong - Quay lại trang chính
            </a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dữ liệu voucher
        const vouchers = [
            { code: 'LUCKY5', discount: 5 },
            { code: 'LUCKY8', discount: 8 },
            { code: 'LUCKY10', discount: 10 },
            { code: 'LUCKY12', discount: 12 },
            { code: 'LUCKY15', discount: 15 },
            { code: 'LUCKY18', discount: 18 },
            { code: 'LUCKY20', discount: 20 }
        ];
        
        let canvas = document.getElementById('wheelCanvas');
        let ctx = canvas.getContext('2d');
        let spinBtn = document.getElementById('spinBtn');
        let resultBox = document.getElementById('resultBox');
        let isSpinning = false;
        let currentRotation = 0;
        let selectedVoucher = null;
        
        // Vẽ vòng quay
        function drawWheel() {
            const radius = canvas.width / 2;
            const sliceAngle = (2 * Math.PI) / vouchers.length;
            const colors = [
                '#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A',
                '#98D8C8', '#F7DC6F', '#BB8FCE'
            ];
            
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Vẽ từng phần của vòng quay
            vouchers.forEach((voucher, index) => {
                const startAngle = index * sliceAngle + currentRotation;
                const endAngle = startAngle + sliceAngle;
                
                // Vẽ phần hình tròn
                ctx.beginPath();
                ctx.arc(radius, radius, radius - 10, startAngle, endAngle);
                ctx.lineTo(radius, radius);
                ctx.fillStyle = colors[index];
                ctx.fill();
                ctx.strokeStyle = '#fff';
                ctx.lineWidth = 2;
                ctx.stroke();
                
                // Vẽ text
                ctx.save();
                ctx.translate(radius, radius);
                ctx.rotate(startAngle + sliceAngle / 2);
                ctx.textAlign = 'right';
                ctx.fillStyle = '#fff';
                ctx.font = 'bold 16px Arial';
                ctx.fillText(voucher.discount + '%', radius - 30, 10);
                ctx.restore();
            });
            
            // Vẽ tâm vòng quay
            ctx.beginPath();
            ctx.arc(radius, radius, 20, 0, 2 * Math.PI);
            ctx.fillStyle = '#fff';
            ctx.fill();
            ctx.strokeStyle = '#667eea';
            ctx.lineWidth = 3;
            ctx.stroke();
        }
        
        drawWheel();
        
        // Quay vòng
        spinBtn.addEventListener('click', async () => {
            if (isSpinning) return;
            
            isSpinning = true;
            spinBtn.disabled = true;
            spinBtn.classList.add('spinning');
            resultBox.classList.remove('show');
            
            // Random số vòng quay và vị trí dừng
            const spins = Math.floor(Math.random() * 5) + 5; // 5-10 vòng
            const stopIndex = Math.floor(Math.random() * vouchers.length);
            const stopAngle = (2 * Math.PI) / vouchers.length * stopIndex;
            const totalRotation = spins * 2 * Math.PI + stopAngle;
            
            // Animation quay
            const startTime = Date.now();
            const duration = 3000; // 3 giây
            
            const animate = () => {
                const elapsed = Date.now() - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Easing function
                const easeOut = 1 - Math.pow(1 - progress, 3);
                currentRotation = totalRotation * easeOut;
                drawWheel();
                
                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    // Quay xong
                    currentRotation = stopAngle;
                    drawWheel();
                    isSpinning = false;
                    spinBtn.classList.remove('spinning');
                    spinBtn.disabled = false;
                    
                    // Hiển thị kết quả
                    selectedVoucher = vouchers[stopIndex];
                    showResult(selectedVoucher);
                }
            };
            
            animate();
        });
        
        // Hiển thị kết quả
        function showResult(voucher) {
            document.getElementById('resultCode').textContent = voucher.code;
            document.getElementById('resultDiscount').textContent = `Giảm ${voucher.discount}%`;
            resultBox.classList.add('show');
        }
        
        // Lưu voucher
        document.getElementById('saveVoucherBtn').addEventListener('click', async () => {
            if (!selectedVoucher) return;
            
            try {
                // Lưu vào database với hạn 1 ngày
                const response = await fetch('./api/save_voucher_to_db.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        code: selectedVoucher.code,
                        discount: selectedVoucher.discount
                    })
                });
                
                if (!response.ok) {
                    throw new Error('HTTP error, status = ' + response.status);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    alert('✅ Đã lưu voucher vào database!\nHạn sử dụng: ' + data.voucher.expire_date);
                    // Lưu vào localStorage
                    localStorage.setItem('selectedVoucher', selectedVoucher.code);
                    localStorage.setItem('selectedVoucherDiscount', selectedVoucher.discount);
                    loadSavedVouchers();
                    resultBox.classList.remove('show');
                    spinBtn.disabled = false;
                } else {
                    alert('❌ Lỗi: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('❌ Lỗi khi lưu voucher: ' + error.message);
            }
        });
        
        // Tải danh sách voucher đã lưu
        async function loadSavedVouchers() {
            try {
                const response = await fetch('./api/get_saved_vouchers.php');
                
                if (!response.ok) {
                    throw new Error('HTTP error, status = ' + response.status);
                }
                
                const data = await response.json();
                
                if (data.success && data.vouchers.length > 0) {
                    let html = '<div class="saved-vouchers">';
                    html += '<h4>📌 Voucher Của Tôi (' + data.vouchers.length + ')</h4>';
                    
                    data.vouchers.forEach(v => {
                        html += `
                            <div class="voucher-item">
                                <div class="voucher-item-code">${v.code}</div>
                                <div class="voucher-item-discount">Giảm ${v.discount}%</div>
                                <button class="use-voucher-btn" onclick="useVoucher('${v.code}')">Dùng</button>
                            </div>
                        `;
                    });
                    
                    html += '</div>';
                    document.getElementById('savedVouchersContainer').innerHTML = html;
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        // Dùng voucher
        function useVoucher(code) {
            // Lưu vào localStorage
            localStorage.setItem('selectedVoucher', code);
            // Tìm discount value
            const voucher = vouchers.find(v => v.code === code);
            if (voucher) {
                localStorage.setItem('selectedVoucherDiscount', voucher.discount);
            }
            alert('✅ Đã chọn voucher: ' + code + '\nQuay về trang chủ để áp dụng');
        }
        
        // Tải voucher đã lưu khi vào trang
        loadSavedVouchers();
    </script>
</body>
</html>
