<?php

header('Content-Type: application/json');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed.']);
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$usn = trim((string) ($_POST['usn'] ?? ''));
$department = trim((string) ($_POST['department'] ?? ''));
$year = trim((string) ($_POST['year'] ?? ''));
$gender = trim((string) ($_POST['gender'] ?? ''));
$interests = $_POST['interest'] ?? [];

$departments = ['CSE', 'ISE', 'ECE', 'EEE', 'Mechanical', 'Civil', 'Other'];
$years = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
$genders = ['Male', 'Female', 'Prefer not to say'];
$allowedInterests = ['Artificial Intelligence', 'Web Development', 'Both'];

if (!is_array($interests)) {
    $interests = [];
}

$interests = array_values(array_unique(array_map(
    static fn($interest): string => trim((string) $interest),
    $interests
)));

$errors = [];

if ($name === '') {
    $errors['name'] = 'Name is required.';
}
if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'A valid email is required.';
}
if ($usn === '') {
    $errors['usn'] = 'USN / College ID is required.';
}
if (!in_array($department, $departments, true)) {
    $errors['department'] = 'A valid department is required.';
}
if (!in_array($year, $years, true)) {
    $errors['year'] = 'A valid year is required.';
}
if (!in_array($gender, $genders, true)) {
    $errors['gender'] = 'A valid gender is required.';
}
if ($interests === [] || count(array_diff($interests, $allowedInterests)) > 0) {
    $errors['interest'] = 'Select at least one valid area of interest.';
}

if ($errors !== []) {
    respond(422, ['ok' => false, 'errors' => $errors]);
}

$record = [
    'timestamp' => gmdate('c'),
    'name' => $name,
    'email' => $email,
    'usn' => $usn,
    'department' => $department,
    'year' => $year,
    'gender' => $gender,
    'interests' => $interests
];

$storageDirectory = __DIR__ . '/storage';
$storageFile = $storageDirectory . '/submissions.jsonl';

if (!is_dir($storageDirectory) && !mkdir($storageDirectory, 0775, true) && !is_dir($storageDirectory)) {
    respond(500, ['ok' => false, 'error' => 'Storage directory could not be created.']);
}

$line = json_encode($record, JSON_UNESCAPED_SLASHES) . PHP_EOL;
if (file_put_contents($storageFile, $line, FILE_APPEND | LOCK_EX) === false) {
    respond(500, ['ok' => false, 'error' => 'Submission could not be saved.']);
}

// Copy to Google Sheets. The local file above stays as a fallback if this fails.
$sheetUrl = getenv('SHEETS_WEBHOOK_URL');
if ($sheetUrl) {
    $curl = curl_init($sheetUrl);
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $line,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    $reply = json_decode((string) curl_exec($curl), true);
    if (($reply['ok'] ?? false) !== true) {
        error_log('Google Sheets write failed: HTTP ' . curl_getinfo($curl, CURLINFO_HTTP_CODE));
    }
} else {
    error_log('SHEETS_WEBHOOK_URL is not set; registration saved locally only.');
}

respond(200, ['ok' => true, 'record' => $record]);
