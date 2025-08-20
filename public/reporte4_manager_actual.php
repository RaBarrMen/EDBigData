<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('4) Manager actual por departamento');

$sql = "SELECT d.dept_name,
               CONCAT(e.first_name,' ',e.last_name) AS manager,
               dm.from_date
        FROM departments d
        JOIN dept_manager dm ON dm.dept_no = d.dept_no AND dm.to_date = '9999-01-01'
        JOIN employees e     ON e.emp_no   = dm.emp_no
        ORDER BY d.dept_no";
$rows = pdo()->query($sql)->fetchAll();
?>
<table>
  <thead>
    <tr>
      <th>Departamento</th>
      <th>Manager actual</th>
      <th>Fecha inicio</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['dept_name']) ?></td>
      <td><?= htmlspecialchars($r['manager']) ?></td>
      <td><?= htmlspecialchars($r['from_date']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php foot(); ?>
