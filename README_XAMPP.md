# Kaiwan Shop - XAMPP Installation Guide

## Overview
ไฟล์โปรเจคนี้เป็นตัวอย่างร้านค้าออนไลน์ (PHP + MySQL) พร้อม:
- หน้าแสดงสินค้า, modal quick view
- ระบบสมาชิก (user/seller/admin) ใช้ `password_hash`
- ตะกร้า (cart) และการสั่งซื้อ (checkout)
- Seller & Admin dashboards
- ฐานข้อมูล SQL schema พร้อมคำสั่ง CREATE TABLE

## วิธีติดตั้งบน XAMPP (Windows)
1. ติดตั้ง XAMPP และสตาร์ท Apache + MySQL
2. คัดลอกโฟลเดอร์ `kaiwan_shop_project` ไปวางที่ `C:/xampp/htdocs/` (หรือใช้ชื่ออื่น)
3. เปิด phpMyAdmin (http://localhost/phpmyadmin) และรันไฟล์ `sql/schema.sql` เพื่อสร้างฐานข้อมูลและตาราง
4. แก้ไขไฟล์ `inc/config.php` ถ้าจำเป็น (เช่น ถ้า MySQL มีรหัสผ่าน ให้ตั้ง DB_PASS)
5. เข้าใช้งานผ่านเบราว์เซอร์: http://localhost/kaiwan_shop_project/index.php
6. ลงทะเบียนบัญชี:
   - สร้าง 1 admin ด้วยการรัน INSERT หรือแก้ role ในฐานข้อมูล แล้วล็อกอิน
   - หากต้องการทำ seller ให้สร้าง user แล้วเพิ่ม record ในตาราง `sellers` โดยชี้ user_id

## หมายเหตุ
- โค้ดนี้เป็นตัวอย่างการศึกษาและต้องปรับปรุงความปลอดภัยก่อนใช้งานจริง (เช่น การจัดการไฟล์อัพโหลด, CSRF token, validation)
- รูปภาพสินค้าในตัวอย่างใช้ URL ที่เก็บในฟิลด์ `image`

สนใจให้ปรับปรุง feature เพิ่มเติม แจ้งมาได้เลย :)
