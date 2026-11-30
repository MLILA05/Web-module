<?php
header('Cache-Control: no-store');

$periods = [
    '1' => 'Semester 1',
    '2' => 'Semester 2',
];
$method = $_SERVER['REQUEST_METHOD'];
$fullName = '';
$email = '';
$selectedPeriod = '';
$error = '';

if ($method === 'POST') {
    $fullName = is_string($_POST['full_name'] ?? null) ? trim($_POST['full_name']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $hasPassword = is_string($_POST['password'] ?? null) && trim($_POST['password']) !== '';

    if ($fullName === '' || strlen($fullName) > 480 ||
        strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$hasPassword) {
        http_response_code(400);
        $error = 'Enter a full name, a valid email address, and a sample password.';
    }
} elseif ($method === 'GET') {
    if (array_key_exists('semester', $_GET)) {
        $semester = $_GET['semester'];
        if (is_string($semester) && isset($periods[$semester])) {
            $selectedPeriod = $periods[$semester];
        } else {
            http_response_code(400);
            $error = 'Choose Semester 1 or Semester 2.';
        }
    }
} else {
    header('Allow: GET, POST');
    http_response_code(405);
    $error = 'This page accepts GET and POST requests.';
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registration result | Mavuno University</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body class="portal">
  <header class="site-header">
    <div class="header-content">
      <a class="brand" href="index.html"><span class="mark" aria-hidden="true">M</span> Mavuno University</a>
      <a href="registration.html">Back to registration</a>
    </div>
  </header>
  <main class="application">
    <section class="card confirmation">
      <p class="eyebrow">Admissions portal</p>
      <?php if ($error !== ''): ?>
        <h1>Check your request</h1>
        <p><?= escapeHtml($error) ?></p>
      <?php elseif ($method === 'POST'): ?>
        <h1>Registration details received</h1>
        <dl>
          <dt>Full name</dt>
          <dd><?= escapeHtml($fullName) ?></dd>
          <dt>Email address</dt>
          <dd><?= escapeHtml($email) ?></dd>
        </dl>
        <p class="muted">This demo does not save your details or create an account.</p>
        <a class="button" href="index.html">Continue to sign in</a>
      <?php else: ?>
        <h1>Semester lookup</h1>
        <?php if ($selectedPeriod !== ''): ?>
          <p>Selected semester: <strong><?= escapeHtml($selectedPeriod) ?></strong></p>
        <?php endif; ?>
      <?php endif; ?>
    </section>
    <form class="application-form card" action="registration-result.php" method="get">
      <div>
        <label for="lookup-semester">Try a GET request</label>
        <select id="lookup-semester" name="semester" required>
          <option value="" selected disabled>Choose a semester</option>
          <?php foreach ($periods as $value => $label): ?>
            <option value="<?= escapeHtml((string) $value) ?>"><?= escapeHtml($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit">Show semester</button>
    </form>
  </main>
</body>
</html>
