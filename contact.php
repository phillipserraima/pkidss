<?php
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  echo json_encode(["ok" => false]);
  exit;
}

$raw = file_get_contents("php://input");
$data = json_decode($raw ?: "", true);
if (!is_array($data)) {
  $data = $_POST;
}

$email = isset($data["email"]) ? trim((string) $data["email"]) : "";
$message = isset($data["message"]) ? trim((string) $data["message"]) : "";
$email = str_replace(["\r", "\n"], "", $email);
$message = str_replace("\0", "", $message);

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 2 || strlen($message) > 4000) {
  http_response_code(400);
  echo json_encode(["ok" => false, "error" => "invalid"]);
  exit;
}

$to = "work@pkidss.studio";
$subject = "PKIDSS contact";
$body = "From: {$email}\n\n{$message}";
$headers = implode("\r\n", [
  "From: {$to}",
  "Reply-To: {$email}",
  "Content-Type: text/plain; charset=UTF-8",
]);

if (!mail($to, $subject, $body, $headers)) {
  http_response_code(502);
  echo json_encode(["ok" => false, "error" => "mail"]);
  exit;
}

echo json_encode(["ok" => true]);
