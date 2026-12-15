<?php
/**
 * contact-submit.php
 * ------------------------------------------------------------
 * Validates BenchX form submissions (contact.html & index.html),
 * verifies optional bench report attachments (type + MIME + size),
 * and sends the inquiry + attachment to erah611@gmail.com and hello@benchx.pro.
 */

require_once __DIR__ . '/server/lib/form-mail.php';
require_once __DIR__ . '/server/lib/spam-guard.php';

const SUBMISSIONS_LOG  = __DIR__ . '/server/contact-submissions.log';
const MAX_UPLOAD_BYTES = 10485760; // 10 MB

$isAjax     = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
$source     = form_clean($_POST['form_source'] ?? 'contact');
$returnPage = ($source === 'home') ? 'index.html#talk' : 'contact.html';

function respond_and_exit($ok, $status, $message, $isAjax, $returnPage) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code($ok ? 200 : 422);
        echo json_encode([
            'ok'      => $ok,
            'status'  => $status,
            'message' => $message,
        ]);
        exit();
    }
    form_redirect($returnPage, $status);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit();
}

// 1. Spam check (honeypot / instant bot POST)
$spamReason = benchx_is_spam_submission($_POST);
if ($spamReason !== false) {
    form_log(SUBMISSIONS_LOG, 'Blocked suspected spam (' . $source . '): ' . $spamReason);
    respond_and_exit(true, 'success', 'Thank you! Your submission has been received.', $isAjax, $returnPage);
}

// 2. Sanitize & validate fields
$firstName   = form_clean($_POST['first_name'] ?? '');
$lastName    = form_clean($_POST['last_name'] ?? '');
$workEmail   = form_clean($_POST['work_email'] ?? '');
$companyName = form_clean($_POST['company_name'] ?? '');
$messageText = form_clean_multiline($_POST['message'] ?? '');

if ($source === 'home') {
    $valid = filter_var($workEmail, FILTER_VALIDATE_EMAIL) && strlen($workEmail) <= 254;
} else {
    $valid = $firstName !== '' && strlen($firstName) <= 100
        && $lastName !== '' && strlen($lastName) <= 100
        && filter_var($workEmail, FILTER_VALIDATE_EMAIL) && strlen($workEmail) <= 254
        && $companyName !== '' && strlen($companyName) <= 150
        && strlen($messageText) <= 10000;
}

if (!$valid) {
    form_log(SUBMISSIONS_LOG, 'Rejected (' . $source . '): invalid or missing required fields');
    respond_and_exit(false, 'error', 'Please fill in all required fields with a valid work email address.', $isAjax, $returnPage);
}

// 3. Validate optional bench report attachment (kept out of public folders)
$attachment = null;
if (isset($_FILES['bench_report']) && $_FILES['bench_report']['error'] !== UPLOAD_ERR_NO_FILE) {
    $fileError = $_FILES['bench_report']['error'];

    if ($fileError === UPLOAD_ERR_INI_SIZE || $fileError === UPLOAD_ERR_FORM_SIZE) {
        form_log(SUBMISSIONS_LOG, 'Rejected upload: file exceeded server size limit');
        respond_and_exit(false, 'file_error', 'File exceeds the 10 MB limit. Please upload a smaller bench report.', $isAjax, $returnPage);
    }

    if ($fileError !== UPLOAD_ERR_OK) {
        form_log(SUBMISSIONS_LOG, 'Rejected upload: PHP upload error code ' . $fileError);
        respond_and_exit(false, 'file_error', 'File upload failed. Please try attaching your bench report again.', $isAjax, $returnPage);
    }

    $tmpPath      = $_FILES['bench_report']['tmp_name'];
    $originalName = basename((string)$_FILES['bench_report']['name']);
    $fileSize     = (int)$_FILES['bench_report']['size'];
    $ext          = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'];
    $allowedMimes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/csv',
        'text/plain',
        'application/csv',
        'application/octet-stream',
    ];

    if (!in_array($ext, $allowedExtensions, true)) {
        form_log(SUBMISSIONS_LOG, 'Rejected upload: disallowed extension .' . $ext);
        respond_and_exit(false, 'file_error', 'Unsupported file format. Please upload PDF, DOC, DOCX, XLS, XLSX, or CSV.', $isAjax, $returnPage);
    }

    if ($fileSize <= 0 || $fileSize > MAX_UPLOAD_BYTES) {
        form_log(SUBMISSIONS_LOG, 'Rejected upload: invalid size ' . $fileSize . ' bytes');
        respond_and_exit(false, 'file_error', 'File exceeds the 10 MB limit. Please choose a smaller file.', $isAjax, $returnPage);
    }

    $detectedMime = 'application/octet-stream';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detectedMime = (string)finfo_file($finfo, $tmpPath);
            finfo_close($finfo);
        }
    }

    if (!in_array($detectedMime, $allowedMimes, true)) {
        form_log(SUBMISSIONS_LOG, 'Rejected upload: disallowed MIME ' . $detectedMime . ' for ' . $originalName);
        respond_and_exit(false, 'file_error', 'Invalid file content detected. Please upload a valid PDF, Word, Excel, or CSV file.', $isAjax, $returnPage);
    }

    $rawBytes = @file_get_contents($tmpPath);
    if ($rawBytes === false) {
        form_log(SUBMISSIONS_LOG, 'Failed reading uploaded temp file: ' . $originalName);
        respond_and_exit(false, 'error', 'Could not process the uploaded file. Please try again.', $isAjax, $returnPage);
    }

    $attachment = [
        'filename' => $originalName,
        'mime'     => $detectedMime,
        'data'     => $rawBytes,
    ];
}

// 4. Build email subject & body
$fullName        = trim($firstName . ' ' . $lastName);
$attachmentLabel = $attachment ? $attachment['filename'] : 'None attached';

if ($source === 'home') {
    $subject = '[BenchX] New Bench Report Submission — ' . $workEmail;
    $body    = "You received a new Bench Report submission from the BenchX Home Page:\n\n"
        . "Work Email:    {$workEmail}\n"
        . "Bench Report:  {$attachmentLabel}\n"
        . "Submitted:     " . gmdate('Y-m-d H:i:s') . " UTC\n\n"
        . "Reply directly to: {$workEmail}\n";
} else {
    $subject = '[BenchX] New Bench Inquiry: ' . $fullName . ' (' . $companyName . ')';
    $body    = "You received a new Contact Form submission on BenchX:\n\n"
        . "Name:          {$fullName}\n"
        . "Company:       {$companyName}\n"
        . "Work Email:    {$workEmail}\n"
        . "Bench Report:  {$attachmentLabel}\n\n"
        . "Message:\n" . ($messageText !== '' ? $messageText : '(No message entered)') . "\n\n"
        . "Submitted:     " . gmdate('Y-m-d H:i:s') . " UTC\n\n"
        . "Reply directly to: {$workEmail}\n";
}

// 5. Send via cPanel mail() to erah611@gmail.com and hello@benchx.pro
$sent = form_send_mail($subject, $body, $attachment, $workEmail);

form_log(
    SUBMISSIONS_LOG,
    "Source: {$source} | Name: " . ($fullName ?: 'N/A') . " <{$workEmail}> | Company: " . ($companyName ?: 'N/A')
    . " | File: {$attachmentLabel} | To: " . FORM_MAIL_TO
    . ' | mail(): ' . ($sent ? 'ACCEPTED' : 'FAILED')
);

if ($sent) {
    $successMsg = ($source === 'home')
        ? "Thank you! Your bench report has been sent to our team. We will follow up at {$workEmail}."
        : "Thank you, {$firstName}! Your inquiry for {$companyName} has been sent. We will reply to {$workEmail} shortly.";
    respond_and_exit(true, 'success', $successMsg, $isAjax, $returnPage);
}

respond_and_exit(false, 'error', 'We could not send your message right now. Please email us directly at hello@benchx.pro.', $isAjax, $returnPage);