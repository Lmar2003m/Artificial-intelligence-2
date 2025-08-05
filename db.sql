-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS robot_arm;

-- استخدام قاعدة البيانات
USE robot_arm;

-- إنشاء جدول الوضعيات
CREATE TABLE IF NOT EXISTS poses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    motor1 INT NOT NULL,
    motor2 INT NOT NULL,
    motor3 INT NOT NULL,
    motor4 INT NOT NULL,
    motor5 INT NOT NULL,
    motor6 INT NOT NULL,
    status INT DEFAULT 0, -- 1 = تشغيل، 0 = محفوظ فقط
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
