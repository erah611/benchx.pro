<?php
/**
 * server/lib/form-mail.php
 * ------------------------------------------------------------
 * Sends inquiries to erah611@gmail.com and hello@benchx.pro using
 * PHP's native mail() on cPanel (shop.whois.com) with optional
 * multipart/mixed file attachment support.
 */

const FORM_MAIL_TO   = 'erah611@gmail.com, hello@benchx.pro';
const FORM_MAIL_FROM = 'noreply@benchx.pro';
const FORM_MAIL_NAME = 'BenchX Website';

// Strips CR/LF so form input can never inject extra mail headers.
function form_clean($value) {
    return trim(str_replace(["\r", "\n"], ' ', (string)$value));
}

// Keeps line breaks (for the message textarea) while normalizing CRLF.
function form_clean_multiline($value) {
    return trim(str_replace("\r", '', (string)$value));
}

function form_log($logFile, $message) {
    $dir = dirname($logFile);
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    @file_put_contents($logFile, '[' . date('c') . '] ' . $message . PHP_EOL, FILE_APPEND | LOCK_EX);
}

function form_redirect($page, $status) {
    // Keep any #fragment after the query string so the page can read ?status=
    $fragment = '';
    $hashPos  = strpos($page, '#');
    if ($hashPos !== false) {
        $fragment = substr($page, $hashPos);
        $page     = substr($page, 0, $hashPos);
    }
    $separator = (strpos($page, '?') !== false) ? '&' : '?';
    header('Location: ' . $page . $separator . 'status=' . rawurlencode($status) . $fragment);
    exit();
}

/**
 * Sends a plain-text UTF-8 email via cPanel mail(); optionally attaches
 * ['filename' => string, 'mime' => string, 'data' => raw bytes].
 */
function form_send_mail($subject, $body, $attachment = null, $replyTo = '') {
    $encodedSubject = '=?UTF-8?B?' . base64_encode(form_clean($subject)) . '?=';
    $safeReplyTo    = filter_var(form_clean($replyTo), FILTER_VALIDATE_EMAIL) ? form_clean($replyTo) : FORM_MAIL_FROM;

    $headers  = 'From: ' . FORM_MAIL_NAME . ' <' . FORM_MAIL_FROM . ">\r\n";
    $headers .= 'Reply-To: ' . $safeReplyTo . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";

    if ($attachment === null) {
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "Content-Transfer-Encoding: 8bit\r\n";
        $message  = $body;
    } else {
        $boundary = 'benchx_' . bin2hex(random_bytes(12));
        $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";
        $filename = str_replace(['"', "\r", "\n", '\\', '/'], '', $attachment['filename']);

        $message  = "--{$boundary}\r\n";
        $message .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $message .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $message .= $body . "\r\n\r\n";
        $message .= "--{$boundary}\r\n";
        $message .= "Content-Type: {$attachment['mime']}; name=\"{$filename}\"\r\n";
        $message .= "Content-Transfer-Encoding: base64\r\n";
        $message .= "Content-Disposition: attachment; filename=\"{$filename}\"\r\n\r\n";
        $message .= chunk_split(base64_encode($attachment['data'])) . "\r\n";
        $message .= "--{$boundary}--\r\n";
    }

    // -f sets the envelope sender to noreply@benchx.pro for cPanel SPF/DKIM alignment.
    return @mail(FORM_MAIL_TO, $encodedSubject, $message, $headers, '-f' . FORM_MAIL_FROM);
}