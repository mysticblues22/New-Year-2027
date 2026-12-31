<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['access_code'])) {
    $code = (string)($_POST['access_code'] ?? '');
    if (password_verify($code, ACCESS_CODE_HASH)) {
        session_regenerate_id(true);
        $_SESSION['midnight_access'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        header('Location: index.php'); exit;
    }
    $error = 'Wrong code. The galaxy remains unimpressed. Try again. 👀';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['friend_name']) && !empty($_SESSION['midnight_access'])) {
    $name = trim((string)$_POST['friend_name']);
    $name = preg_replace('/[\x00-\x1F\x7F]/u', '', $name) ?? '';
    $name = mb_substr($name, 0, 32);
    if ($name !== '') {
        $_SESSION['friend_name'] = $name;
        header('Location: index.php'); exit;
    }
    $error = 'The universe needs a name to personalise your mission.';
}
$authenticated = !empty($_SESSION['midnight_access']);
$hasName = !empty($_SESSION['friend_name']);
$unlocked = $authenticated && is_unlocked();
$now = new DateTimeImmutable('now', new DateTimeZone(TIMEZONE));
$unlock = new DateTimeImmutable(UNLOCK_AT, new DateTimeZone(TIMEZONE));
$name = $hasName ? (string)$_SESSION['friend_name'] : '';
$csrf = $_SESSION['csrf'] ?? '';
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#080719"><meta name="description" content="A secret New Year universe for friends.">
<title>Midnight 2027 · Your little universe</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<canvas id="stars" aria-hidden="true"></canvas><div class="nebula nebula-one"></div><div class="nebula nebula-two"></div><div class="grain"></div>
<main class="shell">
<?php if (!$authenticated): ?>
<section class="gate panel">
  <div class="eyebrow"><span class="live-dot"></span> PRIVATE TRANSMISSION · FRIENDS ONLY</div>
  <div class="planet-mark">✦</div><p class="kicker">A tiny universe, just for our people</p>
  <h1>You've found<br><span>the portal.</span></h1>
  <p class="intro">A new year is waiting on the other side. Enter the secret code to come aboard.</p>
  <form method="post" class="code-form" autocomplete="off"><label for="access_code">THE SECRET CODE</label><div class="input-wrap"><input id="access_code" name="access_code" type="password" placeholder="Enter your access code" required autofocus><button type="submit" class="primary">ENTER <span>↗</span></button></div>
  <?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?></form>
  <div class="tiny-note">No screenshots from the future. Nice try. 👀</div>
</section>
<?php elseif (!$hasName): ?>
<section class="gate panel">
  <div class="eyebrow"><span class="live-dot"></span> ACCESS GRANTED · IDENTITY REQUIRED</div><div class="planet-mark">☄</div>
  <p class="kicker">Before we open the airlock…</p><h1>What should<br><span>we call you?</span></h1>
  <p class="intro">Your name will appear in your welcome message and friendship certificate. Choose wisely, legend.</p>
  <form method="post" class="code-form"><label for="friend_name">YOUR NAME / NICKNAME</label><div class="input-wrap"><input id="friend_name" name="friend_name" maxlength="32" placeholder="Your cosmic identity" required autofocus><button type="submit" class="primary">LET ME IN <span>↗</span></button></div>
  <?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?></form><div class="tiny-note">Your identity is used only for this little experience.</div>
</section>
<?php elseif (!$unlocked): ?>
<section class="waiting panel">
  <div class="eyebrow"><span class="live-dot"></span> CONNECTION ESTABLISHED · WIB / JAKARTA</div>
  <p class="kicker">Welcome aboard, <?=h($name)?> ✨</p><h1>See you at<br><span>midnight.</span></h1>
  <p class="intro">The universe is preparing something special for you. Stay a little — the next chapter starts when Jakarta hits twelve.</p>
  <div class="countdown" id="countdown" data-unlock="<?= $unlock->getTimestamp() ?>" data-server-now="<?= $now->getTimestamp() ?>">
    <div><strong id="days">00</strong><small>DAYS</small></div><i>:</i><div><strong id="hours">00</strong><small>HOURS</small></div><i>:</i><div><strong id="minutes">00</strong><small>MINUTES</small></div><i>:</i><div><strong id="seconds">00</strong><small>SECONDS</small></div>
  </div>
  <div class="progress-track"><span id="progress"></span></div><p class="status-line" id="status-line">Synchronising with Jakarta time…</p>
  <div class="orbit"><span></span><b>2027</b></div><p class="tiny-note">You’re early. That’s actually a good thing. 🌠</p>
</section>
<?php else: ?>
<section class="celebration" id="welcome">
  <div class="eyebrow"><span class="live-dot"></span> PORTAL OPEN · 01 JANUARY 2027</div><div class="hero-burst">✦</div>
  <p class="kicker">A whole new orbit around the sun</p><h1 class="new-year">HAPPY NEW<br><span>YEAR 2027!</span></h1>
  <p class="intro">Dear <?=h($name)?>, same weird universe, new memories. Another 365 chances to make questionable decisions together.</p>
  <button class="primary big" id="start-journey">ENTER YOUR FRIENDSHIP UNIVERSE <span>↗</span></button>
</section>
<section class="game panel hidden" id="game">
  <div class="eyebrow">MISSION 01 · FRIENDSHIP RENEWAL</div><div class="step-count" id="step-count">QUESTION 01 / 07</div>
  <div class="question-icon" id="question-icon">💫</div><h2 id="question-title"></h2><p class="question-sub" id="question-sub"></p>
  <div class="answers" id="answers"></div><p class="tiny-note" id="feedback">Choose wisely. The universe is watching.</p>
</section>
<section class="extras panel hidden" id="extras">
  <div class="eyebrow">BONUS LEVEL · CHAOS UNLOCKED</div><p class="kicker">You survived the questions, <?=h($name)?>.</p><h2>Choose a mystery<br><span>door.</span></h2>
  <p class="intro">Three doors. Three questionable decisions. Pick one to reveal your cosmic surprise.</p>
  <div class="doors">
    <button class="door" data-door="0"><span>🚪</span><b>DOOR 01</b><small>???</small></button>
    <button class="door" data-door="1"><span>🪐</span><b>DOOR 02</b><small>???</small></button>
    <button class="door" data-door="2"><span>🌌</span><b>DOOR 03</b><small>???</small></button>
  </div>
  <div class="door-result hidden" id="door-result"></div>
  <div class="meter-wrap"><div class="meter-label"><span>FRIENDSHIP POWER</span><b id="meter-number">0%</b></div><div class="meter"><span id="meter-fill"></span></div><p class="tiny-note">Scientific accuracy: absolutely zero. Emotional accuracy: suspiciously high.</p></div>
  <button class="primary" id="complete-mission" disabled>CLAIM MY CERTIFICATE <span>↗</span></button>
</section>
<section class="final panel hidden" id="final">
  <div class="eyebrow">MISSION COMPLETE · FRIENDSHIP STATUS: UNBREAKABLE</div><div class="certificate">✦</div>
  <p class="kicker">Officially certified by absolutely nobody</p><h2><?=h($name)?>,<br>friendship <span>renewed!</span></h2>
  <p class="intro">Your 2027 friendship contract is now active. Cancellation requests will be ignored with love.</p>
  <div class="stamp">CERTIFIED<br><b>FRIENDS FOR 2027</b><br><?=h($name)?> · ✧ ✦ ✧</div>
  <button class="primary" id="secret-surprise">ONE LAST THING… <span>↗</span></button><p class="tiny-note" id="last-message"></p>
</section>
<?php endif; ?>
</main>
<footer>MADE OF STARDUST, QUESTIONABLE HUMOUR & FRIENDSHIP <span>✦</span></footer>
<?php if ($authenticated && $hasName && $unlocked): ?>
<script>window.MIDNIGHT_CONFIG = <?=json_encode(['name'=>$name,'csrf'=>$csrf], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT)?>;</script>
<?php endif; ?>
<script src="assets/app.js"></script>
</body></html>
