<?php
// PHP receives the real POST request sent by index.html.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html', true, 303);
    exit;
}
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
date_default_timezone_set('Asia/Kolkata');
$errors = [];
$fields = [
    'name' => 'Customer name', 'email' => 'Email address', 'visit' => 'Date of visit',
    'overall' => 'Overall experience', 'food' => 'Food quality', 'service' => 'Service quality',
    'ambience' => 'Restaurant ambience', 'favourite' => 'Favourite part of your visit',
    'again' => 'Would you visit us again?', 'comments' => 'Additional comments',
    'suggestions' => 'Suggestions for improvement'
];
$data = [];
foreach ($fields as $key => $label) {
    $value = $_POST[$key] ?? '';
    if (!is_string($value) || !preg_match('//u', $value)) {
        $errors[] = "Invalid value for $label.";
        $value = '';
    }
    $data[$key] = trim($value);
}

// Validate again here because a client can bypass browser validation.
if (!preg_match('/^.{1,80}$/uD', $data['name'])) $errors[] = 'Enter a name of 1 to 80 characters.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 254) {
    $errors[] = 'Enter a valid email address.';
}
$date = DateTime::createFromFormat('!Y-m-d', str_replace("\0", '', $data['visit']));
if (!$date || $date->format('Y-m-d') !== $data['visit'] || $date > new DateTime('today') || $date->format('Y') === '0000') {
    $errors[] = 'Choose a real visit date up to today.';
}
$ratings = ['overall', 'food', 'service', 'ambience'];
foreach ($ratings as $key) {
    if (!in_array($data[$key], ['1','2','3','4','5'], true)) $errors[] = 'Choose 1 to 5 stars for ' . $fields[$key] . '.';
}
if (!in_array($data['favourite'], ['Food','Service','Ambience','Staff','Overall Experience'], true)) {
    $errors[] = 'Choose a favourite part of your visit.';
}
if (!in_array($data['again'], ['Yes','No'], true)) $errors[] = 'Choose Yes or No for visiting again.';
foreach (['comments', 'suggestions'] as $key) {
    // Browsers send textarea line breaks as CRLF. Count each as one.
    $data[$key] = str_replace("\r\n", "\n", $data[$key]);
    if (!preg_match('/^.{0,500}$/usD', $data[$key])) $errors[] = $fields[$key] . ' must fit within 500 characters.';
}
if ($errors) http_response_code(422);

// Escape all displayed text so that typed markup stays plain text.
function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $errors ? 'Check your feedback' : 'Your feedback' ?> · The Cozy Table</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><div class="mast"><span class="logo" aria-hidden="true">♡</span>The Cozy Table</div></header>
  <main class="paper receipt">
  <?php if ($errors): ?>
    <h1 class="receipt-title">Check your feedback</h1>
    <ul><?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul>
    <a class="button" href="index.html">Return to the form</a>
  <?php else: ?>
    <h1 class="receipt-title">Thank you, <em><?= escape($data['name']) ?></em>!</h1>
    <p>Thank you for sharing your experience with us! ♡</p>
    <section><h2 class="summary-title">Your feedback summary</h2>
      <dl>
      <?php foreach ($fields as $key => $label):
          $display = $data[$key];
          if (in_array($key, $ratings, true)) {
              $display = str_repeat('★', (int)$display) . '  (' . $display . '/5)';
          } elseif ($key === 'visit') {
              $display = $date->format('d M Y');
          } elseif ($display === '') {
              $display = '—';
          }
      ?>
        <div><dt><?= escape($label) ?></dt><dd><?= escape($display) ?></dd></div>
      <?php endforeach; ?>
      </dl>
    </section>
    <a class="button" href="index.html">Write another review</a>
  <?php endif; ?>
  </main>
  <footer><span aria-hidden="true">♡</span> The Cozy Table</footer>
</body></html>
