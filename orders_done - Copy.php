<?php
date_default_timezone_set('Asia/Bangkok');
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

$date_now = date('Y-m-d');

// ดึงยอดสรุปเบื้องต้นของ "วันนี้" มาแสดงตอนโหลดหน้าครั้งแรก
$cash_total = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='done' AND payment_method='cash' AND DATE(created_at) = '$date_now'")->fetch_assoc()['total'] ?? 0;
$scan_total = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='done' AND payment_method='scan' AND DATE(created_at) = '$date_now'")->fetch_assoc()['total'] ?? 0;
$grand_total = $cash_total + $scan_total;
?>

<style>
    /* ... (CSS เดิมของคุณ) ... */
    @import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap');
    body { background-color: #f7f8fa; margin: 0; font-family: 'Kanit', sans-serif; -webkit-tap-highlight-color: transparent; }
    .orders-page { padding: 20px; max-width: 500px; margin: auto; }
    
    /* ส่วนที่เพิ่มใหม่: Date Picker Styling */
    .date-filter-box { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 15px; }
    .input-date { 
        padding: 8px 12px; border-radius: 12px; border: 1px solid #ddd; 
        font-family: 'Kanit'; font-size: 14px; color: #333; outline: none;
    }
    .btn-today { 
        background: #eee; border: none; padding: 8px 15px; border-radius: 12px; 
        font-family: 'Kanit'; font-size: 13px; cursor: pointer;
    }

    .filter-group { display: flex; gap: 8px; margin-bottom: 20px; justify-content: center; }
    .filter-btn { padding: 6px 16px; border-radius: 20px; border: 1px solid #ddd; background: white; font-family: 'Kanit'; font-size: 13px; cursor: pointer; transition: 0.2s; }
    .filter-btn.active { background: #4b2e2b; color: white; border-color: #4b2e2b; }
    .summary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 25px; }
    .summary-card { background: white; padding: 15px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); text-align: center; border: 1px solid #f0f0f0; }
    .summary-card.full { grid-column: 1 / span 2; background: #4b2e2b; color: white; border: none; }
    .summary-card div:first-child { font-size: 13px; opacity: 0.8; margin-bottom: 4px; }
    .summary-card div:last-child { font-size: 22px; font-weight: 600; }
    .bill-item { background: white; border-radius: 16px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); overflow: hidden; cursor: pointer; border: 1px solid #eee; transition: all 0.3s ease; }
    .bill-item.active { border-color: #4b2e2b; }
    .bill-header { padding: 18px 20px; display: flex; justify-content: space-between; align-items: center; }
    .table-num { font-size: 17px; font-weight: 500; color: #333; }
    .time { font-size: 12px; color: #aaa; margin-top: 2px; }
    .price { font-size: 19px; font-weight: 600; color: #16a34a; }
    .method-label { font-size: 10px; padding: 3px 10px; border-radius: 20px; font-weight: 600; text-transform: uppercase; }
    .m-cash { background: #e8f5e9; color: #2e7d32; }
    .m-scan { background: #e3f2fd; color: #1565c0; }
    .bill-details { max-height: 0; overflow: hidden; transition: max-height 0.4s ease; background: #fafafa; }
    .details-inner { padding: 0 20px 20px 20px; border-top: 1px dashed #eee; }
    .detail-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .detail-table td { padding: 8px 0; font-size: 14px; color: #555; }
    .detail-table .sum { text-align: right; font-weight: 500; color: #333; }
    .btn-back { display: block; text-align: center; padding: 20px; color: #999; text-decoration: none; font-size: 14px; }
</style>

<div class="orders-page">
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="margin: 0; font-weight: 500; color: #333;">ประวัติการขาย</h2>
        <span id="display_date_text" style="font-size: 14px; color: #888;">ข้อมูลประจำวันที่เลือก</span>
    </div>

    <div class="date-filter-box">
        <input type="date" id="select_date" class="input-date" value="<?php echo $date_now; ?>" onchange="fetchSaleHistory()">
        <button class="btn-today" onclick="resetToToday()">วันนี้</button>
    </div>

    <div class="filter-group">
        <button class="filter-btn active" onclick="setFilter('all', this)">ทั้งหมด</button>
        <button class="filter-btn" onclick="setFilter('day', this)">☀️ กลางวัน</button>
        <button class="filter-btn" onclick="setFilter('night', this)">🌙 กลางคืน</button>
    </div>

    <div class="summary-grid">
        <div class="summary-card full">
            <div id="summary_label">รายได้รวมประจำวันที่เลือก</div>
            <div id="grand_total_text">฿ <?php echo number_format($grand_total, 2); ?></div>
        </div>
        <div class="summary-card">
            <div>💵 เงินสด</div>
            <div id="cash_total_text" style="color: #2e7d32;">฿ <?php echo number_format($cash_total, 0); ?></div>
        </div>
        <div class="summary-card">
            <div>📱 สแกนจ่าย</div>
            <div id="scan_total_text" style="color: #1565c0;">฿ <?php echo number_format($scan_total, 0); ?></div>
        </div>
    </div>

    <div id="history_list_container">
        <div style="text-align:center; padding:30px; color:#ccc;">กำลังโหลดข้อมูล...</div>
    </div>

    <a href="#" onclick="loadPage('order_manage.php')" class="btn-back">← กลับหน้าจัดการออเดอร์</a>
</div>

<script>
function getThaiDate() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

let loadedDateString = getThaiDate(); 
let currentFilter = 'all';

function setFilter(mode, btn) {
    currentFilter = mode;
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    fetchSaleHistory();
}

// 🌟 ฟังก์ชันกลับมาดูของวันนี้
function resetToToday() {
    document.getElementById('select_date').value = getThaiDate();
    fetchSaleHistory();
}

function fetchSaleHistory() {
    const selectedDate = document.getElementById('select_date').value;
    const today = getThaiDate();

    // 🌟 เช็คข้ามวัน (เฉพาะเมื่อเลือกดูวันที่ปัจจุบัน)
    if (selectedDate === today && today !== loadedDateString) {
        window.location.reload(); 
        return;
    }

    // 🌟 ส่งวันที่ (date) ไปที่ API ด้วย
    fetch(`fetch_history_api.php?mode=${currentFilter}&date=${selectedDate}`)
    .then(response => response.json())
    .then(data => {
        document.getElementById('grand_total_text').innerText = "฿ " + data.summary.grand_total;
        document.getElementById('cash_total_text').innerText = "฿ " + data.summary.cash_total;
        document.getElementById('scan_total_text').innerText = "฿ " + data.summary.scan_total;
        
        const container = document.getElementById('history_list_container');
        if (!container.querySelector('.bill-item.active')) {
            container.innerHTML = data.html;
        }
    })
    .catch(error => console.error('Error:', error));
}

function toggleDetails(element) {
    const details = element.querySelector('.bill-details');
    const isActive = element.classList.contains('active');
    if (isActive) {
        element.classList.remove('active');
        details.style.maxHeight = null;
    } else {
        document.querySelectorAll('.bill-item').forEach(item => {
            item.classList.remove('active');
            item.querySelector('.bill-details').style.maxHeight = null;
        });
        element.classList.add('active');
        details.style.maxHeight = details.scrollHeight + "px";
    }
}

// อัปเดตทุก 5 วินาที
setInterval(() => {
    // จะอัปเดตอัตโนมัติเฉพาะเมื่อดู "วันนี้" เท่านั้น
    if(document.getElementById('select_date').value === getThaiDate()) {
        fetchSaleHistory();
    }
}, 5000);

fetchSaleHistory();
</script>