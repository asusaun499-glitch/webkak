# Had Lek POS — XAMPP

หน้าเว็บสาธารณะสำหรับลูกค้ามีเฉพาะหน้าแรกและรีวิว ส่วนหน้า POS, ครัว, วัตถุดิบ และยอดขายต้องมีเซสชันแอดมิน หน้า PHP และ API ตรวจสิทธิ์ทั้งฝั่ง server

## หน้าเว็บ
- หน้าแรกและสั่งจัดส่ง: `http://localhost/hadlek-pos-xampp/`

ลูกค้าแตะภาพเมนูเพื่อเพิ่มลงตะกร้า ระบบคำนวณราคาและตรวจวัตถุดิบก่อนส่งออเดอร์ ลูกค้ากรอกชื่อและที่อยู่ แล้วติดตามคิวได้จากหน้าเดิม เมื่อแอดมินกด “จัดส่งสำเร็จ” ระบบจะเปิดแบบฟอร์มรีวิว (รีวิวรอตรวจสอบก่อนเผยแพร่) การชำระเงินตั้งเป็นเงินสดเมื่อรับสินค้า
- รีวิว: `http://localhost/hadlek-pos-xampp/frontend/reviews.html`
- POS (แอดมิน): `http://localhost/hadlek-pos-xampp/frontend/pos.php`
- จอครัว (แอดมิน): `http://localhost/hadlek-pos-xampp/frontend/kitchen.php`
- วัตถุดิบ (แอดมิน): `http://localhost/hadlek-pos-xampp/frontend/inventory.php`
- สรุปยอดขาย (แอดมิน): `http://localhost/hadlek-pos-xampp/frontend/reports.php`

## โครงสร้าง
- `frontend/index.html`, `site.js`, `assets/` — หน้าแรกและรูปเมนูในเครื่อง
- `frontend/reviews.html`, `reviews.js` — แบบประเมินและหน้าจัดการรีวิว
- `frontend/pos.php`, `kitchen.php`, `inventory.php`, `reports.php` — หน้าสำหรับแอดมิน
- `backend/api.php` — API แยก endpoint ตามข้อมูลที่แต่ละหน้าต้องใช้
- `backend/private/` — config และ bootstrap; Apache ปิดการเปิดไฟล์ตรงจากเว็บ

ฐานข้อมูล `hadlek_pos` และตารางรีวิวถูกสร้างแล้ว ต้องเปิด Apache และ MySQL ใน XAMPP ก่อนใช้ ค่าเชื่อมต่ออยู่ใน `backend/private/config.php`.

รีวิวตามแบบประเมินเก็บเพศ ช่วงอายุ ความถี่ คะแนน 7 ด้าน เมนูที่ชอบ และข้อเสนอแนะ รีวิวใหม่และข้อมูลตัวอย่าง 5 รายการตั้งเป็นรอตรวจ ผู้ดูแลอนุมัติก่อนจึงเผยแพร่ คะแนนและจำนวนในสรุปคำนวณจากรีวิวที่อนุมัติเท่านั้น

ภาพอาหารใน `frontend/assets/` เป็นไฟล์ภายในเว็บเพื่อให้โหลดได้โดยไม่เรียกแหล่งภาพภายนอก หน้าแอดมินอัปเดตเฉพาะข้อมูลที่จำเป็นต่อแต่ละงาน