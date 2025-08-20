<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('5) Empleado mejor pagado por departamento');

// Subconsulta para obtener el salario máximo actual por depto
$sql = "
SELECT d.dept_name,
       e.emp_no,
       CONCAT(e.first_name,' ',e.last_name) AS nombre_completo,
       s.salary
FROM departments d
JOIN dept_emp de ON de.dept_no = d.dept_no AND de.to_date = '9999-01-01'
JOIN employees e ON e.emp_no   = de.emp_no
JOIN salaries s  ON s.emp_no   = e.emp_no AND s.to_date = '9999-01-01'
JOIN (
    SELECT de.dept_no, MAX(s.salary) AS max_sal
    FROM dept_emp de
    JOIN salaries s ON s.emp_no = de.emp_no AND s.to_date = '9999-01-01'
    WHERE de.to_date = '9999-01-01'
    GROUP BY de.dept_no
) mx ON mx.dept_no = de.dept_no AND mx.max_sal = s.salary
ORDER BY d.dept_no, e.emp_no;
";
$rows = pdo()->query($sql)->fetchAll();
?>
<table>
  <thead>
    <tr>
      <th>Departamento</th>
      <th>No. empleado</th>
      <th>Nombre completo</th>
      <th>Salario</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['dept_name']) ?></td>
      <td><?= htmlspecialchars($r['emp_no']) ?></td>
      <td><?= htmlspecialchars($r['nombre_completo']) ?></td>
      <td>$<?= number_format($r['salary'], 0) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php foot(); ?>
