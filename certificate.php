<?php
require_once __DIR__.'/config.php';

$code = get('code');
$pdo = pdo_conn();

$stmt = $pdo->prepare('SELECT c.code, c.hours, c.issue_date, c.issuer_name, c.issuer_title, c.status, s.full_name, s.email, crs.name AS course_name FROM certificates c INNER JOIN students s ON s.id = c.student_id INNER JOIN courses crs ON crs.id = c.course_id WHERE c.code = ? LIMIT 1');
$stmt->execute([$code]);
$cert = $stmt->fetch();

if (!$cert) {
  http_response_code(404);
  echo '<!doctype html><meta charset="utf-8"><div style="padding:24px;font-family:sans-serif">Certificado não encontrado.</div>'; exit;
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Certificado <?php echo e($cert['code']); ?></title>
  <link rel="stylesheet" href="<?php echo e(base_url('/public/css/style.css')); ?>">
</head>
<body class="certificate-wrapper">
  <div class="no-print" style="padding:16px; text-align:center; background:#0b1324; color:#e5e7eb; border-bottom:1px solid #334155;">
    <a class="btn" href="<?php echo e(base_url('/validate.php?code=' . urlencode($cert['code']))); ?>" target="_blank">Validar</a>
    <button onclick="window.print()">Imprimir / Salvar como PDF</button>
  </div>

  <div class="cert-container">
    <div class="cert-card">
      <div class="cert-border"></div>
      <div class="cert-header">
        <div><img src="<?php echo e(base_url(ORG_LOGO)); ?>" alt="Logo" style="height:64px"></div>
        <div class="cert-title">CERTIFICADO</div>
        <div style="text-align:right">
          <div style="font-size:12px; color:#4b5563;">Código</div>
          <div style="font-weight:800;">#<?php echo e($cert['code']); ?></div>
        </div>
      </div>

      <div class="cert-subtitle">Este certificado confirma a participação/conclusão do curso abaixo.</div>

      <div class="cert-content">
        <p>Conferimos a</p>
        <div class="cert-name"><?php echo e($cert['full_name']); ?></div>
        <p>pela conclusão do curso <span class="cert-course">"<?php echo e($cert['course_name']); ?>"</span>, totalizando <strong><?php echo (int)$cert['hours']; ?> horas</strong>, em <?php echo date('d/m/Y', strtotime($cert['issue_date'])); ?>.</p>
        <p>Emissão por <?php echo e($cert['issuer_name']); ?> — <?php echo e($cert['issuer_title']); ?>.</p>
      </div>

      <div class="cert-footer">
        <div class="sign-block">
          <div class="sign-line"></div>
          <div><?php echo e($cert['issuer_name']); ?></div>
          <div style="font-size:12px; color:#4b5563;"><?php echo e($cert['issuer_title']); ?></div>
        </div>
        <div>
          <?php $qrUrl = 'https://chart.googleapis.com/chart?chs=180x180&cht=qr&chl=' . urlencode(abs_url('/validate.php?code='.$cert['code'])); ?>
          <img class="qr" src="<?php echo e($qrUrl); ?>" alt="QR Code">
          <div style="font-size:12px; color:#4b5563; text-align:center; margin-top:6px;">Validação</div>
        </div>
      </div>

      <div style="margin-top:18px; font-size:12px; color:#6b7280;">
        Emitido por <?php echo e(ORG_NAME); ?> — <?php echo e(ORG_SITE); ?>
      </div>
    </div>
  </div>
</body>
</html>
