<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('2) Empleados vigentes por departamento');

// Cargar lista de departamentos para el selector
$deps = pdo()->query("SELECT dept_no, dept_name FROM departments ORDER BY dept_no")->fetchAll();

$deptNo = $_GET['dept_no'] ?? ($deps[0]['dept_no'] ?? '');
$rows = [];

if ($deptNo !== '') {
    // Empleados vigentes = registros en dept_emp con to_date = '9999-01-01'
    $sql = "SELECT e.emp_no,
                   CONCAT(e.first_name,' ',e.last_name) AS nombre_completo,
                   d.dept_name
            FROM employees e
            JOIN dept_emp de ON de.emp_no = e.emp_no AND de.to_date = '9999-01-01'
            JOIN departments d ON d.dept_no = de.dept_no
            WHERE d.dept_no = :dept
            ORDER BY e.emp_no";
    $stmt = pdo()->prepare($sql);
    $stmt->execute([':dept' => $deptNo]);
    $rows = $stmt->fetchAll();
}
?>
<form method="get">
  <label>Departamento:
    <select name="dept_no">
      <?php foreach ($deps as $d): ?>
        <option value="<?= htmlspecialchars($d['dept_no']) ?>" <?= $deptNo===$d['dept_no']?'selected':'' ?>>
          <?= htmlspecialchars($d['dept_no'].' - '.$d['dept_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <button type="submit">Consultar</button>
</form>

<?php if ($deptNo !== ''): ?>
<table>
  <thead>
    <tr>
      <th>No. empleado</th>
      <th>Nombre completo</th>
      <th>Departamento</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['emp_no']) ?></td>
      <td><?= htmlspecialchars($r['nombre_completo']) ?></td>
      <td><?= htmlspecialchars($r['dept_name']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php foot(); ?>
