<?php
function getStudentsPage(PDO $pdo, int $page, int $perPage): array
{
    $offset = ($page - 1) * $perPage;
    $stmt = $pdo->prepare(
        "SELECT id, name, course, year_level FROM students ORDER BY id LIMIT :lim OFFSET :off"
    );
    $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$pdo = new PDO("mysql:host=localhost;dbname=school;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$perPage = 5;
$total = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$lastPage = max(1, (int) ceil($total / $perPage));

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
if ($page === false || $page === null || $page < 1) $page = 1;
if ($page > $lastPage) $page = $lastPage;

$rows = getStudentsPage($pdo, $page, $perPage);
?>
<table border="1">
  <tr><th>ID</th><th>Name</th><th>Course</th><th>Year</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int) $r['id'] ?></td>
      <td><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></td>
      <td><?= htmlspecialchars($r['course'], ENT_QUOTES, 'UTF-8') ?></td>
      <td><?= (int) $r['year_level'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">Previous</a><?php endif; ?>
<?php if ($page < $lastPage): ?><a href="?page=<?= $page + 1 ?>">Next</a><?php endif; ?>
