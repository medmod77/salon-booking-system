<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Strict'
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/config.php';

function respond(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function ensureColumn(PDO $pdo, string $table, string $column, string $definition): void {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
    $stmt->execute([$table, $column]);
    if ((int)$stmt->fetchColumn() === 0) {
        $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
    }
}

function initDatabase(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        s_key VARCHAR(100) PRIMARY KEY,
        s_val TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS services (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        duration INT NOT NULL DEFAULT 60,
        buffer INT NOT NULL DEFAULT 15,
        touchup_weeks INT NOT NULL DEFAULT 0,
        price BIGINT NOT NULL DEFAULT 0,
        deposit BIGINT NOT NULL DEFAULT 0,
        mat_id INT NULL,
        mat_qty DECIMAL(10,2) NOT NULL DEFAULT 0,
        prep_notes TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS staff (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        role VARCHAR(150) DEFAULT '',
        share_percent DECIMAL(5,2) NOT NULL DEFAULT 40,
        settled_total BIGINT NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS inventory (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        unit VARCHAR(50) DEFAULT 'عدد',
        stock DECIMAL(10,2) NOT NULL DEFAULT 0,
        min_stock DECIMAL(10,2) NOT NULL DEFAULT 3,
        unit_cost BIGINT NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_name VARCHAR(150) NOT NULL,
        client_phone VARCHAR(30) NOT NULL,
        service_id INT NOT NULL,
        staff_id INT NOT NULL,
        booking_date VARCHAR(20) NOT NULL,
        start_time VARCHAR(10) NOT NULL,
        total_minutes INT NOT NULL DEFAULT 60,
        status VARCHAR(40) NOT NULL DEFAULT 'تاییدشده',
        delivered_recorded TINYINT(1) NOT NULL DEFAULT 0,
        reminder_sent TINYINT(1) NOT NULL DEFAULT 0,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_booking_date_staff (booking_date, staff_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS finance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(250) NOT NULL,
        f_type VARCHAR(20) NOT NULL,
        amount BIGINT NOT NULL DEFAULT 0,
        booking_id INT NULL,
        staff_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Safe migrations for existing installations
    ensureColumn($pdo, 'bookings', 'delivered_recorded', 'TINYINT(1) NOT NULL DEFAULT 0 AFTER status');
    ensureColumn($pdo, 'bookings', 'reminder_sent', 'TINYINT(1) NOT NULL DEFAULT 0 AFTER delivered_recorded');
    ensureColumn($pdo, 'staff', 'settled_total', 'BIGINT NOT NULL DEFAULT 0 AFTER share_percent');
    ensureColumn($pdo, 'finance', 'booking_id', 'INT NULL AFTER amount');
    ensureColumn($pdo, 'finance', 'staff_id', 'INT NULL AFTER booking_id');

    $defaults = [
        'salon_name' => 'کلینیک تخصصی زیبایی روژین',
        'salon_tagline' => 'رزرو آنلاین خدمات میکروپیگمنتیشن، ابرو، پوست و زیبایی',
        'work_start' => '09:30',
        'work_end' => '20:00',
        'slot_step' => '30',
        'cancel_hours' => '24',
        'admin_pass' => DEFAULT_ADMIN_PASS,
        'sms_enabled' => '0',
        'sms_provider' => 'kavenegar',
        'sms_api_key' => '',
        'sms_sender' => '',
        'sms_tpl_confirm' => '{name} عزیز، نوبت {service} شما در {salon} برای تاریخ {date} ساعت {time} ثبت شد. کد پیگیری: {code}',
        'sms_tpl_reminder' => '{name} عزیز، یادآوری نوبت {service} فردا {date} ساعت {time} در {salon}. منتظر دیدار شما هستیم.',
        'cron_token' => bin2hex(random_bytes(8))
    ];
    $settingInsert = $pdo->prepare("INSERT IGNORE INTO settings (s_key, s_val) VALUES (?, ?)");
    foreach ($defaults as $key => $value) {
        $settingInsert->execute([$key, $value]);
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM inventory")->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO inventory (name, unit, stock, min_stock, unit_cost) VALUES
            ('پک سوزن و پیگمنت استریل', 'پک', 10, 3, 350000),
            ('بی‌حسی موضعی تخصصی', 'عدد', 2, 3, 280000)");
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO services
            (name, description, duration, buffer, touchup_weeks, price, deposit, mat_id, mat_qty, prep_notes) VALUES
            ('میکروبلیدینگ ابرو (نچرال / فشن بروز)', 'طراحی اختصاصی بر اساس جام چهره با پیگمنت ارگانیک و پک یک‌بارمصرف', 120, 20, 5, 3200000, 500000, 1, 1, 'از ۲۴ ساعت قبل از مصرف کافئین زیاد و داروهای رقیق‌کننده خون خودداری کنید.'),
            ('شیدینگ و کانتورینگ تخصصی لب', 'رفع تیرگی و فرم‌دهی مخملی لب با رنگ‌های معدنی بدون سرب', 150, 20, 6, 3600000, 600000, 1, 1, 'از ۳ روز قبل لب‌ها را آبرسانی کنید و در صورت سابقه تبخال قرص پیشگیری مصرف نمایید.'),
            ('جلسه ترمیم تخصصی (Touch-up)', 'تثبیت نهایی رنگ و اصلاح ظرافت‌ها (۴ تا ۸ هفته پس از جلسه اول)', 60, 15, 0, 1100000, 300000, 1, 0.5, 'حداقل ۳۰ روز از جلسه اول گذشته باشد و پوسته سطحی کاملاً ترمیم شده باشد.')");
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM staff")->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO staff (name, role, share_percent, settled_total) VALUES
            ('مهسا کاظمی', 'مستر پیگمنتر ابرو و لب', 45, 0),
            ('نگین راد', 'متخصص میکروبلیدینگ و پوست', 40, 0)");
    }
}

function getSettingsMap(PDO $pdo): array {
    $rows = $pdo->query("SELECT s_key, s_val FROM settings")->fetchAll();
    $map = [];
    foreach ($rows as $row) {
        $map[$row['s_key']] = $row['s_val'];
    }
    return $map;
}

function adminSessionIsValid(): bool {
    if (empty($_SESSION['admin_authenticated']) || empty($_SESSION['admin_login_at'])) {
        return false;
    }
    if (time() - (int)($_SESSION['admin_last_activity'] ?? $_SESSION['admin_login_at']) > 7200) {
        $_SESSION = [];
        session_destroy();
        return false;
    }
    $_SESSION['admin_last_activity'] = time();
    return true;
}

function requireAdmin(): void {
    if (!adminSessionIsValid()) {
        respond(['ok' => false, 'error' => 'نشست مدیریت معتبر نیست یا منقضی شده است. دوباره وارد شوید.'], 401);
    }
}

function readInput(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        respond(['ok' => false, 'error' => 'ساختار اطلاعات ارسالی معتبر نیست.'], 400);
    }
    return $decoded;
}

function validTime(string $time): bool {
    return (bool)preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time);
}

function validDate(string $date): bool {
    if (!preg_match('/^(\d{4})[\/-](\d{1,2})[\/-](\d{1,2})$/', $date, $m)) return false;
    return checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
}

function normalizeDate(string $date): string {
    preg_match('/^(\d{4})[\/-](\d{1,2})[\/-](\d{1,2})$/', $date, $m);
    return sprintf('%04d-%02d-%02d', (int)$m[1], (int)$m[2], (int)$m[3]);
}

function gregorianToJalali(int $gy, int $gm, int $gd): string {
    $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
    $days = 355666 + (365 * $gy) + ((int)(($gy2 + 3) / 4)) - ((int)(($gy2 + 99) / 100)) + ((int)(($gy2 + 399) / 400)) + $gd + $g_d_m[$gm - 1];
    $jy = -1595 + (33 * ((int)($days / 12053)));
    $days %= 12053;
    $jy += 4 * ((int)($days / 1461));
    $days %= 1461;
    if ($days > 365) {
        $jy += (int)(($days - 1) / 365);
        $days = ($days - 1) % 365;
    }
    if ($days < 186) {
        $jm = 1 + (int)($days / 31);
        $jd = 1 + ($days % 31);
    } else {
        $jm = 7 + (int)(($days - 186) / 30);
        $jd = 1 + (($days - 186) % 30);
    }
    return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
}

function formatDateForSms(string $ymd): string {
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $ymd, $m)) {
        return gregorianToJalali((int)$m[1], (int)$m[2], (int)$m[3]);
    }
    return $ymd;
}

function sendSmsNotification(array $settings, string $phone, string $message): array {
    if (($settings['sms_enabled'] ?? '0') !== '1') {
        return ['sent' => false, 'reason' => 'disabled'];
    }
    $apiKey = trim((string)($settings['sms_api_key'] ?? ''));
    $sender = trim((string)($settings['sms_sender'] ?? ''));
    $provider = trim((string)($settings['sms_provider'] ?? 'kavenegar'));
    $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
    if ($apiKey === '' || $cleanPhone === '' || !function_exists('curl_init')) {
        return ['sent' => false, 'reason' => 'missing_config_or_curl'];
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);

    if ($provider === 'kavenegar') {
        $url = 'https://api.kavenegar.com/v1/' . rawurlencode($apiKey) . '/sms/send.json';
        $postFields = ['receptor' => $cleanPhone, 'message' => $message];
        if ($sender !== '') $postFields['sender'] = $sender;
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
    } elseif ($provider === 'melipayamak') {
        // Expects apiKey format "username:password"
        $parts = explode(':', $apiKey, 2);
        $url = 'https://rest.payamak-panel.com/api/SendSMS/SendSMS';
        $postFields = [
            'username' => $parts[0] ?? '',
            'password' => $parts[1] ?? '',
            'to' => $cleanPhone,
            'from' => $sender,
            'text' => $message,
            'isFlash' => false
        ];
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
    } else {
        // Custom HTTP GET/POST webhook URL in sms_api_key with placeholders {to}, {text}, {sender}
        $url = str_replace(
            ['{to}', '{text}', '{sender}'],
            [rawurlencode($cleanPhone), rawurlencode($message), rawurlencode($sender)],
            $apiKey
        );
        curl_setopt($ch, CURLOPT_URL, $url);
    }

    $resp = curl_exec($ch);
    $err = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resp === false || $code >= 400) {
        error_log("Salon SMS error [{$provider}]: HTTP {$code} {$err}");
        return ['sent' => false, 'reason' => $err ?: "HTTP {$code}"];
    }
    return ['sent' => true];
}

try {
    $pdo = getPDO();
    initDatabase($pdo);
} catch (Throwable $e) {
    error_log('Salon API database initialization error: ' . $e->getMessage());
    respond(['ok' => false, 'error' => 'خطا در اتصال یا آماده‌سازی دیتابیس. تنظیمات فایل config.php و دسترسی دیتابیس را بررسی کنید.'], 500);
}

$input = readInput();
$action = $_GET['action'] ?? ($input['action'] ?? 'state');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    if ($action === 'login') {
        if ($method !== 'POST') {
            respond(['ok' => false, 'error' => 'روش ارسال درخواست معتبر نیست.'], 405);
        }
        $settings = getSettingsMap($pdo);
        $password = (string)($input['password'] ?? '');
        $stored = (string)($settings['admin_pass'] ?? DEFAULT_ADMIN_PASS);

        $verified = password_get_info($stored)['algo'] !== null
            ? password_verify($password, $stored)
            : hash_equals($stored, $password);

        if (!$verified) {
            usleep(250000);
            respond(['ok' => false, 'error' => 'رمز عبور اشتباه است.'], 401);
        }

        if (password_get_info($stored)['algo'] === null) {
            $upgrade = $pdo->prepare("UPDATE settings SET s_val = ? WHERE s_key = 'admin_pass'");
            $upgrade->execute([password_hash($password, PASSWORD_DEFAULT)]);
        }

        session_regenerate_id(true);
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['admin_login_at'] = time();
        $_SESSION['admin_last_activity'] = time();
        respond(['ok' => true]);
    }

    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        respond(['ok' => true]);
    }

    if ($action === 'state') {
        $settings = getSettingsMap($pdo);
        unset($settings['admin_pass']);

        $isAdmin = adminSessionIsValid();
        if (!$isAdmin) {
            // Hide sensitive SMS API credentials and cron token from public visitors
            unset($settings['sms_api_key'], $settings['sms_sender'], $settings['cron_token']);
        }

        $result = [
            'ok' => true,
            'settings' => $settings,
            'services' => $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll(),
            'staff' => $pdo->query("SELECT id, name, role, share_percent, settled_total FROM staff ORDER BY id ASC")->fetchAll(),
        ];

        if ($isAdmin) {
            $result['inventory'] = $pdo->query("SELECT * FROM inventory ORDER BY id ASC")->fetchAll();
            $result['bookings'] = $pdo->query("SELECT * FROM bookings ORDER BY booking_date DESC, start_time DESC, id DESC")->fetchAll();
            $result['finance'] = $pdo->query("SELECT * FROM finance ORDER BY id DESC")->fetchAll();
            $result['admin_authenticated'] = true;
        } else {
            $result['inventory'] = [];
            $result['bookings'] = [];
            $result['finance'] = [];
            $result['admin_authenticated'] = false;
        }
        respond($result);
    }

    if ($action === 'availability') {
        $date = trim((string)($_GET['date'] ?? ''));
        if (!validDate($date)) {
            respond(['ok' => false, 'error' => 'تاریخ انتخاب‌شده معتبر نیست.'], 400);
        }
        $normalizedDate = normalizeDate($date);
        $stmt = $pdo->prepare("SELECT staff_id, start_time, total_minutes FROM bookings
            WHERE booking_date = ? AND status <> 'لغو شده'");
        $stmt->execute([$normalizedDate]);
        respond(['ok' => true, 'booked' => $stmt->fetchAll()]);
    }

    // Cron-compatible reminder runner (can be called by Admin button OR via cPanel Cron with ?action=send_reminders&token=...)
    if ($action === 'send_reminders') {
        $settings = getSettingsMap($pdo);
        $token = (string)($_GET['token'] ?? ($input['token'] ?? ''));
        $validToken = !empty($settings['cron_token']) && hash_equals((string)$settings['cron_token'], $token);
        if (!adminSessionIsValid() && !$validToken) {
            respond(['ok' => false, 'error' => 'دسترسی غیرمجاز برای اجرای یادآور پیامکی.'], 401);
        }
        if (($settings['sms_enabled'] ?? '0') !== '1') {
            respond(['ok' => false, 'error' => 'سامانه پیامک در بخش تنظیمات غیرفعال است.'], 422);
        }

        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $stmt = $pdo->prepare("SELECT b.*, s.name AS service_name FROM bookings b
            LEFT JOIN services s ON s.id = b.service_id
            WHERE b.booking_date = ? AND b.status IN ('تاییدشده', 'در انتظار') AND b.reminder_sent = 0");
        $stmt->execute([$tomorrow]);
        $dueBookings = $stmt->fetchAll();

        $sentCount = 0;
        $tpl = $settings['sms_tpl_reminder'] ?? '{name} عزیز، یادآوری نوبت {service} فردا {date} ساعت {time} در {salon}.';
        $salonName = $settings['salon_name'] ?? 'کلینیک زیبایی';

        foreach ($dueBookings as $b) {
            $msg = str_replace(
                ['{name}', '{service}', '{salon}', '{date}', '{time}', '{code}'],
                [$b['client_name'], $b['service_name'] ?? 'خدمت زیبایی', $salonName, formatDateForSms($b['booking_date']), $b['start_time'], (string)$b['id']],
                $tpl
            );
            $res = sendSmsNotification($settings, $b['client_phone'], $msg);
            if ($res['sent']) {
                $pdo->prepare("UPDATE bookings SET reminder_sent = 1 WHERE id = ?")->execute([(int)$b['id']]);
                $sentCount++;
            }
        }
        respond(['ok' => true, 'sent_count' => $sentCount, 'target_date' => formatDateForSms($tomorrow)]);
    }

    $adminActions = [
        'add_service', 'update_service', 'delete_service',
        'add_staff', 'delete_staff', 'settle_staff',
        'add_inventory', 'restock_inventory',
        'update_booking_status', 'delete_booking',
        'add_finance', 'save_settings', 'test_sms'
    ];
    if (in_array($action, $adminActions, true)) {
        requireAdmin();
        if ($method !== 'POST') {
            respond(['ok' => false, 'error' => 'روش ارسال درخواست معتبر نیست.'], 405);
        }
    }

    if ($action === 'test_sms') {
        $settings = getSettingsMap($pdo);
        $phone = trim((string)($input['phone'] ?? ''));
        if ($phone === '') respond(['ok' => false, 'error' => 'شماره موبایل تست را وارد کنید.'], 400);
        $msg = 'پیامک آزمایشی سامانه مدیریت ' . ($settings['salon_name'] ?? 'کلینیک زیبایی');
        $res = sendSmsNotification($settings, $phone, $msg);
        if (!$res['sent']) {
            respond(['ok' => false, 'error' => 'ارسال پیامک ناموفق بود: ' . ($res['reason'] ?? 'تنظیمات درگاه را بررسی کنید.')], 422);
        }
        respond(['ok' => true]);
    }

    if ($action === 'book') {
        if ($method !== 'POST') {
            respond(['ok' => false, 'error' => 'روش ارسال درخواست معتبر نیست.'], 405);
        }

        $clientName = trim((string)($input['client_name'] ?? ''));
        $clientPhone = trim((string)($input['client_phone'] ?? ''));
        $serviceId = (int)($input['service_id'] ?? 0);
        $staffId = (int)($input['staff_id'] ?? 0);
        $date = trim((string)($input['booking_date'] ?? ''));
        $startTime = trim((string)($input['start_time'] ?? ''));
        $notes = trim((string)($input['notes'] ?? ''));

        if ($clientName === '' || $clientPhone === '' || $serviceId < 1 ||
            !validDate($date) || !validTime($startTime)) {
            respond(['ok' => false, 'error' => 'اطلاعات رزرو ناقص یا نامعتبر است.'], 400);
        }
        $normalizedDate = normalizeDate($date);
        if ($normalizedDate < date('Y-m-d')) {
            respond(['ok' => false, 'error' => 'امکان ثبت نوبت برای تاریخ‌های گذشته وجود ندارد.'], 422);
        }
        if (mb_strlen($clientName) > 150 || mb_strlen($clientPhone) > 30 || mb_strlen($notes) > 5000) {
            respond(['ok' => false, 'error' => 'طول یکی از فیلدهای ارسالی بیش از حد مجاز است.'], 400);
        }

        $srvStmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
        $srvStmt->execute([$serviceId]);
        $service = $srvStmt->fetch();
        if (!$service) {
            respond(['ok' => false, 'error' => 'خدمت انتخاب‌شده یافت نشد.'], 404);
        }

        $totalMinutes = (int)$service['duration'] + (int)$service['buffer'];
        if ($totalMinutes < 1 || $totalMinutes > 1440) {
            respond(['ok' => false, 'error' => 'مدت‌زمان خدمت معتبر نیست.'], 422);
        }

        $settings = getSettingsMap($pdo);
        $workStart = $settings['work_start'] ?? '09:30';
        $workEnd = $settings['work_end'] ?? '20:00';
        $step = max(1, (int)($settings['slot_step'] ?? 30));
        if (!validTime($workStart) || !validTime($workEnd)) {
            respond(['ok' => false, 'error' => 'ساعات کاری در تنظیمات معتبر نیست.'], 500);
        }

        [$sh, $sm] = array_map('intval', explode(':', $startTime));
        [$wsh, $wsm] = array_map('intval', explode(':', $workStart));
        [$weh, $wem] = array_map('intval', explode(':', $workEnd));
        $newStart = $sh * 60 + $sm;
        $newEnd = $newStart + $totalMinutes;
        $workStartMinutes = $wsh * 60 + $wsm;
        $workEndMinutes = $weh * 60 + $wem;

        if ($newStart < $workStartMinutes || $newEnd > $workEndMinutes ||
            (($newStart - $workStartMinutes) % $step) !== 0) {
            respond(['ok' => false, 'error' => 'ساعت انتخاب‌شده خارج از ساعات کاری یا خارج از فاصله زمانی مجاز است.'], 422);
        }

        $pdo->beginTransaction();
        $bookingLock = false;
        try {
            $lockStmt = $pdo->prepare("SELECT GET_LOCK(CONCAT('salon_booking_', ?), 5)");
            $lockStmt->execute([$normalizedDate]);
            $bookingLock = ((int)$lockStmt->fetchColumn() === 1);
            if (!$bookingLock) {
                $pdo->rollBack();
                respond(['ok' => false, 'error' => 'سامانه در حال ثبت نوبت دیگری است. چند لحظه بعد دوباره تلاش کنید.'], 503);
            }

            if ($staffId === 0) {
                $staffRows = $pdo->query("SELECT id FROM staff ORDER BY id ASC")->fetchAll();
                $staffId = 0;
                foreach ($staffRows as $staffRow) {
                    $check = $pdo->prepare("SELECT COUNT(*) FROM bookings
                        WHERE booking_date = ? AND staff_id = ? AND status <> 'لغو شده'
                        AND (? < (TIME_TO_SEC(start_time) / 60 + total_minutes))
                        AND (? > (TIME_TO_SEC(start_time) / 60))");
                    $check->execute([$normalizedDate, (int)$staffRow['id'], $newStart, $newEnd]);
                    if ((int)$check->fetchColumn() === 0) {
                        $staffId = (int)$staffRow['id'];
                        break;
                    }
                }
            } else {
                $staffCheck = $pdo->prepare("SELECT COUNT(*) FROM staff WHERE id = ?");
                $staffCheck->execute([$staffId]);
                if ((int)$staffCheck->fetchColumn() === 0) {
                    $staffId = -1;
                }
            }

            if ($staffId < 1) {
                $pdo->rollBack();
                respond(['ok' => false, 'error' => 'برای این بازه زمانی متخصص آزادی وجود ندارد.'], 409);
            }

            $conflict = $pdo->prepare("SELECT COUNT(*) FROM bookings
                WHERE booking_date = ? AND staff_id = ? AND status <> 'لغو شده'
                AND (? < (TIME_TO_SEC(start_time) / 60 + total_minutes))
                AND (? > (TIME_TO_SEC(start_time) / 60))");
            $conflict->execute([$normalizedDate, $staffId, $newStart, $newEnd]);
            if ((int)$conflict->fetchColumn() > 0) {
                $pdo->rollBack();
                respond(['ok' => false, 'error' => 'این بازه زمانی قبلاً رزرو شده است. لطفاً ساعت دیگری انتخاب کنید.'], 409);
            }

            $insert = $pdo->prepare("INSERT INTO bookings
                (client_name, client_phone, service_id, staff_id, booking_date, start_time, total_minutes, status, delivered_recorded, reminder_sent, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'تاییدشده', 0, 0, ?)");
            $insert->execute([$clientName, $clientPhone, $serviceId, $staffId, $normalizedDate, $startTime, $totalMinutes, $notes]);
            $newBookingId = (int)$pdo->lastInsertId();

            $pdo->commit();
            if ($bookingLock) {
                $release = $pdo->prepare("SELECT RELEASE_LOCK(CONCAT('salon_booking_', ?))");
                $release->execute([$normalizedDate]);
            }

            // Send booking confirmation SMS if enabled
            $smsStatus = ['sent' => false];
            if (($settings['sms_enabled'] ?? '0') === '1') {
                $tpl = $settings['sms_tpl_confirm'] ?? '{name} عزیز، نوبت {service} شما در {salon} برای تاریخ {date} ساعت {time} ثبت شد. کد پیگیری: {code}';
                $msg = str_replace(
                    ['{name}', '{service}', '{salon}', '{date}', '{time}', '{code}'],
                    [$clientName, $service['name'], $settings['salon_name'] ?? 'کلینیک زیبایی', formatDateForSms($normalizedDate), $startTime, (string)$newBookingId],
                    $tpl
                );
                $smsStatus = sendSmsNotification($settings, $clientPhone, $msg);
            }

            respond(['ok' => true, 'booking_id' => $newBookingId, 'sms_sent' => $smsStatus['sent']]);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($bookingLock) {
                $release = $pdo->prepare("SELECT RELEASE_LOCK(CONCAT('salon_booking_', ?))");
                $release->execute([$normalizedDate]);
            }
            throw $e;
        }
    }

    if ($action === 'add_service') {
        $name = trim((string)($input['name'] ?? ''));
        $duration = (int)($input['duration'] ?? 60);
        $buffer = (int)($input['buffer'] ?? 15);
        if ($name === '' || mb_strlen($name) > 200 || $duration < 1 || $duration > 1440 || $buffer < 0 || $buffer > 1440) {
            respond(['ok' => false, 'error' => 'نام یا مدت‌زمان خدمت معتبر نیست.'], 400);
        }
        $stmt = $pdo->prepare("INSERT INTO services
            (name, description, duration, buffer, touchup_weeks, price, deposit, mat_id, mat_qty, prep_notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $matId = !empty($input['mat_id']) ? (int)$input['mat_id'] : null;
        $stmt->execute([
            $name, trim((string)($input['description'] ?? '')),
            $duration, $buffer,
            max(0, (int)($input['touchup_weeks'] ?? 0)), max(0, (int)($input['price'] ?? 0)),
            max(0, (int)($input['deposit'] ?? 0)), $matId,
            max(0, (float)($input['mat_qty'] ?? 0)), trim((string)($input['prep_notes'] ?? ''))
        ]);
        respond(['ok' => true]);
    }

    if ($action === 'update_service') {
        $name = trim((string)($input['name'] ?? ''));
        $duration = (int)($input['duration'] ?? 60);
        $buffer = (int)($input['buffer'] ?? 0);
        if ($name === '' || mb_strlen($name) > 200 || $duration < 1 || $duration > 1440 || $buffer < 0 || $buffer > 1440) {
            respond(['ok' => false, 'error' => 'نام یا مدت‌زمان خدمت معتبر نیست.'], 400);
        }
        $matId = !empty($input['mat_id']) ? (int)$input['mat_id'] : null;
        $stmt = $pdo->prepare("UPDATE services
            SET name=?, description=?, duration=?, buffer=?, touchup_weeks=?, price=?, deposit=?, mat_id=?, mat_qty=?, prep_notes=?
            WHERE id=?");
        $stmt->execute([
            $name,
            trim((string)($input['description'] ?? '')),
            $duration,
            $buffer,
            max(0, (int)($input['touchup_weeks'] ?? 0)),
            max(0, (int)($input['price'] ?? 0)),
            max(0, (int)($input['deposit'] ?? 0)),
            $matId,
            max(0, (float)($input['mat_qty'] ?? 0)),
            trim((string)($input['prep_notes'] ?? '')),
            (int)($input['id'] ?? 0)
        ]);
        respond(['ok' => true]);
    }

    if ($action === 'delete_service') {
        $id = (int)($input['id'] ?? 0);
        $check = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE service_id = ?");
        $check->execute([$id]);
        if ((int)$check->fetchColumn() > 0) respond(['ok' => false, 'error' => 'این خدمت در سوابق رزرو استفاده شده و قابل حذف نیست.'], 409);
        $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
        respond(['ok' => true]);
    }

    if ($action === 'add_staff') {
        $name = trim((string)($input['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 150) respond(['ok' => false, 'error' => 'نام متخصص معتبر نیست.'], 400);
        $share = (float)($input['share_percent'] ?? 40);
        if ($share < 0 || $share > 100) respond(['ok' => false, 'error' => 'درصد سهم باید بین صفر تا صد باشد.'], 422);
        $stmt = $pdo->prepare("INSERT INTO staff (name, role, share_percent, settled_total) VALUES (?, ?, ?, 0)");
        $stmt->execute([$name, trim((string)($input['role'] ?? '')), $share]);
        respond(['ok' => true]);
    }

    if ($action === 'settle_staff') {
        $staffId = (int)($input['id'] ?? 0);
        $amount = (int)($input['amount'] ?? 0);
        if ($staffId < 1 || $amount <= 0) {
            respond(['ok' => false, 'error' => 'مبلغ تسویه معتبر نیست.'], 400);
        }
        $pdo->beginTransaction();
        try {
            $stStmt = $pdo->prepare("SELECT * FROM staff WHERE id = ? FOR UPDATE");
            $stStmt->execute([$staffId]);
            $st = $stStmt->fetch();
            if (!$st) {
                $pdo->rollBack();
                respond(['ok' => false, 'error' => 'متخصص یافت نشد.'], 404);
            }
            $pdo->prepare("UPDATE staff SET settled_total = settled_total + ? WHERE id = ?")->execute([$amount, $staffId]);
            $pdo->prepare("INSERT INTO finance (title, f_type, amount, staff_id) VALUES (?, 'expense', ?, ?)")
                ->execute(["تسویه پورسانت متخصص: {$st['name']}", $amount, $staffId]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        respond(['ok' => true]);
    }

    if ($action === 'delete_staff') {
        $id = (int)($input['id'] ?? 0);
        $check = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE staff_id = ?");
        $check->execute([$id]);
        if ((int)$check->fetchColumn() > 0) respond(['ok' => false, 'error' => 'این متخصص در سوابق رزرو ثبت شده و قابل حذف نیست.'], 409);
        $pdo->prepare("DELETE FROM staff WHERE id = ?")->execute([$id]);
        respond(['ok' => true]);
    }

    if ($action === 'add_inventory') {
        $name = trim((string)($input['name'] ?? ''));
        if ($name === '') respond(['ok' => false, 'error' => 'نام کالا الزامی است.'], 400);
        $unit = trim((string)($input['unit'] ?? 'عدد'));
        $stock = max(0, (float)($input['stock'] ?? 0));
        $minStock = max(0, (float)($input['min_stock'] ?? 3));
        $unitCost = max(0, (int)($input['unit_cost'] ?? 0));
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO inventory (name, unit, stock, min_stock, unit_cost) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $unit, $stock, $minStock, $unitCost]);
            if ($stock > 0 && $unitCost > 0) {
                $pdo->prepare("INSERT INTO finance (title, f_type, amount) VALUES (?, 'expense', ?)")
                    ->execute(["خرید متریال اولیه: {$name} ({$stock} {$unit})", (int)round($stock * $unitCost)]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        respond(['ok' => true]);
    }

    if ($action === 'restock_inventory') {
        $id = (int)($input['id'] ?? 0);
        $qty = (float)($input['qty'] ?? 0);
        if ($id < 1 || $qty <= 0) respond(['ok' => false, 'error' => 'شناسه کالا یا مقدار شارژ معتبر نیست.'], 400);
        $pdo->beginTransaction();
        try {
            $itemStmt = $pdo->prepare("SELECT * FROM inventory WHERE id = ? FOR UPDATE");
            $itemStmt->execute([$id]);
            $item = $itemStmt->fetch();
            if (!$item) {
                $pdo->rollBack();
                respond(['ok' => false, 'error' => 'کالای موردنظر یافت نشد.'], 404);
            }
            $pdo->prepare("UPDATE inventory SET stock = stock + ? WHERE id = ?")->execute([$qty, $id]);
            if ((int)$item['unit_cost'] > 0) {
                $pdo->prepare("INSERT INTO finance (title, f_type, amount) VALUES (?, 'expense', ?)")
                    ->execute(["شارژ انبار: {$item['name']} (+{$qty} {$item['unit']})", (int)round($qty * (int)$item['unit_cost'])]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        respond(['ok' => true]);
    }

    if ($action === 'update_booking_status') {
        $allowedStatuses = ['تاییدشده', 'لغو شده', 'انجام‌شده', 'در انتظار'];
        $status = trim((string)($input['status'] ?? ''));
        $bookingId = (int)($input['id'] ?? 0);
        if (!in_array($status, $allowedStatuses, true) || $bookingId < 1) {
            respond(['ok' => false, 'error' => 'وضعیت یا شناسه رزرو معتبر نیست.'], 422);
        }

        $pdo->beginTransaction();
        $recordedNow = false;
        $lowStockWarning = null;
        try {
            $bkStmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? FOR UPDATE");
            $bkStmt->execute([$bookingId]);
            $booking = $bkStmt->fetch();
            if (!$booking) {
                $pdo->rollBack();
                respond(['ok' => false, 'error' => 'نوبت موردنظر یافت نشد.'], 404);
            }

            $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?")->execute([$status, $bookingId]);

            if ($status === 'انجام‌شده' && (int)($booking['delivered_recorded'] ?? 0) === 0) {
                $srvStmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
                $srvStmt->execute([(int)$booking['service_id']]);
                $srv = $srvStmt->fetch();

                if ($srv) {
                    $price = (int)$srv['price'];
                    if ($price > 0) {
                        $finStmt = $pdo->prepare("INSERT INTO finance (title, f_type, amount, booking_id) VALUES (?, 'income', ?, ?)");
                        $finStmt->execute([
                            "درآمد انجام خدمت: {$srv['name']} — {$booking['client_name']} (کد {$bookingId})",
                            $price,
                            $bookingId
                        ]);
                    }

                    $matId = !empty($srv['mat_id']) ? (int)$srv['mat_id'] : 0;
                    $matQty = (float)($srv['mat_qty'] ?? 0);
                    if ($matId > 0 && $matQty > 0) {
                        $invStmt = $pdo->prepare("SELECT * FROM inventory WHERE id = ? FOR UPDATE");
                        $invStmt->execute([$matId]);
                        $inv = $invStmt->fetch();
                        if ($inv) {
                            $newStock = max(0.0, (float)$inv['stock'] - $matQty);
                            $pdo->prepare("UPDATE inventory SET stock = ? WHERE id = ?")->execute([$newStock, $matId]);
                            if ($newStock <= (float)$inv['min_stock']) {
                                $lowStockWarning = "هشدار انبار: موجودی «{$inv['name']}» به {$newStock} {$inv['unit']} رسید.";
                            }
                        }
                    }
                }

                $pdo->prepare("UPDATE bookings SET delivered_recorded = 1 WHERE id = ?")->execute([$bookingId]);
                $recordedNow = true;
            }

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }

        respond([
            'ok' => true,
            'recorded_now' => $recordedNow,
            'low_stock_warning' => $lowStockWarning
        ]);
    }

    if ($action === 'delete_booking') {
        $pdo->prepare("DELETE FROM bookings WHERE id = ?")->execute([(int)($input['id'] ?? 0)]);
        respond(['ok' => true]);
    }

    if ($action === 'add_finance') {
        $title = trim((string)($input['title'] ?? ''));
        $type = trim((string)($input['f_type'] ?? ''));
        $amount = (int)($input['amount'] ?? 0);
        if ($title === '' || !in_array($type, ['income', 'expense'], true) || $amount <= 0) {
            respond(['ok' => false, 'error' => 'عنوان، نوع و مبلغ تراکنش را به‌درستی وارد کنید.'], 400);
        }
        $pdo->prepare("INSERT INTO finance (title, f_type, amount) VALUES (?, ?, ?)")->execute([$title, $type, $amount]);
        respond(['ok' => true]);
    }

    if ($action === 'save_settings') {
        $allowed = [
            'salon_name', 'salon_tagline', 'work_start', 'work_end', 'slot_step', 'cancel_hours', 'admin_pass',
            'sms_enabled', 'sms_provider', 'sms_api_key', 'sms_sender', 'sms_tpl_confirm', 'sms_tpl_reminder'
        ];
        if (isset($input['work_start'], $input['work_end']) && validTime((string)$input['work_start']) && validTime((string)$input['work_end'])) {
            if (strtotime('1970-01-01 ' . $input['work_start']) >= strtotime('1970-01-01 ' . $input['work_end'])) {
                respond(['ok' => false, 'error' => 'پایان ساعت کاری باید بعد از شروع ساعت کاری باشد.'], 422);
            }
        }
        $stmt = $pdo->prepare("INSERT INTO settings (s_key, s_val) VALUES (?, ?)
            ON DUPLICATE KEY UPDATE s_val = VALUES(s_val)");
        foreach ($allowed as $key) {
            if (!isset($input[$key])) continue;
            $value = trim((string)$input[$key]);
            if ($key === 'admin_pass') {
                if ($value === '') continue;
                if (strlen($value) < 8) respond(['ok' => false, 'error' => 'رمز مدیر باید حداقل ۸ کاراکتر باشد.'], 422);
                $value = password_hash($value, PASSWORD_DEFAULT);
            }
            if ($key === 'sms_api_key' && $value === '') {
                // Keep existing API key if left blank
                continue;
            }
            if (in_array($key, ['work_start', 'work_end'], true) && !validTime($value)) {
                respond(['ok' => false, 'error' => 'قالب ساعت کاری معتبر نیست.'], 422);
            }
            if ($key === 'slot_step' && ((int)$value < 5 || (int)$value > 240)) {
                respond(['ok' => false, 'error' => 'فاصله زمانی نوبت‌ها باید بین ۵ تا ۲۴۰ دقیقه باشد.'], 422);
            }
            $stmt->execute([$key, $value]);
        }
        respond(['ok' => true]);
    }

    respond(['ok' => false, 'error' => 'دستور نامعتبر است.'], 404);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Salon API error [' . $action . ']: ' . $e->getMessage());
    respond(['ok' => false, 'error' => 'در پردازش درخواست خطایی رخ داد. گزارش فنی در لاگ سرور ثبت شد.'], 500);
}
