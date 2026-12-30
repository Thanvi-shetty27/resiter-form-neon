<?php
require "lib.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: index.html"); exit; }

$labels = ["name" => "Full name", "email" => "Email", "phone" => "Phone", "dob" => "Date of birth",
    "gender" => "Gender", "usn" => "USN", "branch" => "Branch", "semester" => "Semester",
    "address" => "Address", "city" => "City", "pincode" => "PIN code"];
$d = [];
foreach ($labels as $key => $label) $d[$key] = trim((string)($_POST[$key] ?? ""));
$d["usn"] = strtoupper($d["usn"]);
$skills = array_values(array_intersect(SKILLS, (array)($_POST["skills"] ?? [])));

// server-side validation
$errors = [];
if (!preg_match('/^[A-Za-z .]{2,60}$/', $d["name"])) $errors[] = "Name: use letters, spaces and dots.";
if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Email is not valid.";
if (!preg_match('/^[0-9]{10}$/', $d["phone"])) $errors[] = "Phone must be 10 digits.";
if (!$d["dob"] || $d["dob"] > date("Y-m-d", strtotime("-15 years"))) $errors[] = "Age must be at least 15.";
if (!in_array($d["gender"], ["Female", "Male", "Other"])) $errors[] = "Select a gender.";
if (!preg_match('/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/', $d["usn"])) $errors[] = "USN format is wrong.";
if (!in_array($d["branch"], BRANCHES)) $errors[] = "Select a branch.";
if (!preg_match('/^[1-8]$/', $d["semester"])) $errors[] = "Semester must be 1 to 8.";
if (strlen($d["address"]) < 5) $errors[] = "Address is too short.";
if (!preg_match('/^[A-Za-z .]{2,50}$/', $d["city"])) $errors[] = "Enter a valid city.";
if (!preg_match('/^[1-9][0-9]{5}$/', $d["pincode"])) $errors[] = "PIN code must be 6 digits.";

$records = load_records();
foreach ($records as $r) {
    if ($r["usn"] === $d["usn"]) { $errors[] = "This USN is already registered."; break; }
}

if (!$errors) {
    $id = "REG-" . str_pad(count($records) + 1, 4, "0", STR_PAD_LEFT);
    $records[] = ["id" => $id, "usn" => $d["usn"], "name" => $d["name"], "branch" => $d["branch"],
                  "semester" => $d["semester"], "date" => date("d M Y")];
    save_records($records);
}

page_top("Registration result");
if ($errors): ?>
  <section class="card">
    <h1>Please fix these</h1>
    <ul><?php foreach ($errors as $e) echo "<li>" . h($e) . "</li>"; ?></ul>
    <a class="btn" href="javascript:history.back()">Go back</a>
  </section>
<?php else: ?>
  <section class="card">
    <div class="idcard">
      <span class="avatar"><?= h(strtoupper($d["name"][0])) ?></span>
      <div><h1><?= h($d["name"]) ?></h1><p><?= h($id) ?> | <?= h($d["usn"]) ?> | <?= h($d["branch"]) ?></p></div>
    </div>
    <p class="ok">Registration successful.</p>
    <table>
      <?php foreach ($labels as $key => $label): ?>
        <tr><th><?= $label ?></th><td><?= nl2br(h($d[$key])) ?></td></tr>
      <?php endforeach; ?>
      <tr><th>Skills</th><td><?= h(implode(", ", $skills) ?: "None selected") ?></td></tr>
    </table>
    <p class="actions"><button type="button" class="btn" id="print">Print slip</button>
      <a class="btn alt" href="records.php">View registrations</a></p>
  </section>
<?php endif;
page_end();
