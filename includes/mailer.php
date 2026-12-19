<?php
require_once __DIR__ . '/lib/PHPMailer/Exception.php';
require_once __DIR__ . '/lib/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/lib/PHPMailer/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;

/** Send an HTML email (SMTP if configured in Admin > Settings, otherwise PHP mail()). Every email is logged. */
function send_mail(string $to, string $subject, string $html): bool {
    $ok = false; $err = '';
    try {
        $m = new PHPMailer(true);
        $m->CharSet = 'UTF-8';
        $fromEmail = setting('mail_from', 'no-reply@' . preg_replace('/^www\./', '', explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]));
        if (!valid_email($fromEmail)) $fromEmail = 'no-reply@localhost.localdomain';
        if (setting('smtp_host')) {
            $m->isSMTP();
            $m->Host = setting('smtp_host');
            $m->Port = (int)setting('smtp_port', 587);
            $enc = setting('smtp_encryption', 'tls');
            if ($enc === 'ssl') $m->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; elseif ($enc === 'tls') $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; else { $m->SMTPSecure = ''; $m->SMTPAutoTLS = false; }
            if (setting('smtp_user') !== '') { $m->SMTPAuth = true; $m->Username = setting('smtp_user'); $m->Password = setting('smtp_pass'); }
            $m->Timeout = 12;
        } else { $m->isMail(); }
        $m->setFrom($fromEmail, site_name());
        $m->addAddress($to);
        $m->isHTML(true); $m->Subject = $subject; $m->Body = $html;
        $m->AltBody = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/<(br|\/p|\/h\d|\/tr)>/i', "\n", $html))));
        $ok = $m->send();
    } catch (Throwable $e) { $err = $e->getMessage(); }
    try { insert('email_log', ['to_email' => $to, 'subject' => mb_substr($subject, 0, 255), 'body' => $html, 'status' => $ok ? 'sent' : 'failed', 'error' => mb_substr($err, 0, 500)]); } catch (Throwable $e) {}
    return $ok;
}

/** Branded email wrapper */
function email_html(string $title, string $bodyHtml, ?string $btnText = null, ?string $btnUrl = null): string {
    $name = e(site_name());
    $logo = setting('site_logo', 'mimshop-logo.png');
    $logoUrl = $logo ? abs_url('uploads/' . ltrim($logo, '/')) : '';
    $brand = $logoUrl
        ? '<table cellpadding="0" cellspacing="0"><tr><td style="width:72px"><img src="' . e($logoUrl) . '" alt="' . $name . '" style="display:block;width:72px;height:72px;object-fit:contain;border-radius:8px"></td><td style="padding-left:12px;color:#fff;font-size:24px;font-weight:700">' . $name . '</td></tr></table>'
        : $name;
    $btn = $btnText ? '<p style="margin:26px 0"><a href="' . e($btnUrl) . '" style="background:#2563eb;color:#fff;text-decoration:none;padding:13px 26px;border-radius:8px;font-weight:600;display:inline-block">' . e($btnText) . '</a></p><p style="font-size:12px;color:#6b7280">If the button does not work, copy this link into your browser:<br><span style="word-break:break-all">' . e($btnUrl) . '</span></p>' : '';
    return '<!doctype html><html><body style="margin:0;background:#fff;font-family:Segoe UI,Arial,sans-serif;color:#252525"><table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:28px 12px"><table width="580" cellpadding="0" cellspacing="0" style="max-width:580px;background:#fff;border:1px solid #dbeafe;border-radius:14px;overflow:hidden"><tr><td style="background:#071c3e;padding:22px 30px">' . $brand . '</td></tr><tr><td style="padding:30px"><h2 style="margin:0 0 14px;font-size:20px">' . e($title) . '</h2><div style="font-size:15px;line-height:1.65">' . $bodyHtml . '</div>' . $btn . '</td></tr><tr><td style="padding:16px 30px;background:#eff6ff;font-size:12px;color:#6b7280">&copy; ' . date('Y') . ' ' . $name . '. This is an automated message.</td></tr></table></td></tr></table></body></html>';
}
