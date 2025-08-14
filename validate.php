<?php
require_once __DIR__.'/config.php';

$pdo = pdo_conn();

$code = strtoupper(preg_replace('/[^A-Z0-9]/i','', get('code')));
$cert = null;
if ($code) {
  $stmt = $pdo->prepare('SELECT c.code, c.status, c.hours, c.issue_date, c.issuer_name, c.issuer_title, s.full_name, s.email, crs.name AS course_name FROM certificates c INNER JOIN students s ON s.id=c.student_id INNER JOIN courses crs ON crs.id=c.course_id WHERE c.code = ?');
  $stmt->execute([$code]);
  $cert = $stmt->fetch();
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Validação de Certificado</title>
  <link rel="stylesheet" href="<?php echo e(base_url('/public/css/style.css')); ?>">
</head>
<body>
  <div class="container">
    <header class="header">
      <h1>Validação de Certificado</h1>
      <nav class="nav">
        <a href="<?php echo e(base_url('/admin/create_course.php')); ?>">Admin</a>
      </nav>
    </header>

    <div class="card">
      <h2>Consultar certificado</h2>
      <form method="get" action="<?php echo e(base_url('/validate.php')); ?>" class="input-row" style="align-items:flex-end">
        <div>
          <label for="code">Código do certificado</label>
          <input type="text" id="code" name="code" placeholder="Ex.: ABC123XYZ" value="<?php echo e($code); ?>">
        </div>
        <div>
          <button type="submit">Validar</button>
        </div>
      </form>
    </div>

    <?php if ($code): ?>
      <div class="card" style="margin-top:16px">
        <?php if ($cert): ?>
          <?php if ($cert['status']==='valid'): ?>
            <div class="notice success">Certificado válido.</div>
          <?php else: ?>
            <div class="notice error">Certificado revogado.</div>
          <?php endif; ?>
          <div style="margin-top:12px">
            <div><strong>Aluno:</strong> <?php echo e($cert['full_name']); ?> <?php if($cert['email']) echo '(' . e($cert['email']) . ')'; ?></div>
            <div><strong>Curso:</strong> <?php echo e($cert['course_name']); ?> (<?php echo (int)$cert['hours']; ?> horas)</div>
            <div><strong>Data de emissão:</strong> <?php echo date('d/m/Y', strtotime($cert['issue_date'])); ?></div>
            <div><strong>Assinatura:</strong> <?php echo e($cert['issuer_name']); ?> — <?php echo e($cert['issuer_title']); ?></div>
            <div style="margin-top:10px"><a class="btn" href="<?php echo e(base_url('/certificate.php?code=' . urlencode($cert['code']))); ?>" target="_blank">Visualizar certificado</a></div>
          </div>
        <?php else: ?>
          <div class="notice error">Nenhum certificado encontrado com este código.</div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <footer class="footer">
      <p>&copy; <?php echo date('Y'); ?> <?php echo e(ORG_NAME); ?></p>
    </footer>
  </div>
</body>
</html>
