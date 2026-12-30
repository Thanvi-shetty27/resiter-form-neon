<?php
// shared helpers used by register.php and records.php
const BRANCHES = ["Computer Science", "Information Science", "Electronics", "Mechanical", "Civil"];
const SKILLS = ["HTML", "CSS", "JavaScript", "PHP", "Java", "Python"];
const DATA_FILE = __DIR__ . "/data.php";

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

// data.php starts with exit, so visitors cannot read it in the browser
function load_records() {
    if (!file_exists(DATA_FILE)) return [];
    $lines = file(DATA_FILE);
    return json_decode($lines[1] ?? "[]", true) ?: [];
}
function save_records($records) {
    file_put_contents(DATA_FILE, "<?php exit; ?>\n" . json_encode($records), LOCK_EX);
}
function page_top($title) {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . h($title) . '</title><link rel="stylesheet" href="style.css"></head><body>'
       . '<nav><b>Student Portal</b><span><a href="index.html">Register</a><a href="records.php">Registrations</a>'
       . '<button type="button" id="theme">Dark / Light</button></span></nav>'
       . '<header class="hero"><h1>Student Registration 2026&ndash;27</h1><small>PESITM, Shivamogga | Web Technology Lab project</small></header><main>';
}
function page_end() {
    echo '</main><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="script.js"></script></body></html>';
}
