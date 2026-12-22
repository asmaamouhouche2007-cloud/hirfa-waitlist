<?php
// See the collected data: http://localhost/hirfa-waitlist/admin.php  (add ?csv=1 to download)
const ADMIN_USER = "admin";
const ADMIN_PASSWORD = "change-me";   // CHANGE THIS before sharing the site

$u = $_SERVER["PHP_AUTH_USER"] ?? ""; $p = $_SERVER["PHP_AUTH_PW"] ?? "";
if (!hash_equals(ADMIN_USER, $u) || !hash_equals(ADMIN_PASSWORD, $p)) {
    header('WWW-Authenticate: Basic realm="HIRFA admin"');
    http_response_code(401); exit("Sign in required");
}
$db = new mysqli("localhost", "root", "", "hirfa_waitlist");
$rows = $db->query("SELECT id, name, email, role, city, created_at FROM waitlist ORDER BY id")
           ->fetch_all(MYSQLI_ASSOC);

if (isset($_GET["csv"])) {
    header("Content-Type: text/csv; charset=utf-8");
    header('Content-Disposition: attachment; filename="hirfa-waitlist.csv"');
    $out = fopen("php://output", "w");
    fwrite($out, "\xEF\xBB\xBF");                       // Excel reads accents correctly
    fputcsv($out, ["position", "name", "email", "role", "city", "joined_at"]);
    foreach ($rows as $r) fputcsv($out, [$r["id"], $r["name"], $r["email"], $r["role"], $r["city"], $r["created_at"]]);
    exit;
}
$h = fn($v) => htmlspecialchars((string) $v);
?><!DOCTYPE html><html lang="en"><meta charset="utf-8"><title>HIRFA waitlist</title>
<body style="font-family:system-ui;margin:2rem"><h1><?= count($rows) ?> in the queue</h1>
<p><a href="?csv=1">Download CSV</a></p>
<table border="1" cellpadding="6" style="border-collapse:collapse">
<tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>City</th><th>Joined</th></tr>
<?php foreach ($rows as $r): ?><tr><?php foreach ($r as $v): ?><td><?= $h($v) ?></td><?php endforeach ?></tr>
<?php endforeach ?></table></body></html>
