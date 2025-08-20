<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('Gráfico: Top 10 empleados mejor pagados');

// Consulta
$sql = "SELECT CONCAT(e.first_name,' ',e.last_name) AS nombre, s.salary
        FROM employees e
        JOIN salaries s ON e.emp_no = s.emp_no AND s.to_date='9999-01-01'
        ORDER BY s.salary DESC
        LIMIT 10";
$rows = pdo()->query($sql)->fetchAll();
$labels = array_column($rows, 'nombre');
$values = array_column($rows, 'salary');
?>
<canvas id="chartTop10" width="600" height="400"></canvas>
<script>
const ctx2 = document.getElementById('chartTop10').getContext('2d');
new Chart(ctx2, {
  type: 'bar',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      label: 'Salario',
      data: <?= json_encode($values) ?>,
      backgroundColor: '#1abc9c'
    }]
  },
  options: {
    indexAxis: 'y',
    scales: {
      x: { beginAtZero: true }
    }
  }
});
</script>
<?php foot(); ?>
