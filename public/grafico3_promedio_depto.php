<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('Gráfico: Promedio de salarios por departamento');

// Consulta
$sql = "SELECT d.dept_name, AVG(s.salary) AS promedio
        FROM departments d
        JOIN dept_emp de ON d.dept_no = de.dept_no AND de.to_date='9999-01-01'
        JOIN salaries s ON s.emp_no = de.emp_no AND s.to_date='9999-01-01'
        GROUP BY d.dept_name
        ORDER BY d.dept_name";
$rows = pdo()->query($sql)->fetchAll();
$labels = array_column($rows, 'dept_name');
$values = array_column($rows, 'promedio');
?>
<canvas id="chartDepto" width="600" height="400"></canvas>
<script>
const ctx3 = document.getElementById('chartDepto').getContext('2d');
new Chart(ctx3, {
  type: 'bar',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      label: 'Promedio de salario',
      data: <?= json_encode($values) ?>,
      backgroundColor: '#3498db'
    }]
  },
  options: {
    scales: {
      y: { beginAtZero: true }
    }
  }
});
</script>
<?php foot(); ?>
