<?php
header('Content-Type: text/html; charset=UTF-8');

// ข้อมูลหลักสูตรและอัตราค่าลงทะเบียนต่อวัน (ฝั่ง Server)
$courses = [
    'Web Development'         => 500,
    'Data Analytics'          => 700,
    'Artificial Intelligence' => 900,
    'Cybersecurity'           => 800,
];
$allowedCourses = array_keys($courses);

// ค่าเริ่มต้นสำหรับ Sticky Form และตัวแปรผลลัพธ์
$applicantId = '';
$fullName    = '';
$email       = '';
$course      = '';
$days        = '';
$errors      = [];
$result      = null;

// ตรวจสอบ HTTP Request Method
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    // 1. รับค่า ตรวจชนิดข้อมูล และตัดช่องว่างหัวท้าย
    $applicantId = $_POST['applicant_id'] ?? '';
    $applicantId = is_string($applicantId) ? trim($applicantId) : '';

    $fullName = $_POST['full_name'] ?? '';
    $fullName = is_string($fullName) ? trim($fullName) : '';

    $email = $_POST['email'] ?? '';
    $email = is_string($email) ? trim($email) : '';

    $course = $_POST['course'] ?? '';
    $course = is_string($course) ? trim($course) : '';

    $days = $_POST['days'] ?? '';
    $days = is_string($days) ? trim($days) : '';

    // 2. ตรวจสอบข้อมูลทุกฟิลด์ (เก็บทุก error ไว้แสดงพร้อมกัน)
    if ($applicantId === '') {
        $errors['applicant_id'] = 'กรุณากรอกรหัสผู้สมัคร';
    } elseif (preg_match('/\ATR[0-9]{3}\z/', $applicantId) !== 1) {
        $errors['applicant_id'] = 'รหัสผู้สมัครต้องขึ้นต้นด้วย TR ตามด้วยตัวเลข 3 หลัก';
    }

    if ($fullName === '') {
        $errors['full_name'] = 'กรุณากรอกชื่อ-นามสกุล';
    } elseif (mb_strlen($fullName, 'UTF-8') > 100) {
        $errors['full_name'] = 'ชื่อ-นามสกุลต้องไม่เกิน 100 ตัวอักษร';
    }

    if ($email === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }

    if ($course === '') {
        $errors['course'] = 'กรุณาเลือกหลักสูตรอบรม';
    } elseif (!in_array($course, $allowedCourses, true)) {
        $errors['course'] = 'หลักสูตรที่เลือกไม่อยู่ในรายการที่กำหนด';
    }

    if ($days === '') {
        $errors['days'] = 'กรุณากรอกจำนวนวันที่อบรม';
    } elseif (preg_match('/\A[0-9]+\z/', $days) !== 1) {
        $errors['days'] = 'จำนวนวันต้องเป็นจำนวนเต็ม 1-3 วัน';
    } elseif ((int)$days < 1 || (int)$days > 3) {
        $errors['days'] = 'จำนวนวันต้องอยู่ระหว่าง 1-3 วัน';
    }

    // 3. คำนวณค่าลงทะเบียนฝั่ง Server เฉพาะเมื่อไม่มีข้อผิดพลาด
    if (count($errors) === 0) {
        $daysInt    = (int)$days;
        $ratePerDay = $courses[$course];
        $totalFee   = $ratePerDay * $daysInt;

        $result = [
            'applicant_id' => $applicantId,
            'full_name'    => $fullName,
            'email'        => $email,
            'course'       => $course,
            'days'         => $daysInt,
            'rate_per_day' => $ratePerDay,
            'total_fee'    => $totalFee,
        ];
    }
} elseif ($requestMethod !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Method Not Allowed');
}

// =========================================================================
// ส่วนเสริมสำหรับแสดงผล UI เท่านั้น (ไม่กระทบ Logic การตรวจสอบหรือคำนวณด้านบน)
// สามารถเพิ่ม/แก้ไขคำอธิบายย่อหรือไอคอนของแต่ละหลักสูตรได้ที่นี่
// =========================================================================
$courseMeta = [
    'Web Development' => [
        'desc' => 'ออกแบบและพัฒนาเว็บแอปพลิเคชันยุคใหม่',
        'icon' => 'code',
    ],
    'Data Analytics' => [
        'desc' => 'วิเคราะห์และนำเสนอข้อมูลเพื่อการตัดสินใจ',
        'icon' => 'chart',
    ],
    'Artificial Intelligence' => [
        'desc' => 'พื้นฐาน AI และ Machine Learning เชิงประยุกต์',
        'icon' => 'spark',
    ],
    'Cybersecurity' => [
        'desc' => 'ป้องกันระบบเครือข่ายและความปลอดภัยไซเบอร์',
        'icon' => 'shield',
    ],
];

// ฟังก์ชันเล็ก ๆ สำหรับแสดงไอคอน SVG แบบเส้นเดียว (ขนาดกะทัดรัด คมชัดทุกหน้าจอ)
function renderCourseIcon(string $iconName): string
{
    switch ($iconName) {
        case 'code':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>';
        case 'chart':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 15l4-4 4 3 5-6"/></svg>';
        case 'spark':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16z"/></svg>';
        case 'shield':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>';
        default:
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- เพิ่ม ?v=filemtime เพื่อป้องกันเบราว์เซอร์จำไฟล์ CSS เก่า (Cache Busting) -->
    <link rel="stylesheet" href="style.css?v=<?php echo @filemtime(__DIR__ . '/style.css') ?: '2'; ?>">
</head>
<body>
    <!-- แสงบรรยากาศอ่อน ๆ ด้านหลัง (ตกแต่งด้วย CSS ล้วน ไม่รบกวนเนื้อหา) -->
    <div class="ambient-bg" aria-hidden="true"></div>

    <main class="wrapper">
        <div class="app-shell">
            <!-- ========== คอลัมน์ซ้าย: ข้อมูลกิจกรรม & เมนูหลักสูตร ========== -->
            <aside class="showcase-panel">
                <!-- ลวดลายวงคลื่นเรขาคณิตอ่อน ๆ ด้านหลัง -->
                <svg class="panel-geometry" width="390" height="390" viewBox="0 0 420 420" fill="none" aria-hidden="true">
                    <circle cx="360" cy="40" r="140" stroke="currentColor" stroke-width="1"/>
                    <circle cx="360" cy="40" r="220" stroke="currentColor" stroke-width="1"/>
                    <circle cx="360" cy="40" r="300" stroke="currentColor" stroke-width="1"/>
                </svg>

                <div class="showcase-inner">
                    <div class="showcase-top">
                        <span class="brand-mark">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="3"/>
                                <path d="M8 2v4M16 2v4M3 10h18"/>
                            </svg>
                            <span>IT25305</span>
                        </span>
                        <span class="brand-divider" aria-hidden="true"></span>
                        <span class="brand-week">สัปดาห์ที่ 6</span>
                    </div>

                    <header class="showcase-header">
                        <h1>ระบบลงทะเบียน<br>เข้าร่วมกิจกรรมอบรม</h1>
                        <p>กรอกข้อมูลผู้สมัครและเลือกหลักสูตร เพื่อตรวจสอบสิทธิ์และคำนวณค่าลงทะเบียนอย่างถูกต้อง</p>
                    </header>

                    <!-- รายการหลักสูตรและอัตราค่าอบรม (คลิกเลือกเพื่อกรอกลงในช่องหลักสูตรได้ทันที) -->
                    <section class="rate-section" aria-labelledby="rate-heading">
                        <div class="rate-heading-row">
                            <p class="rate-title" id="rate-heading">อัตราค่าลงทะเบียนต่อวัน</p>
                            <span class="rate-tip">คลิกเพื่อเลือก</span>
                        </div>
                        <div class="rate-grid">
                            <?php foreach ($courses as $courseName => $rate): ?>
                                <?php
                                    $meta = $courseMeta[$courseName] ?? ['desc' => 'หลักสูตรอบรมเชิงปฏิบัติการ', 'icon' => 'default'];
                                    $isSelected = ($course === $courseName);
                                ?>
                                <button
                                    type="button"
                                    class="rate-item<?php echo $isSelected ? ' is-selected' : ''; ?>"
                                    data-course-option="<?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                    aria-pressed="<?php echo $isSelected ? 'true' : 'false'; ?>"
                                >
                                    <span class="rate-icon">
                                        <?php echo renderCourseIcon($meta['icon']); ?>
                                    </span>
                                    <span class="rate-info">
                                        <span class="rate-name">
                                            <?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </span>
                                        <span class="rate-desc">
                                            <?php echo htmlspecialchars($meta['desc'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </span>
                                    </span>
                                    <span class="rate-price">
                                        <strong><?php echo number_format($rate); ?></strong>
                                        <small>บ./วัน</small>
                                    </span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <!-- คำแนะนำที่เป็นประโยชน์สำหรับผู้สมัคร -->
                    <ul class="showcase-notes">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                            <span>รหัสผู้สมัครใช้ตัวพิมพ์ใหญ่ TR ตามด้วยตัวเลข 3 หลัก เช่น TR001</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                            <span>เลือกหลักสูตรและระบุจำนวนวันอบรมได้ตั้งแต่ 1–3 วัน</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                            <span>หลังกดลงทะเบียน ระบบจะสรุปรายละเอียดและยอดค่าใช้จ่ายทันที</span>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- ========== คอลัมน์ขวา: ผลลัพธ์ (ถ้าผ่าน) & แบบฟอร์มลงทะเบียน ========== -->
            <div class="form-panel">
                <!-- กล่องสรุปผลลัพธ์สไตล์บัตรเข้างาน (แสดงด้านบนทันทีเมื่อข้อมูลผ่านการตรวจสอบ) -->
                <?php if ($result !== null): ?>
                    <section class="result-card" id="result-section" aria-live="polite">
                        <div class="result-header">
                            <span class="check-badge" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6L9 17l-5-5"/>
                                </svg>
                            </span>
                            <div class="result-heading-text">
                                <h2>ข้อมูลลงทะเบียนผ่านการตรวจสอบ</h2>
                                <p>ยืนยันรายละเอียดและยอดค่าลงทะเบียนเรียบร้อยแล้ว</p>
                            </div>
                        </div>

                        <div class="result-body">
                            <div class="result-row">
                                <span class="result-label">รหัสผู้สมัคร</span>
                                <span class="result-value value-id">
                                    <?php echo htmlspecialchars($result['applicant_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label">ชื่อ-นามสกุล</span>
                                <span class="result-value">
                                    <?php echo htmlspecialchars($result['full_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label">อีเมล</span>
                                <span class="result-value">
                                    <?php echo htmlspecialchars($result['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label">หลักสูตร</span>
                                <span class="result-value">
                                    <?php echo htmlspecialchars($result['course'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label">จำนวนวัน</span>
                                <span class="result-value">
                                    <?php echo $result['days']; ?> วัน
                                    <small>(<?php echo number_format($result['rate_per_day']); ?> บาท/วัน)</small>
                                </span>
                            </div>
                        </div>

                        <!-- เส้นแบ่งแบบปรุบัตรเข้างาน -->
                        <div class="ticket-divider" aria-hidden="true"></div>

                        <div class="result-footer">
                            <div class="result-total">
                                <span>ค่าลงทะเบียนทั้งหมด</span>
                                <strong><?php echo number_format($result['total_fee'], 2); ?> <small>บาท</small></strong>
                            </div>
                            <a href="index.php" class="btn-reset">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                                    <path d="M3 3v5h5"/>
                                </svg>
                                <span>ล้างข้อมูล / ลงทะเบียนใหม่</span>
                            </a>
                        </div>
                    </section>

                    <div class="section-separator">
                        <span>ข้อมูลที่ส่งในแบบฟอร์ม</span>
                    </div>
                <?php else: ?>
                    <div class="form-panel-header">
                        <h2>ข้อมูลผู้สมัคร</h2>
                        <p>กรอกรายละเอียดให้ครบถ้วนแล้วกดลงทะเบียนเพื่อคำนวณยอด</p>
                    </div>
                <?php endif; ?>

                <!-- แจ้งเตือนรวมเมื่อพบข้อผิดพลาด -->
                <?php if (count($errors) > 0): ?>
                    <div class="alert-error" role="alert">
                        <span class="alert-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4M12 16h.01"/>
                            </svg>
                        </span>
                        <div class="alert-content">
                            <strong>กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง</strong>
                            <span>พบข้อผิดพลาด <?php echo count($errors); ?> รายการ — ข้อมูลเดิมยังคงอยู่ในแบบฟอร์ม</span>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- ฟอร์มลงทะเบียน (ใช้ novalidate เพื่อทดสอบ Validation ฝั่ง PHP) -->
                <form action="" method="post" novalidate class="reg-form">
                    <div class="form-group">
                        <label for="applicant_id">
                            <span>รหัสผู้สมัคร</span>
                            <span class="hint">ขึ้นต้น TR + ตัวเลข 3 หลัก เช่น TR001</span>
                        </label>
                        <input type="text" id="applicant_id" name="applicant_id" placeholder="TR001"
                            value="<?php echo htmlspecialchars($applicantId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            class="<?php echo isset($errors['applicant_id']) ? 'is-invalid' : ''; ?>"
                            autocomplete="off">
                        <?php if (isset($errors['applicant_id'])): ?>
                            <p class="error-text">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                                <span><?php echo htmlspecialchars($errors['applicant_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="full_name">
                            <span>ชื่อ-นามสกุล</span>
                            <span class="hint" id="name-count-hint">ไม่เกิน 100 ตัวอักษร</span>
                        </label>
                        <input type="text" id="full_name" name="full_name" placeholder="สมชาย ใจดี"
                            value="<?php echo htmlspecialchars($fullName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            class="<?php echo isset($errors['full_name']) ? 'is-invalid' : ''; ?>"
                            autocomplete="name">
                        <?php if (isset($errors['full_name'])): ?>
                            <p class="error-text">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                                <span><?php echo htmlspecialchars($errors['full_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <span>อีเมล</span>
                        </label>
                        <input type="email" id="email" name="email" placeholder="somchai@example.com"
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            class="<?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                            autocomplete="email">
                        <?php if (isset($errors['email'])): ?>
                            <p class="error-text">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                                <span><?php echo htmlspecialchars($errors['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="course">
                                <span>หลักสูตรอบรม</span>
                            </label>
                            <div class="select-wrap">
                                <select id="course" name="course"
                                    class="<?php echo isset($errors['course']) ? 'is-invalid' : ''; ?>">
                                    <option value="">-- เลือกหลักสูตร --</option>
                                    <?php foreach ($courses as $courseName => $rate): ?>
                                        <option
                                            value="<?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                            <?php if ($course === $courseName) { echo 'selected'; } ?>
                                        >
                                            <?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            (<?php echo number_format($rate); ?> บาท/วัน)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </div>
                            <?php if (isset($errors['course'])): ?>
                                <p class="error-text">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                                    <span><?php echo htmlspecialchars($errors['course'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="days">
                                <span>จำนวนวันที่อบรม</span>
                                <span class="hint">1–3 วัน</span>
                            </label>
                            <input type="number" id="days" name="days" min="1" max="3" step="1" placeholder="1 - 3"
                                value="<?php echo htmlspecialchars($days, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                class="<?php echo isset($errors['days']) ? 'is-invalid' : ''; ?>">
                            <?php if (isset($errors['days'])): ?>
                                <p class="error-text">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                                    <span><?php echo htmlspecialchars($errors['days'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>ลงทะเบียน</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>
                </form>

                <!-- แถบเครื่องมือกรอกข้อมูลทดสอบอัตโนมัติ (เสริมเฉพาะ UI เพื่อความสะดวกในการสาธิตและตรวจงาน) -->
                <div class="test-helper" aria-label="เครื่องมือกรอกข้อมูลทดสอบอัตโนมัติ">
                    <div class="test-helper-header">
                        <span class="test-helper-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 3h6M10 3v6.5L5.2 18a2 2 0 0 0 1.7 3h10.2a2 2 0 0 0 1.7-3L14 9.5V3"/>
                                <path d="M7.5 15h9"/>
                            </svg>
                            <span>กรอกข้อมูลทดสอบอัตโนมัติ</span>
                        </span>
                        <span class="test-helper-status" id="test-status" aria-live="polite"></span>
                    </div>
                    <div class="test-helper-actions">
                        <button type="button" class="btn-fill btn-fill-valid" data-fill-case="valid" title="เติมข้อมูลที่ถูกต้องครบทุกช่อง">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                            <span>กรณีกรอกถูก</span>
                        </button>
                        <button type="button" class="btn-fill btn-fill-invalid" data-fill-case="invalid" title="เติมข้อมูลผิดหลายช่องเพื่อดูการแจ้งเตือน">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                            <span>กรณีกรอกผิด</span>
                        </button>
                        <button type="button" class="btn-fill btn-fill-escape" data-fill-case="escape" title="เติมแท็ก HTML ในช่องชื่อเพื่อทดสอบ htmlspecialchars()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            <span>ทดสอบ Escaping</span>
                        </button>
                        <button type="button" class="btn-fill btn-fill-clear" data-fill-case="clear" title="ล้างข้อความในทุกช่องของฟอร์ม">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
                            <span>ล้างช่อง</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ส่วนท้ายระบุผู้พัฒนา -->
        <footer class="site-footer">
            <span>พัฒนาโดย <strong>พีรพัฒน์ ธงศรี</strong> (66040233120)</span>
            <span class="footer-dot" aria-hidden="true">•</span>
            <span>รายวิชา IT25305 การเขียนโปรแกรมบนเว็บ</span>
        </footer>
    </main>

    <!-- สคริปต์เสริมเฉพาะ UI (ไม่มีผลต่อ Validation หรือการคำนวณฝั่ง PHP) -->
    <script>
        (function () {
            // 1. คลิกการ์ดหลักสูตรด้านซ้ายเพื่อเลือกค่าลงในช่อง <select>
            const courseSelect = document.getElementById('course');
            const rateButtons = document.querySelectorAll('.rate-item[data-course-option]');

            function syncCourseHighlight() {
                if (!courseSelect) return;
                const current = courseSelect.value;
                rateButtons.forEach(function (btn) {
                    const active = btn.getAttribute('data-course-option') === current;
                    btn.classList.toggle('is-selected', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            }

            rateButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!courseSelect) return;
                    courseSelect.value = btn.getAttribute('data-course-option') || '';
                    syncCourseHighlight();
                    courseSelect.focus();
                });
            });

            if (courseSelect) {
                courseSelect.addEventListener('change', syncCourseHighlight);
            }

            // 2. แสดงจำนวนตัวอักษรแบบเรียลไทม์ (ไม่บล็อกการส่ง เพื่อให้ทดสอบ PHP ได้ตามเดิม)
            const nameInput = document.getElementById('full_name');
            const nameHint = document.getElementById('name-count-hint');

            function updateNameCount() {
                if (!nameInput || !nameHint) return;
                const len = Array.from(nameInput.value.trim()).length;
                if (len === 0) {
                    nameHint.textContent = 'ไม่เกิน 100 ตัวอักษร';
                    nameHint.classList.remove('is-over');
                } else {
                    nameHint.textContent = len + ' / 100 ตัวอักษร';
                    nameHint.classList.toggle('is-over', len > 100);
                }
            }

            if (nameInput) {
                nameInput.addEventListener('input', updateNameCount);
                updateNameCount();
            }

            // 3. ปุ่มกรอกข้อมูลทดสอบอัตโนมัติ (เติมค่าในฟอร์มเท่านั้น ผู้ใช้กดส่งเพื่อตรวจฝั่ง PHP เอง)
            const testCases = {
                valid: {
                    applicant_id: 'TR001',
                    full_name: 'สุรพล สมบัติเจริญ',
                    email: 'suraphol1990@gmail.com',
                    course: 'Web Development',
                    days: '2',
                    message: 'เติมข้อมูลที่ถูกต้องแล้ว กด “ลงทะเบียน” ได้เลย'
                },
                invalid: {
                    applicant_id: 'TR1',
                    full_name: '',
                    email: 'mana@',
                    course: 'Artificial Intelligence',
                    days: '4',
                    message: 'เติมข้อมูลผิด 4 จุดแล้ว กด “ลงทะเบียน” เพื่อดูแจ้งเตือน'
                },
                escape: {
                    applicant_id: 'TR001',
                    full_name: '\u003Cb\u003EMana\u003C/b\u003E',
                    email: 'mana@example.com',
                    course: 'Cybersecurity',
                    days: '3',
                    message: 'เติมแท็ก HTML ในชื่อแล้ว กด “ลงทะเบียน” เพื่อทดสอบ'
                },
                clear: {
                    applicant_id: '',
                    full_name: '',
                    email: '',
                    course: '',
                    days: '',
                    message: 'ล้างค่าในแบบฟอร์มเรียบร้อยแล้ว'
                }
            };

            const testStatus = document.getElementById('test-status');
            const fillButtons = document.querySelectorAll('.btn-fill[data-fill-case]');

            fillButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const key = btn.getAttribute('data-fill-case');
                    const preset = testCases[key];
                    if (!preset) return;

                    const idEl = document.getElementById('applicant_id');
                    const nameEl = document.getElementById('full_name');
                    const emailEl = document.getElementById('email');
                    const daysEl = document.getElementById('days');

                    if (idEl) idEl.value = preset.applicant_id;
                    if (nameEl) nameEl.value = preset.full_name;
                    if (emailEl) emailEl.value = preset.email;
                    if (courseSelect) courseSelect.value = preset.course;
                    if (daysEl) daysEl.value = preset.days;

                    syncCourseHighlight();
                    updateNameCount();

                    if (testStatus) {
                        testStatus.textContent = preset.message;
                    }
                });
            });

            // 4. เลื่อนสายตาไปยังบัตรยืนยันบนหน้าจอขนาดเล็กหลังส่งฟอร์มผ่าน
            const resultSection = document.getElementById('result-section');
            if (resultSection && window.innerWidth <= 920) {
                resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        })();
    </script>
</body>
</html>