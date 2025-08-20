<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('1) Empleados – Datos básicos');

// Consulta 1: todos los empleados (básico)
$sql = "SELECT emp_no, first_name, last_name, gender, hire_date
        FROM employees
        ORDER BY emp_no limit 50";
$stmt = pdo()->query($sql);
$rows = $stmt->fetchAll();
?>
<table>
  <thead>
    <tr>
      <th>No. empleado</th>
      <th>Nombres</th>
      <th>Apellidos</th>
      <th>Género</th>
      <th>Fecha de contratación</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['emp_no']) ?></td>
      <td><?= htmlspecialchars($r['first_name']) ?></td>
      <td><?= htmlspecialchars($r['last_name']) ?></td>
      <td><?= htmlspecialchars($r['gender']) ?></td>
      <td><?= htmlspecialchars($r['hire_date']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php foot(); ?>
