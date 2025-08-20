<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('3) Salario actual de empleados vigentes');

// Empleado vigente = con relación activa en dept_emp
$sql = "SELECT e.emp_no,
               CONCAT(e.first_name,' ',e.last_name) AS nombre_completo,
               s.salary
        FROM employees e
        JOIN dept_emp de ON de.emp_no = e.emp_no AND de.to_date = '9999-01-01'
        JOIN salaries s  ON s.emp_no  = e.emp_no AND s.to_date  = '9999-01-01'
        ORDER BY e.emp_no limit 50";
$rows = pdo()->query($sql)->fetchAll();
?>
<table>
  <thead>
    <tr>
      <th>No. empleado</th>
      <th>Nombre completo</th>
      <th>Salario actual</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['emp_no']) ?></td>
      <td><?= htmlspecialchars($r['nombre_completo']) ?></td>
      <td>$<?= number_format($r['salary'], 0) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php foot(); ?>
