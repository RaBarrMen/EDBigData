<?php
function head($titulo = 'Employees Dashboard') { ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($titulo) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <a href="index.php" style="display:block;text-align:center;background:#e74c3c;color:#fff;padding:10px 0;border-radius:6px;font-weight:600;">
  Inicio
</a>
    <h2>📊 Reportes</h2>
    <a href="reporte1_empleados.php">Empleados</a>
    <a href="reporte2_vigentes_por_depto.php">Vigentes por departamento</a>
    <a href="reporte3_salario_actual.php">Salario actual</a>
    <a href="reporte4_manager_actual.php">Manager por depto</a>
    <a href="reporte5_mejor_pagado.php">Mejor pagado por depto</a>
    <h2>📈 Gráficos</h2>
    <a href="grafico1_genero.php">Hombres vs Mujeres</a>
    <a href="grafico2_top10.php">Top 10 mejor pagados</a>
    <a href="grafico3_promedio_depto.php">Promedio salario por depto</a>
  </aside>
  <main class="content">
    <header>
      <h1><?= htmlspecialchars($titulo) ?></h1>
    </header>
<?php }

function foot() { ?>
  </main>
</div>
<footer>
  <p>© <?= date('Y') ?> - Employees Dashboard</p>
</footer>
</body>
</html>
<?php }
