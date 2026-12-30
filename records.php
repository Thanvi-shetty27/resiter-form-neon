<?php
require "lib.php";
$records = load_records();

// download the public columns as a CSV file
if (isset($_GET["export"])) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=registrations.csv");
    $out = fopen("php://output", "w");
    fputcsv($out, ["ID", "Name", "Branch", "Semester", "Date"], ",", '"', "");
    foreach ($records as $r) fputcsv($out, [$r["id"], $r["name"], $r["branch"], $r["semester"], $r["date"]], ",", '"', "");
    exit;
}
$counts = array_count_values(array_column($records, "branch"));

page_top("Registrations"); ?>
<section class="card">
  <h1>Registered students</h1>
  <div class="stats">
    <div><b><?= count($records) ?></b>Total</div>
    <?php foreach ($counts as $branch => $n): ?><div><b><?= $n ?></b><?= h($branch) ?></div><?php endforeach; ?>
  </div>
  <div class="tools">
    <input id="search" type="search" placeholder="Search name or ID" aria-label="Search">
    <select id="filter" aria-label="Branch"><option value="">All branches</option>
      <?php foreach (BRANCHES as $b) echo "<option>" . h($b) . "</option>"; ?></select>
    <a class="btn" href="records.php?export=csv">Download CSV</a>
  </div>
  <div class="scroll"><table id="list">
    <thead><tr><th>ID</th><th>Name</th><th>Branch</th><th>Sem</th><th>Date</th></tr></thead>
    <tbody>
    <?php foreach ($records as $r): ?>
      <tr data-branch="<?= h($r["branch"]) ?>"><td><?= h($r["id"]) ?></td><td><?= h($r["name"]) ?></td><td><?= h($r["branch"]) ?></td><td><?= h($r["semester"]) ?></td><td><?= h($r["date"]) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php if (!$records) echo "<p>No registrations yet.</p>"; ?>
</section>
<?php page_end();
