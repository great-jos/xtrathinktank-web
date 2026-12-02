<?php
// Form endpoint for the XtraThinkTank website (contact form + business health check).
// Works on shared hosting (PHP 8+, no Composer). Settings come from api/config.php
// (copy config.sample.php), falling back to environment variables.
// Emails each submission to MAIL_TO and keeps a JSONL backup so a mail outage never
// loses a lead. Public responses are generic; details go to the PHP error log.

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $code, array $body): never
{
    http_response_code($code);
    echo json_encode($body);
    exit;
}

function cfg(string $key, string $default = ''): string
{
    static $file = null;
    if ($file === null) {
        $path = __DIR__ . '/config.php';
        $file = is_file($path) ? (include $path) : [];
        if (!is_array($file)) $file = [];
    }
    if (isset($file[$key]) && $file[$key] !== '') return (string)$file[$key];
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

/** Where backups / rate-limit files live. Prefers a folder outside the web root. */
function data_dir(): ?string
{
    static $dir = false;
    if ($dir !== false) return $dir;
    $cands = [cfg('DATA_DIR'), dirname(__DIR__, 2) . '/xtt-data', __DIR__ . '/storage'];
    foreach ($cands as $c) {
        if ($c === '') continue;
        if (!is_dir($c)) @mkdir($c, 0750, true);
        if (is_dir($c) && is_writable($c)) {
            // Belt and braces if the folder happens to be inside the web root.
            if (!is_file($c . '/.htaccess')) @file_put_contents($c . '/.htaccess', "Require all denied\nDeny from all\n");
            return $dir = $c;
        }
    }
    return $dir = null;
}

/** Max 5 submissions / 10 min per IP. Returns false when over the limit. */
function rate_ok(): bool
{
    $dir = data_dir();
    if ($dir === null) return true;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $f = $dir . '/rate_' . md5($ip) . '.json';
    $fp = @fopen($f, 'c+');
    if (!$fp) return true;
    flock($fp, LOCK_EX);
    $now = time();
    $hits = array_values(array_filter((array)json_decode((string)stream_get_contents($fp), true), fn($t) => is_int($t) && $t > $now - 600));
    $ok = count($hits) < 5;
    if ($ok) $hits[] = $now;
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($hits));
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

/** Shared-hosting friendly: PHP mail() through the host's own mail server. */
function mail_send(string $to, string $subject, string $body, ?string $replyTo): void
{
    $from = cfg('MAIL_FROM');
    if (!filter_var($from, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('MAIL_FROM not configured');
    $h = [
        'From: XtraThinkTank Website <' . $from . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    if ($replyTo !== null) $h[] = 'Reply-To: <' . $replyTo . '>';
    $ok = mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', chunk_split(base64_encode($body), 76, "\r\n"), implode("\r\n", $h), '-f' . $from);
    if (!$ok) throw new RuntimeException('mail() returned false');
}

/** Single-line, length-capped text (strips control chars -> no header injection). */
function line(mixed $v, int $max = 200): string
{
    if (!is_scalar($v)) return '';
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string)$v) ?? '';
    return trim(mb_substr($s, 0, $max));
}

/** Multi-line text, newlines kept, other control chars stripped. */
function block(mixed $v, int $max = 4000): string
{
    if (!is_scalar($v)) return '';
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', str_replace("\r\n", "\n", (string)$v)) ?? '';
    return trim(mb_substr($s, 0, $max));
}

function smtp_send(string $to, string $subject, string $body, ?string $replyTo): void
{
    $host = cfg('SMTP_HOST', 'smtp.gmail.com');
    $port = (int)cfg('SMTP_PORT', '587');
    $mode = cfg('SMTP_ENCRYPTION', 'starttls'); // starttls (587) | ssl (465) | none (local testing only)
    $user = cfg('SMTP_USER');
    $pass = cfg('SMTP_PASS');
    if ($user === '' || $pass === '') throw new RuntimeException('SMTP credentials not configured');

    $fp = @stream_socket_client(($mode === 'ssl' ? 'ssl' : 'tcp') . "://$host:$port", $en, $es, 10);
    if (!$fp) throw new RuntimeException("SMTP connect failed: $es");
    stream_set_timeout($fp, 15);

    $read = function () use ($fp): array {
        $text = '';
        while (($l = fgets($fp, 1024)) !== false) {
            $text .= $l;
            if (strlen($l) < 4 || $l[3] === ' ') break;
        }
        return [(int)substr($text, 0, 3), $text];
    };
    $cmd = function (string $c, array $ok) use ($fp, $read): string {
        fwrite($fp, $c . "\r\n");
        [$code, $text] = $read();
        if (!in_array($code, $ok, true)) throw new RuntimeException('SMTP error ' . $code . ' on ' . strtok($c, ' '));
        return $text;
    };

    try {
        [$code] = $read();
        if ($code !== 220) throw new RuntimeException("SMTP greeting $code");
        $cmd('EHLO xtrathinktank.local', [250]);
        if ($mode === 'starttls') {
            $cmd('STARTTLS', [220]);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('STARTTLS handshake failed');
            }
            $cmd('EHLO xtrathinktank.local', [250]);
        }
        $cmd('AUTH LOGIN', [334]);
        $cmd(base64_encode($user), [334]);
        $cmd(base64_encode($pass), [235]);
        $cmd("MAIL FROM:<$user>", [250]);
        $cmd("RCPT TO:<$to>", [250, 251]);
        $cmd('DATA', [354]);

        $h = [
            'Date: ' . date('r'),
            'From: XtraThinkTank Website <' . $user . '>',
            'To: <' . $to . '>',
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@xtrathinktank.local>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];
        if ($replyTo !== null) $h[] = 'Reply-To: <' . $replyTo . '>';
        $data = implode("\r\n", $h) . "\r\n\r\n" . chunk_split(base64_encode($body), 76, "\r\n");
        $cmd($data . '.', [250]);
        @$cmd('QUIT', [221]);
    } finally {
        fclose($fp);
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') respond(405, ['ok' => false, 'error' => 'Method not allowed']);
if (!rate_ok()) respond(429, ['ok' => false, 'error' => 'Too many submissions. Please try again in a few minutes.']);

$raw = file_get_contents('php://input', false, null, 0, 65536) ?: '';
$in = [];
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $in = json_decode($raw, true);
    if (!is_array($in)) respond(400, ['ok' => false, 'error' => 'Invalid request']);
} else {
    $in = $_POST;
}

// Honeypot: bots fill the hidden field. Pretend success, send nothing.
if (line($in['website'] ?? '') !== '') respond(200, ['ok' => true]);

$type = line($in['type'] ?? '');
$replyTo = null;
$subject = '';
$body = '';
$stored = [];

if ($type === 'contact') {
    $name = line($in['name'] ?? '', 120);
    $email = line($in['email'] ?? '', 200);
    $message = block($in['message'] ?? '', 4000);
    if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(422, ['ok' => false, 'error' => 'Please complete name, a valid email and message.']);
    }
    $company = line($in['company'] ?? '', 160);
    $phone = line($in['phone'] ?? '', 40);
    $topic = line($in['topic'] ?? '', 120);
    $replyTo = $email;
    $subject = "[Website] New enquiry from $name" . ($topic !== '' ? " — $topic" : '');
    $body = "New contact form enquiry\n\n"
        . "Name:    $name\nCompany: $company\nEmail:   $email\nPhone:   $phone\nTopic:   $topic\n\nMessage:\n$message\n";
    $stored = compact('name', 'company', 'email', 'phone', 'topic', 'message');
} elseif ($type === 'health-check') {
    $biz = $in['business'] ?? [];
    $con = $in['contact'] ?? [];
    $own = $in['owner'] ?? [];
    $sc = $in['scores'] ?? [];
    if (!is_array($biz) || !is_array($con) || !is_array($own) || !is_array($sc)) respond(400, ['ok' => false, 'error' => 'Invalid request']);
    $bizName = line($biz['name'] ?? '', 160);
    if ($bizName === '') respond(422, ['ok' => false, 'error' => 'Business name is required.']);
    $cEmail = line($con['email'] ?? '', 200);
    $replyTo = filter_var($cEmail, FILTER_VALIDATE_EMAIL) ? $cEmail : null;
    $status = line($sc['status'] ?? '', 60);
    $total = (int)($sc['total'] ?? 0);
    $max = (int)($sc['max'] ?? 132);

    $areas = '';
    foreach (array_slice(is_array($sc['areas'] ?? null) ? $sc['areas'] : [], 0, 12) as $a) {
        if (!is_array($a)) continue;
        $areas .= sprintf("  %-28s %d / %d\n", line($a['name'] ?? '', 40), (int)($a['score'] ?? 0), (int)($a['max'] ?? 0));
    }
    $answers = '';
    if (is_array($in['answers'] ?? null)) {
        $n = 0;
        foreach ($in['answers'] as $q => $v) {
            if (++$n > 80) break;
            $answers .= '  ' . line($q, 20) . ' = ' . line($v, 10) . "\n";
        }
    }
    $subject = "[Website] Business Health Check — $bizName ($total/$max, $status)";
    $body = "New business health check submission\n\n"
        . "SCORE: $total / $max — $status\n$areas\n"
        . "BUSINESS\n  Name:      $bizName\n  Industry:  " . line($biz['industry'] ?? '', 120)
        . "\n  Years:     " . line($biz['years'] ?? '', 20) . "\n  Employees: " . line($biz['employees'] ?? '', 20)
        . "\n  Stage:     " . line($biz['stage'] ?? '', 40) . "\n\n"
        . "CONTACT (optional)\n  Name:  " . line($con['name'] ?? '', 120) . "\n  Phone: " . line($con['phone'] ?? '', 40)
        . "\n  Email: $cEmail\n\n"
        . "OWNER'S ASSESSMENT\n  Biggest challenge: " . line($own['challenge'] ?? '', 40)
        . ' ' . line($own['challenge_other'] ?? '', 200)
        . "\n  Improve most:\n" . block($own['improve'] ?? '', 2000)
        . "\n\n  Biggest 12-month concern:\n" . block($own['concern'] ?? '', 2000)
        . "\n\nRAW ANSWERS (question = points 1-3)\n$answers";
    $stored = ['business' => $biz, 'contact' => $con, 'owner' => $own, 'scores' => $sc, 'answers' => $in['answers'] ?? []];
} else {
    respond(400, ['ok' => false, 'error' => 'Invalid request']);
}

// 1) Durable backup first, so nothing is lost if SMTP is down.
$dir = data_dir();
$entry = json_encode(['at' => date('c'), 'type' => $type, 'ip' => $_SERVER['REMOTE_ADDR'] ?? '', 'data' => $stored], JSON_UNESCAPED_UNICODE);
if ($dir !== null && @file_put_contents($dir . '/submissions.jsonl', $entry . "\n", FILE_APPEND | LOCK_EX) === false) {
    error_log('xtt-form: could not write backup');
}

// 2) Email.
try {
    $to = cfg('MAIL_TO', 'xtrathinktanksolutionsltd@gmail.com');
    if (cfg('MAIL_DRIVER', 'smtp') === 'mail') mail_send($to, $subject, $body, $replyTo);
    else smtp_send($to, $subject, $body, $replyTo);
} catch (Throwable $e) {
    error_log('xtt-form: mail failed: ' . $e->getMessage());
    respond(502, ['ok' => false, 'error' => 'We could not send your message right now.']);
}
respond(200, ['ok' => true]);
