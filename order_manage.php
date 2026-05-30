<?php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if($conn->connect_error) die("Database Error");
$conn->set_charset("utf8mb4");

// ดึงออเดอร์ที่ยังไม่ปิด (โชว์สีส้ม ฟ้า เขียว)
$sql = "SELECT * FROM orders WHERE status IN ('pending', 'cooking', 'finished') ORDER BY created_at ASC";
$orders = $conn->query($sql);
$current_count = $orders->num_rows;
?>

<audio id="orderAudio" preload="auto">
    <source src="alert.mp3" type="audio/mpeg">
</audio>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap');
    .page { max-width: 800px; margin: auto; padding: 20px; font-family: 'Kanit', sans-serif; background: #f4f7f6; }
    .kitchen-header { text-align: center; padding: 15px; background: #4b2e2b; color: white; border-radius: 12px; margin-bottom: 25px; }
    
    /* 🎨 สีตามสถานะ */
    .order-card { background: white; border-radius: 16px; margin-bottom: 25px; box-shadow: 0 8px 20px rgba(0,0,0,0.06); overflow: hidden; }
    .order-card.pending { border-top: 10px solid #f59e0b; } /* 🟠 ส้ม */
    .order-card.cooking { border-top: 10px solid #3b82f6; } /* 🔵 ฟ้า */
    .order-card.finished { border-top: 10px solid #10b981; } /* 🟢 เขียว */

    .card-header { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; background: #fafafa; }
    .table-no { font-size: 24px; font-weight: 600; }
    
    .item-list { padding: 20px; }
    .order-item { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #eee; font-size: 19px; }
    
    .status-control { display: flex; gap: 8px; padding: 15px 20px; background: #f8f9fa; border-top: 1px solid #eee; }
    select { flex: 1.5; padding: 12px; border-radius: 10px; border: 2px solid #ddd; font-family: 'Kanit'; }

    .btn-save { background: #64748b; color: white; border: none; padding: 10px 15px; border-radius: 10px; cursor: pointer; font-weight: 600; }
    .btn-close-order { background: #dc2626; color: white; border: none; padding: 10px 15px; border-radius: 10px; cursor: pointer; font-weight: 600; flex: 1; }

    /* 🏦 Modal Design */
    #payModal { position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); display:none; z-index:9999; justify-content:center; align-items:center; }
    .modal-content { background:white; padding:30px; border-radius:20px; width:90%; max-width:400px; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
    .pay-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px; }
    .pay-btn { padding: 20px; border-radius: 15px; border: 2px solid #eee; cursor: pointer; transition: 0.2s; background: #fcfcfc; }
    .pay-btn:hover { border-color: #10b981; background: #f0fdf4; }
    .pay-btn div { font-size: 40px; margin-bottom: 10px; }
</style>

<div class="page">
    <div class="kitchen-header">
        <h2 style="margin:0;">👨‍🍳 ระบบห้องครัว & เช็คบิล</h2>
        <small id="sync-info">🟢 ระบบทำงานแบบเรียลไทม์</small>
    </div>

    <div id="order-container">
        <?php while($order = $orders->fetch_assoc()): ?>
            <div class="order-card <?php echo $order['status']; ?>">
                <div class="card-header">
                    <div class="table-no">โต๊ะที่ <?php echo $order['table_number']; ?></div>
                    <div style="color:#888;"><?php echo date("H:i", strtotime($order['created_at'])); ?> น.</div>
                </div>

                <div class="item-list">
                    <?php
                    $oid = $order['order_id'];
                    $items = $conn->query("SELECT menu.name, order_items.qty FROM order_items JOIN menu ON order_items.menu_id = menu.menu_id WHERE order_items.order_id = $oid");
                    while($item = $items->fetch_assoc()):
                    ?>
                        <div class="order-item">
                            <span><strong><?php echo $item['qty']; ?></strong> x <?php echo $item['name']; ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="status-control">
                    <select id="status_<?php echo $order['order_id']; ?>">
                        <option value="pending" <?php if($order['status']=="pending") echo "selected"; ?>>🟠 รับออเดอร์</option>
                        <option value="cooking" <?php if($order['status']=="cooking") echo "selected"; ?>>🔵 กำลังทำ</option>
                        <option value="finished" <?php if($order['status']=="finished") echo "selected"; ?>>🟢 เสร็จแล้ว</option>
                        <option value="cancelled" style="color:red;">🔴 ยกเลิกออเดอร์</option>
                    </select>
                    <button class="btn-save" onclick="updateStatus(<?php echo $order['order_id']; ?>)">ยืนยัน</button>
                    <button class="btn-close-order" onclick="openPayment(<?php echo $order['order_id']; ?>, '<?php echo $order['table_number']; ?>')">ปิดบิล</button>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div id="payModal">
    <div class="modal-content">
        <h2 id="modalTableTitle" style="margin:0;">โต๊ะที่ --</h2>
        <p style="color: #666;">เลือกรูปแบบการชำระเงินเพื่อปิดออเดอร์</p>
        <div class="pay-grid">
            <div class="pay-btn" onclick="confirmPayment('cash')">
                <div>💵</div><b>เงินสด</b>
            </div>
            <div class="pay-btn" onclick="confirmPayment('scan')">
                <div>📱</div><b>แสกนจ่าย</b>
            </div>
        </div>
        <button onclick="closeModal()" style="margin-top:20px; border:none; background:none; color:#999; cursor:pointer;">ยกเลิก</button>
    </div>
</div>

<script>
let lastOrderCount = <?php echo $current_count; ?>;
let selectedOrderId = null;
const audio = document.getElementById('orderAudio');

function autoRefresh() {
    fetch("order_manage.php?t=" + Date.now())
    .then(res => res.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newCount = doc.querySelectorAll('.order-card').length;
        if (newCount > lastOrderCount) {
            audio.play().catch(e => console.log("Unlock audio first"));
        }
        document.getElementById('order-container').innerHTML = doc.getElementById('order-container').innerHTML;
        lastOrderCount = newCount;
    });
}

setInterval(autoRefresh, 5000);

// 🌟 แก้ไข: เพิ่มส่วนยืนยันการลบ
function updateStatus(order_id) {
    let status = document.getElementById("status_" + order_id).value;
    
    if (status === 'cancelled') {
        if (confirm("⚠️ คุณต้องการยกเลิกออเดอร์นี้ใช่หรือไม่?\n(ข้อมูลจะถูกลบออกจากหน้านี้ทันที)")) {
            sendUpdate(order_id, status);
        }
    } else {
        sendUpdate(order_id, status);
    }
}

function openPayment(id, tableNum) {
    selectedOrderId = id;
    document.getElementById("modalTableTitle").innerText = "โต๊ะที่ " + tableNum;
    document.getElementById("payModal").style.display = "flex";
}

function closeModal() { document.getElementById("payModal").style.display = "none"; }

function confirmPayment(method) {
    fetch("update_status.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `order_id=${selectedOrderId}&status=done&payment_method=${method}`
    })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === "success") {
            window.open('print_receipt.php?order_id=' + selectedOrderId, '_blank');
            closeModal();
            autoRefresh();
        } else {
            window.open('print_receipt.php?order_id=' + selectedOrderId, '_blank');
            closeModal();
            autoRefresh();
        }
    });
}

function sendUpdate(order_id, status) {
    fetch("update_status.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `order_id=${order_id}&status=${status}`
    }).then(() => autoRefresh());
}

document.addEventListener('click', () => { console.log("System Ready"); }, {once: true});
</script>