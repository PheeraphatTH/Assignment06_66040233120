<?php
header('Content-Type: text/html; charset=UTF-8');

// =========================================================================
// ระบบเลือกภาษา (TH / EN / ZH)
// =========================================================================
$allowedLangs = ['th', 'en', 'zh'];
$lang = $_GET['lang'] ?? 'th';
if (!is_string($lang) || !in_array($lang, $allowedLangs, true)) {
    $lang = 'th';
}

$translations = [
    'th' => [
        'page_title'       => 'ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม',
        'brand_week'       => 'สัปดาห์ที่ 6',
        'hero_title_1'     => 'ระบบลงทะเบียน',
        'hero_title_2'     => 'เข้าร่วมกิจกรรมอบรม',
        'hero_desc'        => 'กรอกข้อมูลผู้สมัครและเลือกหลักสูตร เพื่อตรวจสอบสิทธิ์และคำนวณค่าลงทะเบียนอย่างถูกต้อง',
        'rate_title'       => 'อัตราค่าลงทะเบียนต่อวัน',
        'rate_tip'         => 'คลิกเพื่อเลือก',
        'per_day_short'    => 'บ./วัน',
        'per_day_full'     => 'บาท/วัน',
        'currency'         => 'บาท',
        'day_unit'         => 'วัน',
        'note_1'           => 'รหัสผู้สมัครใช้ตัวพิมพ์ใหญ่ TR ตามด้วยตัวเลข 3 หลัก เช่น TR001',
        'note_2'           => 'เลือกหลักสูตรและระบุจำนวนวันอบรมได้ตั้งแต่ 1–3 วัน',
        'note_3'           => 'หลังกดลงทะเบียน ระบบจะสรุปรายละเอียดและยอดค่าใช้จ่ายทันที',
        'form_heading'     => 'ข้อมูลผู้สมัคร',
        'form_subheading'  => 'กรอกรายละเอียดให้ครบถ้วนแล้วกดลงทะเบียนเพื่อคำนวณยอด',
        'result_heading'   => 'ข้อมูลลงทะเบียนผ่านการตรวจสอบ',
        'result_sub'       => 'ยืนยันรายละเอียดและยอดค่าลงทะเบียนเรียบร้อยแล้ว',
        'result_total'     => 'ค่าลงทะเบียนทั้งหมด',
        'btn_print'        => 'พิมพ์ / บันทึกบัตร',
        'btn_copy'         => 'คัดลอกสรุป',
        'copied_msg'       => 'คัดลอกแล้ว!',
        'copy_header'      => 'สรุปการลงทะเบียนอบรม',
        'btn_reset'        => 'ล้างข้อมูล / ลงทะเบียนใหม่',
        'sent_separator'   => 'ข้อมูลที่ส่งในแบบฟอร์ม',
        'alert_title'      => 'กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง',
        'alert_prefix'     => 'พบข้อผิดพลาด ',
        'alert_suffix'     => ' รายการ — ข้อมูลเดิมยังคงอยู่ในแบบฟอร์ม',
        'lbl_id'           => 'รหัสผู้สมัคร',
        'hint_id'          => 'ขึ้นต้น TR + ตัวเลข 3 หลัก เช่น TR001',
        'lbl_name'         => 'ชื่อ-นามสกุล',
        'hint_name'        => 'ไม่เกิน 100 ตัวอักษร',
        'hint_name_unit'   => 'ตัวอักษร',
        'ph_name'          => 'สมชาย ใจดี',
        'lbl_email'        => 'อีเมล',
        'lbl_course'       => 'หลักสูตรอบรม',
        'opt_select'       => '-- เลือกหลักสูตร --',
        'lbl_days'         => 'จำนวนวันที่อบรม',
        'hint_days'        => '1–3 วัน',
        'preview_label'    => 'ยอดประมาณการ',
        'preview_empty'    => 'เลือกหลักสูตรและจำนวนวัน (1–3 วัน) เพื่อดูยอดประมาณการ',
        'btn_submit'       => 'ลงทะเบียน',
        'err_id_empty'     => 'กรุณากรอกรหัสผู้สมัคร',
        'err_id_fmt'       => 'รหัสผู้สมัครต้องขึ้นต้นด้วย TR ตามด้วยตัวเลข 3 หลัก',
        'err_name_empty'   => 'กรุณากรอกชื่อ-นามสกุล',
        'err_name_len'     => 'ชื่อ-นามสกุลต้องไม่เกิน 100 ตัวอักษร',
        'err_email_empty'  => 'กรุณากรอกอีเมล',
        'err_email_fmt'    => 'รูปแบบอีเมลไม่ถูกต้อง',
        'err_course_empty' => 'กรุณาเลือกหลักสูตรอบรม',
        'err_course_inv'   => 'หลักสูตรที่เลือกไม่อยู่ในรายการที่กำหนด',
        'err_days_empty'   => 'กรุณากรอกจำนวนวันที่อบรม',
        'err_days_int'     => 'จำนวนวันต้องเป็นจำนวนเต็ม 1-3 วัน',
        'err_days_range'   => 'จำนวนวันต้องอยู่ระหว่าง 1-3 วัน',
        'test_title'       => 'กรอกข้อมูลทดสอบอัตโนมัติ',
        'btn_valid'        => 'กรณีกรอกถูก',
        'btn_invalid'      => 'กรณีกรอกผิด',
        'btn_escape'       => 'ทดสอบ Escaping',
        'btn_clear'        => 'ล้างช่อง',
        'msg_valid'        => 'เติมข้อมูลที่ถูกต้องแล้ว กด “ลงทะเบียน” ได้เลย',
        'msg_invalid'      => 'เติมข้อมูลผิด 4 จุดแล้ว กด “ลงทะเบียน” เพื่อดูแจ้งเตือน',
        'msg_escape'       => 'เติมแท็ก HTML ในชื่อแล้ว กด “ลงทะเบียน” เพื่อทดสอบ',
        'msg_clear'        => 'ล้างค่าในแบบฟอร์มเรียบร้อยแล้ว',
        'footer_dev'       => 'พัฒนาโดย',
        'footer_name'      => 'พีรพัฒน์ ธงศรี',
        'footer_course'    => 'รายวิชา IT25305 การเขียนโปรแกรมบนเว็บ',
        'course_desc'      => [
            'Web Development'         => 'ออกแบบและพัฒนาเว็บแอปพลิเคชันยุคใหม่',
            'Data Analytics'          => 'วิเคราะห์และนำเสนอข้อมูลเพื่อการตัดสินใจ',
            'Artificial Intelligence' => 'พื้นฐาน AI และ Machine Learning เชิงประยุกต์',
            'Cybersecurity'           => 'ป้องกันระบบเครือข่ายและความปลอดภัยไซเบอร์',
        ],
    ],
    'en' => [
        'page_title'       => 'Training Registration System',
        'brand_week'       => 'Week 6',
        'hero_title_1'     => 'Training',
        'hero_title_2'     => 'Registration System',
        'hero_desc'        => 'Enter applicant details and choose a course to verify eligibility and calculate the total fee accurately.',
        'rate_title'       => 'Daily Registration Rate',
        'rate_tip'         => 'Click to select',
        'per_day_short'    => 'THB/day',
        'per_day_full'     => 'THB/day',
        'currency'         => 'THB',
        'day_unit'         => 'day(s)',
        'note_1'           => 'Applicant ID must start with uppercase TR followed by 3 digits, e.g. TR001',
        'note_2'           => 'Select a course and choose between 1–3 training days',
        'note_3'           => 'After submitting, your summary and total fee appear immediately',
        'form_heading'     => 'Applicant Details',
        'form_subheading'  => 'Fill in all required fields and submit to calculate your fee',
        'result_heading'   => 'Registration Verified',
        'result_sub'       => 'Your details and total registration fee have been confirmed',
        'result_total'     => 'Total Registration Fee',
        'btn_print'        => 'Print / Save Ticket',
        'btn_copy'         => 'Copy Summary',
        'copied_msg'       => 'Copied!',
        'copy_header'      => 'Training Registration Summary',
        'btn_reset'        => 'Clear / Register Again',
        'sent_separator'   => 'Submitted Form Data',
        'alert_title'      => 'Please fix the invalid fields',
        'alert_prefix'     => 'Found ',
        'alert_suffix'     => ' error(s) — your previous inputs are preserved',
        'lbl_id'           => 'Applicant ID',
        'hint_id'          => 'TR + 3 digits, e.g. TR001',
        'lbl_name'         => 'Full Name',
        'hint_name'        => 'Max 100 characters',
        'hint_name_unit'   => 'chars',
        'ph_name'          => 'John Doe',
        'lbl_email'        => 'Email',
        'lbl_course'       => 'Training Course',
        'opt_select'       => '-- Select a course --',
        'lbl_days'         => 'Number of Days',
        'hint_days'        => '1–3 days',
        'preview_label'    => 'Estimated Total',
        'preview_empty'    => 'Select a course and 1–3 days to preview estimated fee',
        'btn_submit'       => 'Register',
        'err_id_empty'     => 'Please enter applicant ID',
        'err_id_fmt'       => 'Applicant ID must start with TR followed by 3 digits',
        'err_name_empty'   => 'Please enter full name',
        'err_name_len'     => 'Full name must not exceed 100 characters',
        'err_email_empty'  => 'Please enter email address',
        'err_email_fmt'    => 'Invalid email format',
        'err_course_empty' => 'Please select a training course',
        'err_course_inv'   => 'Selected course is not in the allowed list',
        'err_days_empty'   => 'Please enter number of days',
        'err_days_int'     => 'Days must be an integer between 1–3',
        'err_days_range'   => 'Days must be between 1 and 3',
        'test_title'       => 'Auto-fill Test Cases',
        'btn_valid'        => 'Valid Case',
        'btn_invalid'      => 'Invalid Case',
        'btn_escape'       => 'Test Escaping',
        'btn_clear'        => 'Clear',
        'msg_valid'        => 'Valid data filled. Click "Register" to test.',
        'msg_invalid'      => '4 invalid fields filled. Click "Register" to see errors.',
        'msg_escape'       => 'HTML tag filled in name. Click "Register" to test escaping.',
        'msg_clear'        => 'All form fields have been cleared.',
        'footer_dev'       => 'Developed by',
        'footer_name'      => 'Peeraphat Thongsri',
        'footer_course'    => 'IT25305 Web Programming',
        'course_desc'      => [
            'Web Development'         => 'Design and build modern web applications',
            'Data Analytics'          => 'Analyze and visualize data for decision-making',
            'Artificial Intelligence' => 'Applied AI and Machine Learning fundamentals',
            'Cybersecurity'           => 'Network defense and cybersecurity essentials',
        ],
    ],
    'zh' => [
        'page_title'       => '培训活动报名系统',
        'brand_week'       => '第 6 周',
        'hero_title_1'     => '培训活动',
        'hero_title_2'     => '报名系统',
        'hero_desc'        => '填写申请人信息并选择课程，以验证资格并准确计算报名费用。',
        'rate_title'       => '每日报名费用',
        'rate_tip'         => '点击选择',
        'per_day_short'    => '泰铢/天',
        'per_day_full'     => '泰铢/天',
        'currency'         => '泰铢',
        'day_unit'         => '天',
        'note_1'           => '申请人编号需以大写 TR 开头并跟 3 位数字，例如 TR001',
        'note_2'           => '可选择课程并填写 1–3 天培训时长',
        'note_3'           => '提交后系统将立即显示报名详情与总费用',
        'form_heading'     => '申请人信息',
        'form_subheading'  => '请完整填写信息并提交以计算费用',
        'result_heading'   => '报名信息验证通过',
        'result_sub'       => '已确认您的报名详情与总费用',
        'result_total'     => '总报名费用',
        'btn_print'        => '打印 / 保存凭证',
        'btn_copy'         => '复制摘要',
        'copied_msg'       => '已复制！',
        'copy_header'      => '培训报名摘要',
        'btn_reset'        => '清除 / 重新报名',
        'sent_separator'   => '已提交的表单信息',
        'alert_title'      => '请修正以下错误信息',
        'alert_prefix'     => '发现 ',
        'alert_suffix'     => ' 项错误 — 已保留原输入内容',
        'lbl_id'           => '申请人编号',
        'hint_id'          => 'TR + 3 位数字，如 TR001',
        'lbl_name'         => '姓名',
        'hint_name'        => '不超过 100 个字符',
        'hint_name_unit'   => '字符',
        'ph_name'          => '张伟',
        'lbl_email'        => '电子邮箱',
        'lbl_course'       => '培训课程',
        'opt_select'       => '-- 请选择课程 --',
        'lbl_days'         => '培训天数',
        'hint_days'        => '1–3 天',
        'preview_label'    => '预估总费用',
        'preview_empty'    => '请选择课程并填写 1–3 天以预览费用',
        'btn_submit'       => '立即报名',
        'err_id_empty'     => '请输入申请人编号',
        'err_id_fmt'       => '申请人编号必须以 TR 开头并跟 3 位数字',
        'err_name_empty'   => '请输入姓名',
        'err_name_len'     => '姓名不能超过 100 个字符',
        'err_email_empty'  => '请输入电子邮箱',
        'err_email_fmt'    => '电子邮箱格式不正确',
        'err_course_empty' => '请选择培训课程',
        'err_course_inv'   => '所选课程不在允许的列表中',
        'err_days_empty'   => '请输入培训天数',
        'err_days_int'     => '培训天数必须为 1-3 的整数',
        'err_days_range'   => '培训天数必须在 1 到 3 之间',
        'test_title'       => '自动填充测试数据',
        'btn_valid'        => '正确案例',
        'btn_invalid'      => '错误案例',
        'btn_escape'       => '测试转义',
        'btn_clear'        => '清空',
        'msg_valid'        => '已填充正确数据，点击“立即报名”进行测试。',
        'msg_invalid'      => '已填充 4 项错误数据，点击“立即报名”查看提示。',
        'msg_escape'       => '已在姓名中填入 HTML 标签，点击“立即报名”测试。',
        'msg_clear'        => '已清空所有表单内容。',
        'footer_dev'       => '开发者',
        'footer_name'      => 'Peeraphat Thongsri (พีรพัฒน์ ธงศรี)',
        'footer_course'    => 'IT25305 网页编程课程',
        'course_desc'      => [
            'Web Development'         => '设计与开发现代 Web 应用程序',
            'Data Analytics'          => '数据分析与可视化以辅助决策',
            'Artificial Intelligence' => '人工智能与机器学习应用基础',
            'Cybersecurity'           => '网络防御与信息安全基础',
        ],
    ],
];

$t = $translations[$lang];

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
        $errors['applicant_id'] = $t['err_id_empty'];
    } elseif (preg_match('/\ATR[0-9]{3}\z/', $applicantId) !== 1) {
        $errors['applicant_id'] = $t['err_id_fmt'];
    }

    if ($fullName === '') {
        $errors['full_name'] = $t['err_name_empty'];
    } elseif (mb_strlen($fullName, 'UTF-8') > 100) {
        $errors['full_name'] = $t['err_name_len'];
    }

    if ($email === '') {
        $errors['email'] = $t['err_email_empty'];
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = $t['err_email_fmt'];
    }

    if ($course === '') {
        $errors['course'] = $t['err_course_empty'];
    } elseif (!in_array($course, $allowedCourses, true)) {
        $errors['course'] = $t['err_course_inv'];
    }

    if ($days === '') {
        $errors['days'] = $t['err_days_empty'];
    } elseif (preg_match('/\A[0-9]+\z/', $days) !== 1) {
        $errors['days'] = $t['err_days_int'];
    } elseif ((int)$days < 1 || (int)$days > 3) {
        $errors['days'] = $t['err_days_range'];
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

// ข้อมูลไอคอนของแต่ละหลักสูตร
$courseIcons = [
    'Web Development'         => 'code',
    'Data Analytics'          => 'chart',
    'Artificial Intelligence' => 'spark',
    'Cybersecurity'           => 'shield',
];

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
<html lang="<?php echo htmlspecialchars($lang, ENT_QUOTES, 'UTF-8'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($t['page_title'], ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;500;600;700&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo @filemtime(__DIR__ . '/style.css') ?: '2'; ?>">
</head>
<body>
    <div class="ambient-bg" aria-hidden="true"></div>

    <main class="wrapper">
        <div class="app-shell">
            <!-- ========== คอลัมน์ซ้าย ========== -->
            <aside class="showcase-panel">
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
                        <span class="brand-week"><?php echo htmlspecialchars($t['brand_week'], ENT_QUOTES, 'UTF-8'); ?></span>

                        <!-- ปุ่มสลับภาษา TH / EN / 中文 -->
                        <nav class="lang-switch" aria-label="Language switcher">
                            <a href="?lang=th" class="<?php echo $lang === 'th' ? 'is-active' : ''; ?>">TH</a>
                            <a href="?lang=en" class="<?php echo $lang === 'en' ? 'is-active' : ''; ?>">EN</a>
                            <a href="?lang=zh" class="<?php echo $lang === 'zh' ? 'is-active' : ''; ?>">中文</a>
                        </nav>
                    </div>

                    <header class="showcase-header">
                        <h1>
                            <?php echo htmlspecialchars($t['hero_title_1'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <?php echo htmlspecialchars($t['hero_title_2'], ENT_QUOTES, 'UTF-8'); ?>
                        </h1>
                        <p><?php echo htmlspecialchars($t['hero_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </header>

                    <section class="rate-section" aria-labelledby="rate-heading">
                        <div class="rate-heading-row">
                            <p class="rate-title" id="rate-heading"><?php echo htmlspecialchars($t['rate_title'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <span class="rate-tip"><?php echo htmlspecialchars($t['rate_tip'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="rate-grid">
                            <?php foreach ($courses as $courseName => $rate): ?>
                                <?php
                                    $iconName = $courseIcons[$courseName] ?? 'default';
                                    $descText = $t['course_desc'][$courseName] ?? '';
                                    $isSelected = ($course === $courseName);
                                ?>
                                <button
                                    type="button"
                                    class="rate-item<?php echo $isSelected ? ' is-selected' : ''; ?>"
                                    data-course-option="<?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                    aria-pressed="<?php echo $isSelected ? 'true' : 'false'; ?>"
                                >
                                    <span class="rate-icon">
                                        <?php echo renderCourseIcon($iconName); ?>
                                    </span>
                                    <span class="rate-info">
                                        <span class="rate-name">
                                            <?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </span>
                                        <span class="rate-desc">
                                            <?php echo htmlspecialchars($descText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </span>
                                    </span>
                                    <span class="rate-price">
                                        <strong><?php echo number_format($rate); ?></strong>
                                        <small><?php echo htmlspecialchars($t['per_day_short'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    </span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <ul class="showcase-notes">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                            <span><?php echo htmlspecialchars($t['note_1'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                            <span><?php echo htmlspecialchars($t['note_2'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                            <span><?php echo htmlspecialchars($t['note_3'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- ========== คอลัมน์ขวา ========== -->
            <div class="form-panel">
                <?php if ($result !== null): ?>
                    <section class="result-card" id="result-section" aria-live="polite">
                        <div class="result-header">
                            <span class="check-badge" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6L9 17l-5-5"/>
                                </svg>
                            </span>
                            <div class="result-heading-text">
                                <h2><?php echo htmlspecialchars($t['result_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                <p><?php echo htmlspecialchars($t['result_sub'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </div>

                        <div class="result-body">
                            <div class="result-row">
                                <span class="result-label"><?php echo htmlspecialchars($t['lbl_id'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="result-value value-id">
                                    <?php echo htmlspecialchars($result['applicant_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label"><?php echo htmlspecialchars($t['lbl_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="result-value">
                                    <?php echo htmlspecialchars($result['full_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label"><?php echo htmlspecialchars($t['lbl_email'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="result-value">
                                    <?php echo htmlspecialchars($result['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label"><?php echo htmlspecialchars($t['lbl_course'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="result-value">
                                    <?php echo htmlspecialchars($result['course'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                            <div class="result-row">
                                <span class="result-label"><?php echo htmlspecialchars($t['lbl_days'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="result-value">
                                    <?php echo $result['days']; ?> <?php echo htmlspecialchars($t['day_unit'], ENT_QUOTES, 'UTF-8'); ?>
                                    <small>(<?php echo number_format($result['rate_per_day']); ?> <?php echo htmlspecialchars($t['per_day_full'], ENT_QUOTES, 'UTF-8'); ?>)</small>
                                </span>
                            </div>
                        </div>

                        <div class="ticket-divider" aria-hidden="true"></div>

                        <div class="result-footer">
                            <div class="result-total">
                                <span><?php echo htmlspecialchars($t['result_total'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <strong><?php echo number_format($result['total_fee'], 2); ?> <small><?php echo htmlspecialchars($t['currency'], ENT_QUOTES, 'UTF-8'); ?></small></strong>
                            </div>
                            <div class="result-actions">
                                <button type="button" class="btn-ticket-action" id="btn-print-ticket">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="6 9 6 2 18 2 18 9"/>
                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                        <rect x="6" y="14" width="12" height="8"/>
                                    </svg>
                                    <span><?php echo htmlspecialchars($t['btn_print'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </button>
                                <button type="button" class="btn-ticket-action" id="btn-copy-summary">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="9" y="9" width="13" height="13" rx="2"/>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                    </svg>
                                    <span id="copy-btn-label"><?php echo htmlspecialchars($t['btn_copy'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </button>
                                <a href="index.php?lang=<?php echo htmlspecialchars($lang, ENT_QUOTES, 'UTF-8'); ?>" class="btn-reset">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                                        <path d="M3 3v5h5"/>
                                    </svg>
                                    <span><?php echo htmlspecialchars($t['btn_reset'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </a>
                            </div>
                        </div>
                    </section>

                    <div class="section-separator">
                        <span><?php echo htmlspecialchars($t['sent_separator'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                <?php else: ?>
                    <div class="form-panel-header">
                        <h2><?php echo htmlspecialchars($t['form_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p><?php echo htmlspecialchars($t['form_subheading'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

                <?php if (count($errors) > 0): ?>
                    <div class="alert-error" role="alert">
                        <span class="alert-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4M12 16h.01"/>
                            </svg>
                        </span>
                        <div class="alert-content">
                            <strong><?php echo htmlspecialchars($t['alert_title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span><?php echo htmlspecialchars($t['alert_prefix'], ENT_QUOTES, 'UTF-8') . count($errors) . htmlspecialchars($t['alert_suffix'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="?lang=<?php echo htmlspecialchars($lang, ENT_QUOTES, 'UTF-8'); ?>" method="post" novalidate class="reg-form">
                    <div class="form-group">
                        <label for="applicant_id">
                            <span><?php echo htmlspecialchars($t['lbl_id'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="hint"><?php echo htmlspecialchars($t['hint_id'], ENT_QUOTES, 'UTF-8'); ?></span>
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
                            <span><?php echo htmlspecialchars($t['lbl_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="hint" id="name-count-hint"><?php echo htmlspecialchars($t['hint_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </label>
                        <input type="text" id="full_name" name="full_name" placeholder="<?php echo htmlspecialchars($t['ph_name'], ENT_QUOTES, 'UTF-8'); ?>"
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
                            <span><?php echo htmlspecialchars($t['lbl_email'], ENT_QUOTES, 'UTF-8'); ?></span>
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
                                <span><?php echo htmlspecialchars($t['lbl_course'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </label>
                            <div class="select-wrap">
                                <select id="course" name="course"
                                    class="<?php echo isset($errors['course']) ? 'is-invalid' : ''; ?>">
                                    <option value=""><?php echo htmlspecialchars($t['opt_select'], ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php foreach ($courses as $courseName => $rate): ?>
                                        <option
                                            value="<?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                            <?php if ($course === $courseName) { echo 'selected'; } ?>
                                        >
                                            <?php echo htmlspecialchars($courseName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            (<?php echo number_format($rate); ?> <?php echo htmlspecialchars($t['per_day_full'], ENT_QUOTES, 'UTF-8'); ?>)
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
                                <span><?php echo htmlspecialchars($t['lbl_days'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="hint"><?php echo htmlspecialchars($t['hint_days'], ENT_QUOTES, 'UTF-8'); ?></span>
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

                    <!-- กล่องแสดงยอดประมาณการแบบเรียลไทม์ (เสริมเฉพาะ UI — ยอดจริงคำนวณฝั่ง PHP) -->
                    <div class="fee-preview" id="fee-preview" aria-live="polite">
                        <span class="fee-preview-label" id="fee-preview-text">
                            <?php echo htmlspecialchars($t['preview_empty'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <strong class="fee-preview-amount" id="fee-preview-amount"></strong>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span><?php echo htmlspecialchars($t['btn_submit'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>
                </form>

                <div class="test-helper" aria-label="<?php echo htmlspecialchars($t['test_title'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="test-helper-header">
                        <span class="test-helper-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 3h6M10 3v6.5L5.2 18a2 2 0 0 0 1.7 3h10.2a2 2 0 0 0 1.7-3L14 9.5V3"/>
                                <path d="M7.5 15h9"/>
                            </svg>
                            <span><?php echo htmlspecialchars($t['test_title'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </span>
                        <span class="test-helper-status" id="test-status" aria-live="polite"></span>
                    </div>
                    <div class="test-helper-actions">
                        <button type="button" class="btn-fill btn-fill-valid" data-fill-case="valid">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                            <span><?php echo htmlspecialchars($t['btn_valid'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </button>
                        <button type="button" class="btn-fill btn-fill-invalid" data-fill-case="invalid">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                            <span><?php echo htmlspecialchars($t['btn_invalid'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </button>
                        <button type="button" class="btn-fill btn-fill-escape" data-fill-case="escape">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            <span><?php echo htmlspecialchars($t['btn_escape'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </button>
                        <button type="button" class="btn-fill btn-fill-clear" data-fill-case="clear">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
                            <span><?php echo htmlspecialchars($t['btn_clear'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <footer class="site-footer">
            <span><?php echo htmlspecialchars($t['footer_dev'], ENT_QUOTES, 'UTF-8'); ?> <strong><?php echo htmlspecialchars($t['footer_name'], ENT_QUOTES, 'UTF-8'); ?></strong> (66040233120)</span>
            <span class="footer-dot" aria-hidden="true">•</span>
            <span><?php echo htmlspecialchars($t['footer_course'], ENT_QUOTES, 'UTF-8'); ?></span>
        </footer>
    </main>

    <script>
        (function () {
            const courseRates = <?php echo json_encode($courses, JSON_UNESCAPED_UNICODE); ?>;
            const i18n = <?php echo json_encode([
                'hintName'     => $t['hint_name'],
                'hintNameUnit' => $t['hint_name_unit'],
                'msgValid'     => $t['msg_valid'],
                'msgInvalid'   => $t['msg_invalid'],
                'msgEscape'    => $t['msg_escape'],
                'msgClear'     => $t['msg_clear'],
                'previewLabel' => $t['preview_label'],
                'previewEmpty' => $t['preview_empty'],
                'currency'     => $t['currency'],
                'dayUnit'      => $t['day_unit'],
                'btnCopy'      => $t['btn_copy'],
                'copiedMsg'    => $t['copied_msg'],
                'copyHeader'   => $t['copy_header'],
                'lblId'        => $t['lbl_id'],
                'lblName'      => $t['lbl_name'],
                'lblEmail'     => $t['lbl_email'],
                'lblCourse'    => $t['lbl_course'],
                'lblDays'      => $t['lbl_days'],
                'resultTotal'  => $t['result_total'],
            ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?>;

            const verifiedResult = <?php echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?>;

            const courseSelect = document.getElementById('course');
            const daysInput = document.getElementById('days');
            const rateButtons = document.querySelectorAll('.rate-item[data-course-option]');
            const feePreviewBox = document.getElementById('fee-preview');
            const feePreviewText = document.getElementById('fee-preview-text');
            const feePreviewAmount = document.getElementById('fee-preview-amount');

            // 1. คำนวณยอดประมาณการแบบเรียลไทม์ (UI Preview เท่านั้น)
            function updateFeePreview() {
                if (!feePreviewBox || !feePreviewText || !feePreviewAmount || !courseSelect || !daysInput) return;
                const selectedCourse = courseSelect.value;
                const daysRaw = daysInput.value.trim();

                if (Object.prototype.hasOwnProperty.call(courseRates, selectedCourse) && /^[1-3]$/.test(daysRaw)) {
                    const rate = Number(courseRates[selectedCourse]);
                    const d = Number(daysRaw);
                    const total = rate * d;

                    feePreviewText.textContent = i18n.previewLabel + ' (' + rate.toLocaleString() + ' × ' + d + ' ' + i18n.dayUnit + ')';
                    feePreviewAmount.textContent = total.toLocaleString() + ' ' + i18n.currency;
                    feePreviewBox.classList.add('has-total');
                } else {
                    feePreviewText.textContent = i18n.previewEmpty;
                    feePreviewAmount.textContent = '';
                    feePreviewBox.classList.remove('has-total');
                }
            }

            // 2. เชื่อมการ์ดหลักสูตรด้านซ้ายกับ <select>
            function syncCourseHighlight() {
                if (!courseSelect) return;
                const current = courseSelect.value;
                rateButtons.forEach(function (btn) {
                    const active = btn.getAttribute('data-course-option') === current;
                    btn.classList.toggle('is-selected', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                updateFeePreview();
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
            if (daysInput) {
                daysInput.addEventListener('input', updateFeePreview);
                daysInput.addEventListener('change', updateFeePreview);
            }
            updateFeePreview();

            // 3. นับจำนวนตัวอักษรชื่อ-นามสกุลแบบเรียลไทม์
            const nameInput = document.getElementById('full_name');
            const nameHint = document.getElementById('name-count-hint');

            function updateNameCount() {
                if (!nameInput || !nameHint) return;
                const len = Array.from(nameInput.value.trim()).length;
                if (len === 0) {
                    nameHint.textContent = i18n.hintName;
                    nameHint.classList.remove('is-over');
                } else {
                    nameHint.textContent = len + ' / 100 ' + i18n.hintNameUnit;
                    nameHint.classList.toggle('is-over', len > 100);
                }
            }

            if (nameInput) {
                nameInput.addEventListener('input', updateNameCount);
                updateNameCount();
            }

            // 4. ปุ่มกรอกข้อมูลทดสอบอัตโนมัติ
            const testCases = {
                valid: {
                    applicant_id: 'TR001',
                    full_name: 'สุรพล สมบัติเจริญ',
                    email: 'suraphol1990@gmail.com',
                    course: 'Web Development',
                    days: '2',
                    message: i18n.msgValid
                },
                invalid: {
                    applicant_id: 'TR1',
                    full_name: '',
                    email: 'mana@',
                    course: 'Artificial Intelligence',
                    days: '4',
                    message: i18n.msgInvalid
                },
                escape: {
                    applicant_id: 'TR001',
                    full_name: '\u003Cb\u003EMana\u003C/b\u003E',
                    email: 'mana@example.com',
                    course: 'Cybersecurity',
                    days: '3',
                    message: i18n.msgEscape
                },
                clear: {
                    applicant_id: '',
                    full_name: '',
                    email: '',
                    course: '',
                    days: '',
                    message: i18n.msgClear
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

                    if (idEl) idEl.value = preset.applicant_id;
                    if (nameEl) nameEl.value = preset.full_name;
                    if (emailEl) emailEl.value = preset.email;
                    if (courseSelect) courseSelect.value = preset.course;
                    if (daysInput) daysInput.value = preset.days;

                    syncCourseHighlight();
                    updateNameCount();

                    if (testStatus) {
                        testStatus.textContent = preset.message;
                    }
                });
            });

            // 5. ปุ่มพิมพ์ / บันทึกบัตรยืนยัน (Print / Save PDF)
            const printBtn = document.getElementById('btn-print-ticket');
            if (printBtn) {
                printBtn.addEventListener('click', function () {
                    window.print();
                });
            }

            // 6. ปุ่มคัดลอกสรุปข้อมูลลง Clipboard
            const copyBtn = document.getElementById('btn-copy-summary');
            const copyBtnLabel = document.getElementById('copy-btn-label');
            if (copyBtn && verifiedResult) {
                copyBtn.addEventListener('click', function () {
                    const summaryText = [
                        i18n.copyHeader,
                        i18n.lblId + ': ' + verifiedResult.applicant_id,
                        i18n.lblName + ': ' + verifiedResult.full_name,
                        i18n.lblEmail + ': ' + verifiedResult.email,
                        i18n.lblCourse + ': ' + verifiedResult.course,
                        i18n.lblDays + ': ' + verifiedResult.days + ' ' + i18n.dayUnit,
                        i18n.resultTotal + ': ' + Number(verifiedResult.total_fee).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + i18n.currency
                    ].join('\n');

                    function showCopied() {
                        if (copyBtnLabel) copyBtnLabel.textContent = i18n.copiedMsg;
                        copyBtn.classList.add('is-copied');
                        setTimeout(function () {
                            if (copyBtnLabel) copyBtnLabel.textContent = i18n.btnCopy;
                            copyBtn.classList.remove('is-copied');
                        }, 1800);
                    }

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(summaryText).then(showCopied);
                    } else {
                        const ta = document.createElement('textarea');
                        ta.value = summaryText;
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                        showCopied();
                    }
                });
            }

            // 7. โฟกัสช่องแรกที่กรอกผิดอัตโนมัติ หรือเลื่อนไปหาบัตรผลลัพธ์บนมือถือ
            const firstInvalid = document.querySelector('.reg-form .is-invalid');
            const resultSection = document.getElementById('result-section');
            if (firstInvalid) {
                firstInvalid.focus({ preventScroll: false });
            } else if (resultSection && window.innerWidth <= 920) {
                resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        })();
    </script>
</body>
</html>