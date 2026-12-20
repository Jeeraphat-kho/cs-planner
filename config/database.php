<?php
/**
 * CMU Computer Science Study Planner
 * Database Configuration & PDO Connection
 */

defined('APP_INIT') or define('APP_INIT', true);

class Database {
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $host = getenv('DB_HOST') ?: 'sql105.infinityfree.com';
        $port = getenv('DB_PORT') ?: '3306';
        $dbname = getenv('DB_NAME') ?: 'if0_43132362_cmu_cs_planner';
        $user = getenv('DB_USER') ?: 'if0_43132362';
        $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'jPc8P0T44lkrTyw'; // ค่าเริ่มต้น MAMP

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            self::$pdo = new PDO($dsn, $user, $pass, $options);
            self::$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            return self::$pdo;
        } catch (PDOException $e) {
            // หากเชื่อมต่อด้วยรหัสผ่าน 'root' ล้มเหลว ให้ลองเชื่อมต่อแบบไม่มีรหัสผ่าน (กรณี XAMPP)
            if ($pass === 'root') {
                try {
                    self::$pdo = new PDO($dsn, 'root', '', $options);
                    self::$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
                    return self::$pdo;
                } catch (PDOException $e2) {
                    // ล้มเหลวทั้งสองแบบ
                }
            }

            // ถ้าเรียกผ่าน API ให้ตอบกลับเป็น JSON
            if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ กรุณาตรวจสอบการตั้งค่าฐานข้อมูล หรือรัน setup.php',
                    'error' => $e->getMessage()
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // แสดง Error บนหน้าเว็บ
            die('<div style="font-family: sans-serif; padding: 2rem; max-width: 650px; margin: 40px auto; border: 1px solid #fed7aa; border-radius: 12px; background: #fffaf0;">
                <h3 style="color: #c2410c; margin-top:0;">⚠️ ยังไม่ได้ติดตั้งฐานข้อมูล หรือเชื่อมต่อไม่สำเร็จ</h3>
                <p>ระบบพยายามเชื่อมต่อฐานข้อมูล <strong>' . htmlspecialchars($dbname) . '</strong> ที่ <strong>' . htmlspecialchars($host . ':' . $port) . '</strong></p>
                <p>หากเพิ่งเริ่มต้นใช้งาน กรุณาคลิกปุ่มด้านล่างเพื่อสร้างฐานข้อมูลและตารางอัตโนมัติ:</p>
                <p><a href="setup.php" style="display:inline-block; padding:10px 20px; background:#6366f1; color:white; text-decoration:none; border-radius:8px; font-weight:bold;">🚀 คลิกที่นี่เพื่อรัน setup.php</a></p>
                <hr style="border:0; border-top:1px solid #fed7aa; margin:20px 0;">
                <small style="color: #64748b;">รายละเอียดข้อผิดพลาด: ' . htmlspecialchars($e->getMessage()) . '</small>
            </div>');
        }
    }
}
