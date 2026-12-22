<?php
// POST: join the queue.  GET: how many people are in the queue.
require_once __DIR__ . "/db.php";
$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $count = $db->query("SELECT COUNT(*) AS n FROM waitlist")->fetch_assoc()["n"];
    answer(200, ["data" => ["count" => $count]]);
}
if ($method !== "POST") answer(405, ["error" => "Method not allowed"]);

$name  = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$role  = $_POST["role"] ?? "";
$city  = trim($_POST["city"] ?? "") ?: null;

if ($name === "" || mb_strlen($name) > 100)  answer(422, ["error" => "Please enter your name"]);
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254)
    answer(422, ["error" => "Please enter a valid email"]);
$roles = ["business_owner", "freelancer", "engineer", "researcher", "student", "creative"];
if (!in_array($role, $roles, true)) answer(422, ["error" => "Choose what describes you best"]);
if (mb_strlen($city ?? "") > 80) answer(422, ["error" => "City is too long"]);
if (($_POST["consent"] ?? "") !== "1") answer(422, ["error" => "Please accept to be contacted"]);

try {
    $stmt = $db->prepare("INSERT INTO waitlist (name, email, role, city) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $role, $city);
    $stmt->execute();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) answer(409, ["error" => "This email is already in the queue"]);
    throw $e;
}
// position = how many rows have an id up to the new one
$id = $db->insert_id;
$stmt = $db->prepare("SELECT COUNT(*) AS n FROM waitlist WHERE id <= ?");
$stmt->bind_param("i", $id);
$stmt->execute();
answer(201, ["data" => ["position" => $stmt->get_result()->fetch_assoc()["n"]]]);
