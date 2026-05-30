<?php
session_start();
date_default_timezone_set('Asia/Bangkok');

$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

$selected_date = $_GET['report_date'] ?? date('Y-m-d');
$date_now = date('Y-m-d');

// --- 1. ดึงข้อมูลสรุปยอด ---
$cashQuery = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE DATE(created_at) = '$selected_date' AND status = 'done' AND payment_method = 'cash'")->fetch_assoc();
$scanQuery = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE DATE(created_at) = '$selected_date' AND status = 'done' AND payment_method = 'scan'")->fetch_assoc();
$orderCount = $conn->query("SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = '$selected_date' AND status = 'done'")->fetch_assoc();

$valCash = (float)($cashQuery['total'] ?? 0);
$valScan = (float)($scanQuery['total'] ?? 0);
$totalToday = $valCash + $valScan;

// --- 2. ข้อมูลกราฟ 7 วันย้อนหลัง ---
$days = []; $totals = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("$selected_date -$i days"));
    $label = date('d/m', strtotime($date));
    $query = $conn->query("SELECT SUM(total_price) as daily_total FROM orders WHERE DATE(created_at) = '$date' AND status = 'done'")->fetch_assoc();
    $days[] = $label;
    $totals[] = (float)($query['daily_total'] ?? 0);
}

// --- 3. อันดับเมนูขายดี (TOP 10) ---
$bestMenu = $conn->query("
    SELECT m.name, SUM(oi.qty) as total_qty, SUM(oi.qty * oi.price) as total_revenue
    FROM order_items oi 
    JOIN menu m ON oi.menu_id = m.menu_id 
    JOIN orders o ON oi.order_id = o.order_id 
    WHERE o.status = 'done' AND DATE(o.created_at) = '$selected_date'
    GROUP BY m.menu_id 
    ORDER BY total_qty DESC 
    LIMIT 10
");

$menuNames=[]; $menuTotals=[]; $tableRows = "";
while($row = $bestMenu->fetch_assoc()){ 
    $menuNames[] = $row['name']; 
    $menuTotals[] = (int)$row['total_qty'];
    $tableRows .= "<tr>
                    <td>{$row['name']}</td>
                    <td style='text-align:center;'>{$row['total_qty']}</td>
                    <td style='text-align:right;'>฿ ".number_format($row['total_revenue'])."</td>
                   </tr>";
}

if(empty($menuNames)) { 
    $menuNames = ['ไม่มีข้อมูล']; $menuTotals = [0]; 
    $tableRows = "<tr><td colspan='3' style='text-align:center; color:#ccc; padding:20px;'>ไม่พบข้อมูลยอดขายในวันที่เลือก</td></tr>";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - สรุปยอดขาย</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* สไตล์เดิมของคุณทั้งหมด */
        body { font-family: 'Kanit', sans-serif; background: #f0f2f5; margin: 0; padding-bottom: 50px; }
        .header { background: #4b2e2b; color: white; padding: 25px 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 15px; }
        .filter-box { background: rgba(255,255,255,0.1); padding: 10px 15px; border-radius: 12px; display: flex; align-items: center; gap: 10px; }
        .filter-box input { border: none; border-radius: 5px; padding: 5px 10px; font-family: 'Kanit'; }
        .container { max-width: 1200px; margin: auto; padding: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .card { background: white; padding: 20px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; }
        .card-label { font-size: 0.85rem; color: #888; margin-bottom: 5px; }
        .card-value { font-size: 1.6rem; font-weight: 600; color: #333; }
        .grid-main { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 25px; }
        .box { background: white; padding: 20px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .box h3 { margin: 0 0 20px 0; font-weight: 500; font-size: 1.1rem; color: #4b2e2b; border-left: 4px solid #4b2e2b; padding-left: 10px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background: #f8f9fa; padding: 12px; text-align: left; font-size: 0.9rem; color: #666; }
        .data-table td { padding: 12px; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        .btn-export { background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-family: 'Kanit'; }
        @media (max-width: 850px) { .grid-main { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div id="print-area">
    <div class="header">
        <div>
            <h1 style="margin:0; font-size: 1.4rem;">📊 รายงานสรุปยอดขาย</h1>
            <p style="margin:5px 0 0 0; opacity: 0.7; font-size: 0.9rem;">ข้อมูลวันที่: <?= date('d/m/Y', strtotime($selected_date)) ?></p>
        </div>
        
        <div class="filter-box" id="hide-on-pdf">
            <form onsubmit="return false;" style="display: flex; align-items: center; gap: 10px;">
                <label style="font-size: 0.9rem;">เลือกวันที่:</label>
                <input type="date" name="report_date" value="<?= $selected_date ?>" onchange="loadPage('dashboard.php?report_date=' + this.value, document.getElementById('default-menu'))">
            </form>
            <button class="btn-export" onclick="exportPDF()">PDF</button>
        </div>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="card"><div class="card-label">💵 เงินสด</div><div class="card-value">฿<?= number_format($valCash); ?></div></div>
            <div class="card"><div class="card-label">📱 สแกนจ่าย</div><div class="card-value">฿<?= number_format($valScan); ?></div></div>
            <div class="card"><div class="card-label">📦 จำนวนบิล</div><div class="card-value"><?= number_format($orderCount['total']); ?> รายการ</div></div>
            <div class="card" style="background: #4b2e2b; color: white;">
                <div class="card-label" style="color: rgba(255,255,255,0.7)">รายได้รวมทั้งหมด</div>
                <div class="card-value" style="color: white; font-size: 2rem;">฿<?= number_format($totalToday); ?></div>
            </div>
        </div>

        <div class="grid-main">
            <div class="box">
                <h3>📈 แนวโน้มยอดขายรวม (7 วันย้อนหลัง)</h3>
                <div style="height: 300px;"><canvas id="lineChart"></canvas></div>
            </div>
            
            <div class="box">
                <h3>💳 สัดส่วนการชำระเงิน</h3>
                <div style="height: 300px;"><canvas id="pieChart"></canvas></div>
            </div>
        </div>

        <div class="grid-main">
            <div class="box">
                <h3>🏆 10 อันดับเมนูขายดีประจำวัน</h3>
                <div style="height: 350px;"><canvas id="barChart"></canvas></div>
            </div>
            <div class="box">
                <h3>📝 รายละเอียดเมนูขายดี</h3>
                <table class="data-table">
                    <thead>
                        <tr><th>ชื่อเมนู</th><th style="text-align:center;">จำนวน</th><th style="text-align:right;">ยอดขาย</th></tr>
                    </thead>
                    <tbody>
                        <?= $tableRows ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// ฟังก์ชันวาดกราฟที่รวมการทำลาย Instance เก่าป้องกัน Error
function initDashboardCharts() {
    // ตรวจสอบว่ามี Chart Library หรือยัง
    if (typeof Chart === 'undefined') return;

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    };

    // ล้างกราฟเก่าก่อนวาดใหม่ (สำคัญมากสำหรับระบบ fetch)
    const charts = ["lineChart", "pieChart", "barChart"];
    charts.forEach(id => {
        let existingChart = Chart.getChart(id);
        if (existingChart) existingChart.destroy();
    });

    // 1. Line Chart
    new Chart(document.getElementById("lineChart"), {
        type: 'line',
        data: {
            labels: <?= json_encode($days); ?>,
            datasets: [{
                label: 'รายได้ (บาท)',
                data: <?= json_encode($totals); ?>,
                borderColor: '#4b2e2b',
                backgroundColor: 'rgba(75, 46, 43, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: commonOptions
    });

    // 2. Pie Chart
    new Chart(document.getElementById("pieChart"), {
        type: 'doughnut',
        data: {
            labels: ['เงินสด', 'สแกนจ่าย'],
            datasets: [{
                data: [<?= $valCash; ?>, <?= $valScan; ?>],
                backgroundColor: ['#4b2e2b', '#e67e22'],
                borderWidth: 0
            }]
        },
        options: commonOptions
    });

    // 3. Bar Chart
    new Chart(document.getElementById("barChart"), {
        type: 'bar',
        data: {
            labels: <?= json_encode($menuNames); ?>,
            datasets: [{
                label: 'จำนวนจาน',
                data: <?= json_encode($menuTotals); ?>,
                backgroundColor: '#27ae60',
                borderRadius: 5
            }]
        },
        options: commonOptions
    });
}

// เรียกทำงานทันที (หน่วงเวลาเล็กน้อยเพื่อให้ Canvas ถูก render ใน DOM)
setTimeout(initDashboardCharts, 200);

// ฟังก์ชัน Export เดิมของคุณ
function exportPDF() {
    const element = document.getElementById('print-area');
    const hideUI = document.getElementById('hide-on-pdf');
    hideUI.style.display = 'none';
    const opt = {
        margin: 0.2,
        filename: 'Report_<?= $selected_date ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save().then(() => {
        hideUI.style.display = 'flex';
    });
}
</script>
</body>
</html>