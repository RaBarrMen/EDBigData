<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
head('Gráfico: Hombres vs Mujeres');

// Consulta
$sql = "SELECT gender, COUNT(*) as total FROM employees GROUP BY gender";
$data = pdo()->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);

// Preparar datos para Chart.js
$labels = array_keys($data);
$values = array_values($data);
?>
<canvas id="chartGenero" width="400" height="200"></canvas>
<script>
const ctx1 = document.getElementById('chartGenero').getContext('2d');
new Chart(ctx1, {
  type: 'pie',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      data: <?= json_encode($values) ?>,
      backgroundColor: ['#3498db','#e74c3c']
    }]
  }
});
</script>
<?php foot(); ?>
