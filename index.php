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
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <!-- ส่วนหัว (Banner) -->
            <header class="card-banner">
                <span class="course-tag">IT25305 • สัปดาห์ที่ 6</span>
                <h1>ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม</h1>
                <p>กรอกข้อมูลผู้สมัครและเลือกหลักสูตรเพื่อตรวจสอบสิทธิ์และคำนวณค่าลงทะเบียน</p>
            </header>

            <div class="card-body">
                <!-- แถบแสดงอัตราค่าอบรม -->
                <div class="rate-section">
                    <p class="rate-title">อัตราค่าลงทะเบียนต่อวัน</p>
                    <div class="rate-grid">
                        <?php foreach ($courses as $courseName => $rate): ?>
                            <div class="rate-item">
                                <span class="rate-name">
                                    <?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                                <span class="rate-price"><?php echo number_format($rate); ?> บ./วัน</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- แจ้งเตือนรวมเมื่อพบข้อผิดพลาด -->
                <?php if (count($errors) > 0): ?>
                    <div class="alert-error">
                        <strong>กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง</strong>
                        <span>พบข้อผิดพลาด <?php echo count($errors); ?> รายการ — ข้อมูลเดิมยังคงอยู่ในแบบฟอร์ม</span>
                    </div>
                <?php endif; ?>

                <!-- ฟอร์มลงทะเบียน (ใช้ novalidate เพื่อทดสอบ Validation ฝั่ง PHP) -->
                <form action="" method="post" novalidate class="reg-form">
                    <div class="form-group">
                        <label for="applicant_id">
                            รหัสผู้สมัคร <span class="hint">(TR ตามด้วยตัวเลข 3 หลัก เช่น TR001)</span>
                        </label>
                        <input type="text" id="applicant_id" name="applicant_id" placeholder="TR001"
                            value="<?php echo htmlspecialchars($applicantId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            class="<?php echo isset($errors['applicant_id']) ? 'is-invalid' : ''; ?>">
                        <?php if (isset($errors['applicant_id'])): ?>
                            <p class="error-text">
                                <?php echo htmlspecialchars($errors['applicant_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="full_name">
                            ชื่อ-นามสกุล <span class="hint">(ไม่เกิน 100 ตัวอักษร)</span>
                        </label>
                        <input type="text" id="full_name" name="full_name" placeholder="สมชาย ใจดี"
                            value="<?php echo htmlspecialchars($fullName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            class="<?php echo isset($errors['full_name']) ? 'is-invalid' : ''; ?>">
                        <?php if (isset($errors['full_name'])): ?>
                            <p class="error-text">
                                <?php echo htmlspecialchars($errors['full_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="email">อีเมล</label>
                        <input type="email" id="email" name="email" placeholder="somchai@example.com"
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            class="<?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>">
                        <?php if (isset($errors['email'])): ?>
                            <p class="error-text">
                                <?php echo htmlspecialchars($errors['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="course">หลักสูตรอบรม</label>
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
                            <?php if (isset($errors['course'])): ?>
                                <p class="error-text">
                                    <?php echo htmlspecialchars($errors['course'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="days">
                                จำนวนวันที่อบรม <span class="hint">(1-3 วัน)</span>
                            </label>
                            <input type="number" id="days" name="days" min="1" max="3" step="1" placeholder="1 - 3"
                                value="<?php echo htmlspecialchars($days, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                class="<?php echo isset($errors['days']) ? 'is-invalid' : ''; ?>">
                            <?php if (isset($errors['days'])): ?>
                                <p class="error-text">
                                    <?php echo htmlspecialchars($errors['days'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">ลงทะเบียน</button>
                </form>

                <!-- กล่องสรุปผลลัพธ์ -->
                <?php if ($result !== null): ?>
                  <section class="result-card">
                    <div class="result-header">
                      <span class="check-badge">✓</span>
                      <h2>ข้อมูลลงทะเบียนผ่านการตรวจสอบ</h2>
                    </div>
                    <div class="result-row">
                      <span class="result-label">รหัสผู้สมัคร</span>
                      <span class="result-value">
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
                    <div class="result-total">
                      <span>ค่าลงทะเบียนทั้งหมด</span>
                      <strong><?php echo number_format($result['total_fee'], 2); ?> บาท</strong>
                    </div>
                    <a href="index.php" class="btn-reset">ล้างข้อมูล / ลงทะเบียนใหม่</a>
                  </section>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>