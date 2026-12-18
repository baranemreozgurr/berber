-- Berber Randevu Sistemi | MySQL 5.7+ / MariaDB 10.2+ | phpMyAdmin > Içe Aktar
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(20) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(80) PRIMARY KEY,
  v MEDIUMTEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  duration SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  active TINYINT(1) NOT NULL DEFAULT 1,
  sort INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS staff (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  title VARCHAR(120) NULL,
  bio TEXT NULL,
  photo VARCHAR(255) NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  sort INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS staff_hours (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  staff_id INT UNSIGNED NOT NULL,
  weekday TINYINT UNSIGNED NOT NULL COMMENT '0=Pazartesi ... 6=Pazar',
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  is_off TINYINT(1) NOT NULL DEFAULT 0,
  UNIQUE KEY uq_staff_day (staff_id, weekday),
  CONSTRAINT fk_hours_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS staff_leaves (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  staff_id INT UNSIGNED NOT NULL,
  leave_date DATE NOT NULL,
  note VARCHAR(190) NULL,
  UNIQUE KEY uq_leave (staff_id, leave_date),
  CONSTRAINT fk_leave_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS campaigns (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(500) NULL,
  discount_type ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
  discount_value DECIMAL(10,2) NOT NULL DEFAULT 0,
  code VARCHAR(40) NULL COMMENT 'Bos ise otomatik uygulanir',
  start_date DATE NULL,
  end_date DATE NULL,
  active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS appointments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_phone VARCHAR(20) NOT NULL,
  customer_email VARCHAR(190) NULL,
  staff_id INT UNSIGNED NOT NULL,
  service_id INT UNSIGNED NOT NULL,
  campaign_id INT UNSIGNED NULL,
  appt_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  discount DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('pending','confirmed','completed','cancelled','noshow') NOT NULL DEFAULT 'pending',
  note VARCHAR(500) NULL,
  token CHAR(32) NOT NULL UNIQUE,
  reminded TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  active_slot TINYINT(1) GENERATED ALWAYS AS (IF(status IN ('cancelled','noshow'), NULL, 1)) STORED,
  UNIQUE KEY uq_slot (staff_id, appt_date, start_time, active_slot),
  KEY idx_date (appt_date),
  KEY idx_user (user_id),
  CONSTRAINT fk_appt_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_appt_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE RESTRICT,
  CONSTRAINT fk_appt_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
  CONSTRAINT fk_appt_campaign FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT UNSIGNED NOT NULL UNIQUE,
  user_id INT UNSIGNED NOT NULL,
  staff_id INT UNSIGNED NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  comment VARCHAR(1000) NULL,
  approved TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rev_appt FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
  CONSTRAINT fk_rev_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_rev_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gallery (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255) NOT NULL,
  caption VARCHAR(190) NULL,
  sort INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notification_log (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  channel ENUM('email','sms') NOT NULL,
  recipient VARCHAR(190) NOT NULL,
  subject VARCHAR(255) NULL,
  message TEXT NULL,
  status VARCHAR(190) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;

-- ===== Varsayilan veriler =====
INSERT IGNORE INTO users (id,name,email,phone,password_hash,role) VALUES
(1,'Yönetici','admin@berber.com','905000000000','$2y$10$lmWgtMoPJj3MrJLzYrjo2emG16q4kWVEy5W4OtIhGlAyvIQXCtxa2','admin');

INSERT IGNORE INTO settings (k,v) VALUES
('site_name','Golden Blade Barber'),
('tagline','Erkek Bakımında Premium Deneyim'),
('hero_title','Tarzınızı Ustalara Emanet Edin'),
('hero_text','Klasik berberlik geleneğini modern dokunuşlarla buluşturuyoruz. Online randevunuzu saniyeler içinde oluşturun, sıra beklemeyin.'),
('hero_image',''),
('about_title','Hakkımızda'),
('about_text','Golden Blade Barber, 2010 yılından bu yana şehrin kalbinde erkek bakımı alanında hizmet vermektedir. Deneyimli ekibimiz, hijyen standartlarımız ve kişiye özel yaklaşımımızla her ziyareti bir ayrıcalığa dönüştürür.\n\nSaç kesimi, sakal tasarımı, cilt bakımı ve damat paketleriyle ihtiyacınız olan her şey tek çatı altında.'),
('about_image',''),
('phone','0 (212) 000 00 00'),
('whatsapp','905000000000'),
('email','info@ornek.com'),
('address','Örnek Mah. Atatürk Cad. No:1, İstanbul'),
('work_hours_text','Pzt-Cmt: 09:30 - 20:00 | Pazar: Kapalı'),
('instagram','https://instagram.com/'),
('maps_embed_url',''),
('maps_link',''),
('meta_description','Online randevulu premium berber salonu. Saç kesimi, sakal tıraşı, cilt bakımı ve damat tıraşı için hemen randevu alın.'),
('slot_interval','30'),
('min_notice_hours','1'),
('cancel_hours','2'),
('auto_confirm','1'),
('review_auto_approve','1'),
('email_enabled','1'),
('mail_from',''),
('admin_email',''),
('notify_admin','1'),
('sms_enabled','0'),
('sms_url','https://sms-saglayici.com/api?user=KULLANICI&pass=SIFRE&to={phone}&text={message}'),
('sms_post_body',''),
('msg_created','Sayın {ad}, {tarih} {saat} tarihli {hizmet} randevunuz ({berber}) alındı. Yönetmek için: {link} - {isletme}'),
('msg_confirmed','Sayın {ad}, {tarih} {saat} randevunuz onaylandı. Sizi bekliyoruz. - {isletme}'),
('msg_cancelled','Sayın {ad}, {tarih} {saat} tarihli randevunuz iptal edildi. - {isletme}'),
('msg_rescheduled','Sayın {ad}, randevunuz {tarih} {saat} olarak güncellendi. - {isletme}'),
('msg_reminder','Hatırlatma: Sayın {ad}, yarın {saat} saatinde {hizmet} randevunuz var. - {isletme}');

INSERT INTO services (name,description,price,duration,sort)
SELECT * FROM (
 SELECT 'Saç Kesimi' n,'Yüz hattınıza uygun profesyonel kesim, yıkama ve şekillendirme.' d,400.00 p,30 t,1 s UNION ALL
 SELECT 'Sakal Tıraşı','Sıcak havlu ve ustura ile klasik sakal tıraşı.',250.00,20,2 UNION ALL
 SELECT 'Saç + Sakal','Saç kesimi ve sakal tasarımı bir arada avantajlı paket.',600.00,50,3 UNION ALL
 SELECT 'Cilt Bakımı','Derin temizlik, peeling ve nemlendirme maskesi.',350.00,30,4 UNION ALL
 SELECT 'Damat Tıraşı','Özel gününüz için komple bakım paketi.',1500.00,90,5 UNION ALL
 SELECT 'Çocuk Tıraşı','12 yaş altı çocuklar için saç kesimi.',300.00,25,6
) x WHERE NOT EXISTS (SELECT 1 FROM services);

INSERT INTO staff (name,title,bio,sort)
SELECT * FROM (
 SELECT 'Emre Yılmaz' n,'Usta Berber' t,'15 yıllık tecrübesiyle klasik ve modern kesimlerde uzman.' b,1 s UNION ALL
 SELECT 'Can Demir','Sakal Tasarım Uzmanı','Ustura ve sakal şekillendirme konusunda ödüllü usta.',2 UNION ALL
 SELECT 'Burak Kaya','Stilist','Trend kesimler ve cilt bakımı konusunda uzman.',3
) x WHERE NOT EXISTS (SELECT 1 FROM staff);

INSERT IGNORE INTO staff_hours (staff_id,weekday,start_time,end_time,is_off)
SELECT s.id,w.d,'09:30:00','20:00:00',IF(w.d=6,1,0) FROM staff s
CROSS JOIN (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) w;

INSERT INTO campaigns (title,description,discount_type,discount_value,code,active)
SELECT 'Hoş Geldin İndirimi','İlk randevunuzda HOSGELDIN koduyla %10 indirim.','percent',10,'HOSGELDIN',1
WHERE NOT EXISTS (SELECT 1 FROM campaigns);
