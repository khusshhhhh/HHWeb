<?php
/* =========================================================
   Hills & Harbour — private client selection form  (/selection-form)
   Not linked, not indexed. Clients need the access code you give them.
   Change the code by adding  'selection_code' => 'your-code'  to send-config.php.
   Options live in includes/selections.php.
   ========================================================= */

const SEL_TO    = 'admin@hillsandharbour.com.au';
const SEL_FROM  = 'no-reply@hillsandharbour.com.au';
const SEL_NAME  = 'Hills & Harbour selections';
const SEL_DEFAULT_CODE = 'HH-SELECT';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
session_start();

$cfgFile = __DIR__ . '/send-config.php';
$cfg = is_file($cfgFile) ? include $cfgFile : [];
$code = !empty($cfg['selection_code']) ? (string) $cfg['selection_code'] : SEL_DEFAULT_CODE;
$cats = include __DIR__ . '/includes/selections.php';

function h($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function clean($v, $max = 300) {
  $v = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string) $v));
  return mb_substr($v, 0, $max);
}
function one_line($v) { return preg_replace('/[\r\n]+/', ' ', $v); }
function photo($cat, $opt) {
  foreach (['jpg', 'webp', 'png'] as $ext) {
    $p = "assets/img/selections/$cat-$opt.$ext";
    if (is_file(__DIR__ . '/' . $p)) return $p;
  }
  static $u = null;
  if ($u === null) $u = is_file(__DIR__ . '/includes/selection-photos.php') ? include __DIR__ . '/includes/selection-photos.php' : [];
  if (!isset($u["$cat-$opt"])) return null;
  $v = $u["$cat-$opt"];
  return str_starts_with($v, 'http') ? $v : 'https://images.unsplash.com/' . $v . '?w=480&h=360&fit=crop&auto=format&q=70';
}

// Same SMTP helper as send.php (Google Workspace, smtp.gmail.com:465)
function smtp_send($user, $pass, $to, $subject, $body, array $headers) {
  $fp = @stream_socket_client('ssl://smtp.gmail.com:465', $en, $es, 15);
  if (!$fp) { error_log("SMTP connect failed: $es"); return false; }
  stream_set_timeout($fp, 15);
  $read = function () use ($fp) {
    $out = '';
    while (($line = fgets($fp, 515)) !== false) { $out .= $line; if (isset($line[3]) && $line[3] === ' ') break; }
    return $out;
  };
  $cmd = function ($c, $expect) use ($fp, $read) {
    if ($c !== null) fwrite($fp, $c . "\r\n");
    $r = $read();
    if ((int) substr($r, 0, 3) !== $expect) { error_log('SMTP error: ' . trim($r)); return false; }
    return true;
  };
  $headers = array_values(array_filter($headers, fn($x) => stripos($x, 'From:') !== 0));
  array_unshift($headers, 'From: =?UTF-8?B?' . base64_encode(SEL_NAME) . '?= <' . $user . '>');
  $data = implode("\r\n", array_merge($headers, ['To: <' . $to . '>', 'Subject: ' . $subject, 'Date: ' . date('r')]))
        . "\r\n\r\n" . preg_replace('/^\./m', '..', str_replace(["\r\n", "\n"], ["\n", "\r\n"], $body));
  $ok = $cmd(null, 220) && $cmd('EHLO hillsandharbour.com.au', 250) && $cmd('AUTH LOGIN', 334)
     && $cmd(base64_encode($user), 334) && $cmd(base64_encode($pass), 235)
     && $cmd("MAIL FROM:<$user>", 250) && $cmd("RCPT TO:<$to>", 250) && $cmd('DATA', 354)
     && $cmd($data . "\r\n.", 250);
  @fwrite($fp, "QUIT\r\n");
  fclose($fp);
  return $ok;
}

// ---------- Access code ----------
$err = '';
if (isset($_POST['access_code'])) {
  if (hash_equals($code, trim((string) $_POST['access_code']))) {
    session_regenerate_id(true);
    $_SESSION['hh_sel'] = true;
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); exit;
  }
  sleep(1);
  $err = 'That code is not right. Please check with your Hills & Harbour project manager.';
}
if (isset($_GET['logout'])) { $_SESSION = []; session_destroy(); header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); exit; }
$authed = !empty($_SESSION['hh_sel']);
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

// ---------- Submit ----------
$done = false; $formErr = '';
if ($authed && ($_POST['action'] ?? '') === 'submit') {
  if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) $formErr = 'Your session expired. Please refresh the page and send again.';
  $name    = one_line(clean($_POST['name'] ?? '', 120));
  $email   = one_line(clean($_POST['email'] ?? '', 160));
  $phone   = one_line(clean($_POST['phone'] ?? '', 40));
  $address = one_line(clean($_POST['address'] ?? '', 200));
  $job     = one_line(clean($_POST['job'] ?? '', 80));
  if (!$formErr && mb_strlen($name) < 2) $formErr = 'Please add your name.';
  if (!$formErr && !filter_var($email, FILTER_VALIDATE_EMAIL)) $formErr = 'Please add a valid email.';

  if (!$formErr) {
    $line = str_repeat('-', 56);
    $body = "New client selection from hillsandharbour.com.au/selection-form\n$line\n";
    foreach (['Name' => $name, 'Email' => $email, 'Phone' => $phone ?: '—', 'Site address' => $address ?: '—', 'Job / lot ref' => $job ?: '—'] as $k => $v)
      $body .= str_pad("$k:", 16) . $v . "\n";
    $body .= "$line\n";
    $group = '';
    foreach ($cats as $c) {
      if (isset($c['group'])) { $group = $c['group']; $body .= "\n== " . mb_strtoupper($group) . " ==\n"; continue; }
      $picked = (array) ($_POST['sel'][$c['key']] ?? []);
      $labels = [];
      foreach ($picked as $p) if (isset($c['options'][$p])) $labels[] = $c['options'][$p][0];
      $note = clean($_POST['note'][$c['key']] ?? '', 2000);
      $body .= str_pad($c['title'] . ':', 34) . ($labels ? implode(', ', $labels) : '— not selected') . "\n";
      if ($note !== '') $body .= '    Note: ' . str_replace("\n", "\n          ", $note) . "\n";
    }
    $extra = clean($_POST['extra'] ?? '', 5000);
    $body .= "\n$line\nAnything else:\n" . ($extra !== '' ? $extra : '(nothing added)') . "\n$line\n";
    $body .= 'Sent ' . (new DateTime('now', new DateTimeZone('Australia/Adelaide')))->format('j M Y, g:i a T') . "\n";
    $body .= "Reply to this email to answer $name directly.\n";

    $subject = 'Client selections · ' . ($address ?: $job ?: 'New home') . ' · ' . $name;
    $headers = [
      'From: =?UTF-8?B?' . base64_encode(SEL_NAME) . '?= <' . SEL_FROM . '>',
      'Reply-To: =?UTF-8?B?' . base64_encode($name) . '?= <' . $email . '>',
      'MIME-Version: 1.0',
      'Content-Type: text/plain; charset=UTF-8',
      'Content-Transfer-Encoding: 8bit',
    ];
    // Backup copy on the server (data/ is blocked from the web)
    $dir = __DIR__ . '/data/selections';
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    if (!is_file(__DIR__ . '/data/.htaccess')) @file_put_contents(__DIR__ . '/data/.htaccess', "Require all denied\n");
    @file_put_contents($dir . '/' . date('Y-m') . '.txt', $subject . "\n" . $body . "\n" . str_repeat('=', 56) . "\n\n", FILE_APPEND | LOCK_EX);

    $enc = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $sent = false;
    if (!empty($cfg['smtp_user']) && !empty($cfg['smtp_pass'])) $sent = smtp_send($cfg['smtp_user'], $cfg['smtp_pass'], SEL_TO, $enc, $body, $headers);
    if (!$sent) $sent = mail(SEL_TO, $enc, $body, implode("\r\n", $headers), '-f' . SEL_FROM);
    if ($sent) $done = true;
    else $formErr = 'We saved your selections but the email did not send. Please call 0415 386 318 so we can confirm.';
  }
}
$old = $_POST;
?><!doctype html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Home Selections · Hills &amp; Harbour</title>
<link rel="icon" href="assets/img/favicon-32.png" sizes="32x32" type="image/png">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;600&display=swap">
<style>
:root{--black:#141414;--white:#fff;--line:#d6d6d6;--panel:#f2f2f2;--meta:#5c5c5c;--green:#127a45;--red:#c4302b;
  --f:"Geist","Helvetica Neue",Arial,sans-serif;--mono:"Geist Mono",ui-monospace,Menlo,monospace}
*{box-sizing:border-box;margin:0}
body{font:16px/1.5 var(--f);color:var(--black);background:var(--white)}
.wrap{max-width:1120px;margin:0 auto;padding:0 24px}
header{border-bottom:1px solid var(--black);padding:20px 0}
header .wrap{display:flex;justify-content:space-between;align-items:center;gap:16px}
header img{height:36px}
header a{font:500 13px var(--mono);color:var(--black);text-transform:uppercase;letter-spacing:.06em}
.hero{padding:56px 0 32px}
.eyebrow{font:600 12px var(--mono);text-transform:uppercase;letter-spacing:.1em;color:var(--meta)}
h1{font-size:clamp(34px,6vw,64px);line-height:1;letter-spacing:-.03em;margin:12px 0 16px}
.lede{max-width:640px;color:var(--meta)}
.gate{max-width:420px;margin:12vh auto;padding:0 24px}
.gate form{margin-top:24px;display:flex;flex-direction:column;gap:12px}
label.f{display:flex;flex-direction:column;gap:6px;font:600 12px var(--mono);text-transform:uppercase;letter-spacing:.06em}
input[type=text],input[type=email],input[type=tel],input[type=password],textarea{font:16px var(--f);padding:12px 14px;border:1px solid var(--black);border-radius:0;background:var(--white);width:100%}
textarea{min-height:72px;resize:vertical}
.btn{font:600 14px var(--mono);text-transform:uppercase;letter-spacing:.06em;background:var(--black);color:var(--white);border:0;padding:16px 24px;cursor:pointer}
.btn:hover{background:#333}
.alert{padding:14px 16px;border:1px solid var(--red);color:var(--red);margin:16px 0}
.ok{border-color:var(--green);color:var(--green)}
.details{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;padding:24px;background:var(--panel)}
nav.toc{position:sticky;top:0;z-index:5;background:var(--white);border-bottom:1px solid var(--line);margin-top:40px;overflow-x:auto;white-space:nowrap}
nav.toc .wrap{display:flex;gap:4px;align-items:center}
nav.toc a{display:inline-block;padding:14px 12px;font:500 12px var(--mono);text-transform:uppercase;letter-spacing:.06em;color:var(--meta);text-decoration:none}
nav.toc a:hover{color:var(--black)}
nav.toc .count{margin-left:auto;font:600 12px var(--mono);padding-left:16px}
h2.group{font-size:28px;letter-spacing:-.02em;padding:56px 0 8px;border-bottom:1px solid var(--black);scroll-margin-top:60px}
.cat{padding:32px 0;border-bottom:1px solid var(--line)}
.cat h3{font-size:20px;letter-spacing:-.01em;display:flex;gap:10px;align-items:baseline}
.cat h3 .n{font:500 12px var(--mono);color:var(--meta)}
.cat h3 .multi{font:500 11px var(--mono);text-transform:uppercase;color:var(--meta);border:1px solid var(--line);padding:2px 6px}
.info{color:var(--meta);max-width:720px;margin-top:6px;font-size:15px}
.opts{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px;margin-top:18px}
.opt{position:relative;display:flex;flex-direction:column;border:1px solid var(--line);cursor:pointer;background:var(--white);transition:border-color .15s}
.opt:hover{border-color:var(--black)}
.opt input{position:absolute;opacity:0;pointer-events:none}
.opt .vis{aspect-ratio:4/3;background:var(--panel);background-size:cover;background-position:center;border-bottom:1px solid var(--line);position:relative;overflow:hidden}
.opt .vis .chip{position:absolute;left:8px;bottom:8px;width:34px;height:34px;border:2px solid #fff;outline:1px solid #0003}
.opt .vis img{width:100%;height:100%;object-fit:cover;display:block}
.opt .vis img[src*="nero"]{object-fit:contain;background:#fff;padding:8px}
.opt .txt{padding:10px 12px 12px}
.opt b{display:block;font-size:15px;font-weight:600}
.opt small{display:block;color:var(--meta);font-size:13px;line-height:1.35;margin-top:2px}
.opt::after{content:"";position:absolute;top:8px;right:8px;width:22px;height:22px;border:1px solid var(--black);background:var(--white)}
.opt.radio::after{border-radius:50%}
.opt:has(input:checked){border-color:var(--black);outline:2px solid var(--black);outline-offset:-2px}
.opt:has(input:checked)::after{background:var(--black) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M6 12l4 4 8-8' fill='none' stroke='white' stroke-width='3'/%3E%3C/svg%3E") center/16px no-repeat}
.opt:has(input:focus-visible){outline:3px solid #2f6fd2;outline-offset:2px}
.note{margin-top:14px}
.note summary{cursor:pointer;font:500 12px var(--mono);text-transform:uppercase;letter-spacing:.06em;color:var(--meta);list-style:none}
.note summary::before{content:"+ "}
.note[open] summary::before{content:"− "}
.note textarea{margin-top:8px}
.clear{font:500 11px var(--mono);text-transform:uppercase;background:none;border:0;color:var(--meta);cursor:pointer;margin-left:auto;text-decoration:underline}
.submit{padding:48px 0 96px}
.submit p{color:var(--meta);margin:12px 0 20px;font-size:14px}
/* drawn visuals */
.p-timber{background:repeating-linear-gradient(90deg,#c89a62 0 18px,#b98a54 18px 20px,#d4a96f 20px 40px,#bf8f57 40px 42px)}
.p-steel{background:repeating-linear-gradient(90deg,#9aa1a7 0 14px,#c7ccd0 14px 22px,#8b9298 22px 26px)}
.p-glass{background:linear-gradient(135deg,#dbe9f1 0 45%,#f4f9fc 45% 55%,#cfe1ec 55%);box-shadow:inset 0 0 0 10px #555}
.p-glass2{background:linear-gradient(135deg,#dbe9f1 0 45%,#f4f9fc 45% 55%,#cfe1ec 55%);box-shadow:inset 0 0 0 10px #555,inset 0 0 0 16px #ddd,inset 0 0 0 18px #555}
.p-brick{background-color:#8f4a34;background-image:linear-gradient(#e6dccf 2px,transparent 2px),linear-gradient(90deg,#e6dccf 2px,transparent 2px),linear-gradient(90deg,#e6dccf 2px,transparent 2px);background-size:100% 20px,48px 40px,48px 40px;background-position:0 0,0 0,24px 20px}
.p-block{background-color:#a7a49d;background-image:linear-gradient(#e9e7e2 3px,transparent 3px),linear-gradient(90deg,#e9e7e2 3px,transparent 3px);background-size:100% 40px,80px 80px;background-position:0 0,0 0}
.p-stone{background:radial-gradient(circle at 20% 30%,#cfc6b8 0 12%,transparent 13%),radial-gradient(circle at 70% 60%,#b5ab9c 0 16%,transparent 17%),radial-gradient(circle at 45% 80%,#ddd5c8 0 10%,transparent 11%),radial-gradient(circle at 85% 20%,#a89e90 0 9%,transparent 10%),#c2b9ab}
.p-render{background:radial-gradient(#0000000d 1px,transparent 1px) 0 0/5px 5px,#e7e2d8}
.p-clad{background:repeating-linear-gradient(180deg,#e9e9e6 0 16px,#c9c9c5 16px 18px)}
.p-tile600{background-color:#dedbd4;background-image:linear-gradient(#fff 2px,transparent 2px),linear-gradient(90deg,#fff 2px,transparent 2px);background-size:60px 60px}
.p-tile1200{background-color:#d3d0c9;background-image:linear-gradient(#fff 2px,transparent 2px),linear-gradient(90deg,#fff 2px,transparent 2px);background-size:120px 60px}
.p-hybrid{background-color:#b78c5e;background-image:linear-gradient(#8a6440 1px,transparent 1px),linear-gradient(90deg,#8a6440 1px,transparent 1px);background-size:100% 22px,140px 44px}
.p-herring{background:repeating-linear-gradient(45deg,#c19a6b 0 14px,#a97f52 14px 15px),#c19a6b;-webkit-mask:none;position:relative}
.p-herring::before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(-45deg,transparent 0 28px,#b48a5d 28px 56px);mix-blend-mode:multiply;opacity:.6}
.p-tri{background:linear-gradient(90deg,#ffd9a0 0 33%,#fff6e3 33% 66%,#dcecff 66%)}
.p-yes,.p-no,.p-plain{display:flex;align-items:center;justify-content:center;font:600 28px var(--mono)}
.p-yes::before{content:"✓";color:var(--green)}
.p-no::before{content:"—";color:var(--meta)}
.p-plain::before{content:attr(data-i);color:#b0b0b0;font-size:22px;letter-spacing:.04em}
footer{border-top:1px solid var(--black);padding:24px 0;font:500 12px var(--mono);color:var(--meta)}
@media (max-width:560px){.opts{grid-template-columns:repeat(2,1fr)}.details{padding:16px}}
</style>
</head>
<body>
<?php if (!$authed): ?>
  <div class="gate">
    <img src="assets/img/hh-logo-black.png" alt="Hills &amp; Harbour" style="height:40px">
    <p class="eyebrow" style="margin-top:40px">Private client area</p>
    <h1 style="font-size:40px">Home selections</h1>
    <p class="lede">Enter the access code from your project manager to choose the finishes for your new home.</p>
    <?php if ($err): ?><div class="alert"><?= h($err) ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <label class="f">Access code<input type="password" name="access_code" required autofocus></label>
      <button class="btn" type="submit">Open selections</button>
    </form>
  </div>
<?php elseif ($done): ?>
  <header><div class="wrap"><img src="assets/img/hh-logo-black.png" alt="Hills &amp; Harbour"></div></header>
  <div class="wrap hero">
    <p class="eyebrow">Received</p>
    <h1>Thank you, <?= h($name) ?>.</h1>
    <p class="lede">Your selections are with us. Your project manager will review them and be in touch to confirm pricing and any details. Questions in the meantime: 0415 386 318 or admin@hillsandharbour.com.au.</p>
    <p style="margin-top:24px"><a href="?logout=1">Close</a></p>
  </div>
<?php else: ?>
  <header><div class="wrap"><img src="assets/img/hh-logo-black.png" alt="Hills &amp; Harbour"><a href="?logout=1">Exit</a></div></header>
  <form method="post" id="selform">
    <input type="hidden" name="action" value="submit">
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
    <div class="wrap hero">
      <p class="eyebrow">Private · Client selections</p>
      <h1>Choose the finishes<br>for your new home.</h1>
      <p class="lede">Pick an option in each section. Not sure yet? Leave it blank and we will talk it through. Want something that isn't listed? Open <b>Add a note</b> under any section and tell us. Some upgrades may change your contract price; we confirm every cost with you before anything is ordered.</p>
      <?php if ($formErr): ?><div class="alert"><?= h($formErr) ?></div><?php endif; ?>
      <div class="details" style="margin-top:32px">
        <label class="f">Your name *<input type="text" name="name" required value="<?= h($old['name'] ?? '') ?>"></label>
        <label class="f">Email *<input type="email" name="email" required value="<?= h($old['email'] ?? '') ?>"></label>
        <label class="f">Phone<input type="tel" name="phone" value="<?= h($old['phone'] ?? '') ?>"></label>
        <label class="f">Site address<input type="text" name="address" value="<?= h($old['address'] ?? '') ?>"></label>
        <label class="f">Job no. / lot ref<input type="text" name="job" value="<?= h($old['job'] ?? '') ?>"></label>
      </div>
    </div>

    <nav class="toc"><div class="wrap">
      <?php foreach ($cats as $i => $c) if (isset($c['group'])): ?>
        <a href="#g<?= $i ?>"><?= h($c['group']) ?></a>
      <?php endif; ?>
      <span class="count" id="count">0 chosen</span>
    </div></nav>

    <div class="wrap">
    <?php $n = 0; foreach ($cats as $i => $c):
      if (isset($c['group'])): ?>
        <h2 class="group" id="g<?= $i ?>"><?= h($c['group']) ?></h2>
      <?php continue; endif;
      $n++; $multi = !empty($c['multi']); $k = $c['key'];
      $picked = (array) ($old['sel'][$k] ?? []); $note = $old['note'][$k] ?? ''; ?>
      <section class="cat" data-cat>
        <h3><span class="n"><?= str_pad($n, 2, '0', STR_PAD_LEFT) ?></span><?= h($c['title']) ?>
          <?php if ($multi): ?><span class="multi">Choose any</span><?php endif; ?>
          <?php if (!$multi): ?><button type="button" class="clear" data-clear>Clear</button><?php endif; ?></h3>
        <?php if (!empty($c['info'])): ?><p class="info"><?= h($c['info']) ?></p><?php endif; ?>
        <div class="opts">
        <?php foreach ($c['options'] as $ok => [$label, $desc, $vis]):
          $img = photo($k, $ok);
          $isColour = $vis[0] === '#' || str_starts_with($vis, 'linear');
          $initials = mb_strtoupper(mb_substr(preg_replace('/[^\p{L}\p{N} ]/u', '', $label), 0, 2)); ?>
          <label class="opt <?= $multi ? '' : 'radio' ?>">
            <input type="<?= $multi ? 'checkbox' : 'radio' ?>" name="sel[<?= h($k) ?>]<?= $multi ? '[]' : '' ?>" value="<?= h($ok) ?>" <?= in_array($ok, $picked, true) ? 'checked' : '' ?>>
            <?php if ($img): ?>
              <span class="vis"><img src="<?= h($img) ?>" alt="<?= h($label) ?>" loading="lazy" onerror="this.remove()"><?php if ($isColour): ?><i class="chip" style="background:<?= h($vis) ?>"></i><?php endif; ?></span>
            <?php elseif ($isColour): ?>
              <span class="vis" style="background:<?= h($vis) ?>"></span>
            <?php else: ?>
              <span class="vis p-<?= h($vis) ?>" data-i="<?= h($initials) ?>"></span>
            <?php endif; ?>
            <span class="txt"><b><?= h($label) ?></b><?php if ($desc): ?><small><?= h($desc) ?></small><?php endif; ?></span>
          </label>
        <?php endforeach; ?>
        </div>
        <details class="note" <?= $note !== '' ? 'open' : '' ?>>
          <summary>Add a note</summary>
          <textarea name="note[<?= h($k) ?>]" placeholder="Anything else for <?= h(mb_strtolower($c['title'])) ?>? Colours, brands, links, or something not listed."><?= h($note) ?></textarea>
        </details>
      </section>
    <?php endforeach; ?>

      <section class="cat">
        <h3>Anything else?</h3>
        <p class="info">Other upgrades, inspiration links, questions for us.</p>
        <textarea name="extra" style="margin-top:14px;min-height:120px"><?= h($old['extra'] ?? '') ?></textarea>
      </section>

      <div class="submit">
        <button class="btn" type="submit">Send my selections</button>
        <p>Your selections go straight to your Hills &amp; Harbour project manager. Nothing is final until we confirm it with you in writing.</p>
      </div>
    </div>
  </form>
  <footer><div class="wrap">Hills &amp; Harbour · Adelaide · 0415 386 318 · Photos are examples only, from Unsplash and Nero Tapware</div></footer>
  <script>
    var f = document.getElementById('selform');
    function count() {
      var n = 0;
      f.querySelectorAll('[data-cat]').forEach(function (s) { if (s.querySelector('input:checked')) n++; });
      document.getElementById('count').textContent = n + ' of ' + f.querySelectorAll('[data-cat]').length + ' chosen';
    }
    f.addEventListener('change', count);
    f.querySelectorAll('[data-clear]').forEach(function (b) {
      b.addEventListener('click', function () {
        b.closest('[data-cat]').querySelectorAll('input:checked').forEach(function (i) { i.checked = false; });
        count();
      });
    });
    var sent = false;
    f.addEventListener('submit', function () { sent = true; });
    window.addEventListener('beforeunload', function (e) {
      if (!sent && f.querySelector('input:checked')) { e.preventDefault(); e.returnValue = ''; }
    });
    count();
  </script>
<?php endif; ?>
</body>
</html>
