<?php
/**
 * server/lib/spam-guard.php
 * ------------------------------------------------------------
 * Lightweight bot filter using a hidden honeypot input and a
 * minimum form-completion time threshold (2 seconds).
 */

function benchx_is_spam_submission(array $post) {
    // 1. Honeypot field must stay empty
    $honeypot = trim((string)($post['website_url'] ?? ''));
    if ($honeypot !== '') {
        return 'honeypot_filled';
    }

    // 2. Reject automated instant POSTs (< 2 seconds after page load)
    $loadedAt = (int)($post['form_loaded_at'] ?? 0);
    if ($loadedAt > 0) {
        $elapsed = time() - $loadedAt;
        if ($elapsed >= 0 && $elapsed < 2) {
            return 'submitted_too_fast_' . $elapsed . 's';
        }
    }

    return false;
}