<!DOCTYPE html>
<html>
<head>
<title>Employee IMS — Diagnostics</title>
<style>
  body { font-family: sans-serif; padding: 40px; background: #f8faff; color: #1e293b; }
  h1   { font-size: 1.4rem; margin-bottom: 24px; }
  .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 16px; }
  .ok   { color: #16a34a; font-weight: 600; }
  .fail { color: #dc2626; font-weight: 600; }
  .warn { color: #d97706; font-weight: 600; }
  pre   { background: #f1f5f9; padding: 12px; border-radius: 8px; font-size: 0.85rem; overflow-x: auto; }
  table { border-collapse: collapse; width: 100%; }
  td, th { text-align: left; padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-size: 0.9rem; }
  th { color: #64748b; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
</style>
</head>
<body>
<h1>🔧 Employee IMS — Diagnostics</h1>

<!-- PHP Info -->
<div class="card">
  <h2>PHP</h2>
  <table>
    <tr><th>Check</th><th>Result</th></tr>
    <tr><td>PHP Version</td><td class="<?= version_compare(PHP_VERSION,'7.4','>=') ? 'ok' : 'fail' ?>"><?= PHP_VERSION ?></td></tr>
    <tr><td>PDO Extension</td><td class="<?= extension_loaded('pdo') ? 'ok' : 'fail' ?>"><?= extension_loaded('pdo') ? '✔ Loaded' : '✘ Missing' ?></td></tr>
    <tr><td>PDO MySQL Driver</td><td class="<?= extension_loaded('pdo_mysql') ? 'ok' : 'fail' ?>"><?= extension_loaded('pdo_mysql') ? '✔ Loaded' : '✘ Missing' ?></td></tr>
    <tr><td>Sessions</td><td class="<?= function_exists('session_start') ? 'ok' : 'fail' ?>"><?= function_exists('session_start') ? '✔ Available' : '✘ Missing' ?></td></tr>
    <tr><td>mod_rewrite available</td><td><?= function_exists('apache_get_modules') ? (in_array('mod_rewrite', apache_get_modules()) ? '<span class="ok">✔ Enabled</span>' : '<span class="fail">✘ Not enabled</span>') : '<span class="warn">⚠ Cannot detect (check Apache manually)</span>' ?></td></tr>
  </table>
</div>

<!-- DB Connection Tests -->
<div class="card">
  <h2>Database Connection Tests</h2>
  <table>
    <tr><th>Config</th><th>Result</th></tr>
    <?php
    $configs = [
        ['127.0.0.1', '8889', 'MAMP default (127.0.0.1:8889)'],
        ['127.0.0.1', '3306', 'Alternate (127.0.0.1:3306)'],
        ['localhost',  '8889', 'localhost:8889'],
        ['localhost',  '3306', 'localhost:3306'],
    ];
    $anyOk = false;
    foreach ($configs as [$host, $port, $label]):
        try {
            $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", 'root', 'root', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            echo "<tr><td>$label</td><td class='ok'>✔ Connected (use this!)</td></tr>";
            $anyOk = true;
        } catch (PDOException $e) {
            echo "<tr><td>$label</td><td class='fail'>✘ " . htmlspecialchars($e->getMessage()) . "</td></tr>";
        }
    endforeach;
    ?>
  </table>
</div>

<!-- DB exists check -->
<div class="card">
  <h2>Database <code>employee_ims</code></h2>
  <?php
  $dbFound = false;
  foreach ($configs as [$host, $port, $label]):
      try {
          $pdo = new PDO("mysql:host=$host;port=$port;dbname=employee_ims;charset=utf8mb4", 'root', 'root', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
          echo "<p class='ok'>✔ Database <code>employee_ims</code> found via $label</p>";
          // Check tables
          $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
          if ($tables) {
              echo "<pre>Tables: " . implode(', ', $tables) . "</pre>";
              $count = $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
              echo "<p class='ok'>✔ employees table has $count row(s)</p>";
          } else {
              echo "<p class='warn'>⚠ Connected but no tables found — did you run setup.sql?</p>";
          }
          $dbFound = true;
          break;
      } catch (PDOException $e) {}
  endforeach;
  if (!$dbFound) echo "<p class='fail'>✘ Database <code>employee_ims</code> not found on any config — run config/setup.sql in phpMyAdmin first.</p>";
  ?>
</div>

<!-- Server info -->
<div class="card">
  <h2>Server / Path Info</h2>
  <table>
    <tr><th>Variable</th><th>Value</th></tr>
    <tr><td>SCRIPT_NAME</td><td><code><?= htmlspecialchars($_SERVER['SCRIPT_NAME']) ?></code></td></tr>
    <tr><td>REQUEST_URI</td><td><code><?= htmlspecialchars($_SERVER['REQUEST_URI']) ?></code></td></tr>
    <tr><td>DOCUMENT_ROOT</td><td><code><?= htmlspecialchars($_SERVER['DOCUMENT_ROOT']) ?></code></td></tr>
    <tr><td>SERVER_SOFTWARE</td><td><code><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'n/a') ?></code></td></tr>
    <tr><td>__FILE__</td><td><code><?= htmlspecialchars(__FILE__) ?></code></td></tr>
  </table>
</div>

<p style="color:#94a3b8;font-size:0.8rem;margin-top:24px;">
  ⚠ Delete <code>test.php</code> after setup is complete.
</p>
</body>
</html>
