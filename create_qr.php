<div class="qr-page">
    <div class="qr-card">
        <div class="qr-header">
            <span class="qr-icon">🍴</span>
            <h2 class="qr-title">สร้าง QR Code สั่งอาหาร</h2>
            <p class="qr-subtitle">เลขโต๊ะจะถูกระบุลงในภาพโดยอัตโนมัติ</p>
        </div>

        <div class="qr-input-group">
            <input id="table_number" type="number" placeholder="ระบุเลขโต๊ะ" min="1">
            <button onclick="createQR()" class="create-btn">สร้างรหัส QR</button>
        </div>

        <div class="qr-preview">
            <canvas id="qr_canvas" style="display:none; max-width: 100%; height: auto; border-radius: 10px;"></canvas>
            <p id="placeholder_text">ใส่เลขโต๊ะแล้วกดปุ่มสร้าง</p>
        </div>

        <button id="download_btn" onclick="downloadQR()" class="download-btn">
            ⬇ ดาวน์โหลดไฟล์ภาพ (PNG)
        </button>
    </div>
</div>

<style>
    /* 🎨 ดีไซน์โทนอบอุ่น "ตู้กับข้าวบ้านยาย" */
    .qr-page { display: flex; justify-content: center; align-items: center; padding: 40px 20px; }
    .qr-card { 
        background: white; padding: 30px; width: 100%; max-width: 380px; 
        border-radius: 20px; box-shadow: 0 10px 30px rgba(75, 46, 43, 0.1); text-align: center;
    }
    .qr-title { color: #4b2e2b; margin: 0; font-size: 20px; }
    .qr-subtitle { color: #888; font-size: 13px; margin-bottom: 20px; }
    
    .qr-input-group { display: flex; gap: 10px; margin-bottom: 20px; }
    .qr-input-group input { 
        flex: 1; padding: 12px; border: 2px solid #eee; border-radius: 10px; 
        outline: none; font-size: 16px; transition: 0.3s; 
    }
    .qr-input-group input:focus { border-color: #4b2e2b; }

    .create-btn { 
        background: #4b2e2b; color: white; border: none; padding: 0 20px; 
        border-radius: 10px; cursor: pointer; font-weight: bold;
    }

    .qr-preview { 
        background: #fdfdfd; border: 2px dashed #eee; border-radius: 15px; 
        padding: 15px; min-height: 250px; display: flex; align-items: center; justify-content: center;
    }
    #placeholder_text { color: #bbb; font-size: 14px; }

    .download-btn { 
        margin-top: 20px; width: 100%; padding: 15px; background: #27ae60; 
        color: white; border: none; border-radius: 10px; font-weight: bold; 
        display: none; cursor: pointer; transition: 0.3s;
    }
    .download-btn:hover { background: #219150; }
</style>

<script>
function createQR() {
    const table = document.getElementById("table_number").value;
    if (!table) return alert("กรุณาระบุเลขโต๊ะ");

    const canvas = document.getElementById("qr_canvas");
    const ctx = canvas.getContext("2d");
    const placeholder = document.getElementById("placeholder_text");
    const downloadBtn = document.getElementById("download_btn");

    // กำหนดขนาด Canvas (เผื่อพื้นที่ด้านล่างสำหรับข้อความ)
    canvas.width = 400;
    canvas.height = 500;

    const url = "http://192.168.1.181/food-ordering/menu.php?table=" + table;
    const qrSrc = "https://api.qrserver.com/v1/create-qr-code/?size=350x350&data=" + encodeURIComponent(url);

    const img = new Image();
    img.crossOrigin = "anonymous"; // สำคัญ: เพื่อให้ดาวน์โหลดรูปข้าม Domain ได้
    img.src = qrSrc;

    img.onload = function() {
        // 1. ล้างพื้นหลังเป็นสีขาว
        ctx.fillStyle = "white";
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // 2. วาด QR Code (วางกึ่งกลาง)
        ctx.drawImage(img, 25, 20, 350, 350);

        // 3. ตั้งค่าตัวอักษร
        ctx.fillStyle = "#4b2e2b"; // สีน้ำตาลเข้ม
        ctx.textAlign = "center";
        
        // วาด "โต๊ะที่ X"
        ctx.font = "bold 32px Sans-serif";
        ctx.fillText("โต๊ะที่ " + table, canvas.width / 2, 415);

        // วาด "สแกนสั่งอาหารตรงนี้"
        ctx.font = "20px Sans-serif";
        ctx.fillStyle = "#888";
        ctx.fillText("สแกนสั่งอาหารตรงนี้", canvas.width / 2, 455);

        // แสดงผล
        placeholder.style.display = "none";
        canvas.style.display = "block";
        downloadBtn.style.display = "block";
    };
}

function downloadQR() {
    const canvas = document.getElementById("qr_canvas");
    const table = document.getElementById("table_number").value;
    const link = document.createElement("a");
    link.download = "QR_Table_" + table + ".png";
    link.href = canvas.toDataURL("image/png");
    link.click();
}
</script>