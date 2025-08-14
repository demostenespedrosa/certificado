<?php
require_once __DIR__.'/../config.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Certificados</title>
  <link rel="stylesheet" href="<?php echo e(base_url('/public/css/style.css')); ?>">
</head>
<body>
  <div class="container">
    <header class="header">
      <h1>Admin - Certificados</h1>
      <nav class="nav">
        <a href="<?php echo e(base_url('/admin/create_course.php')); ?>">Cursos</a>
        <a href="<?php echo e(base_url('/admin/issue_certificate.php')); ?>">Emitir certificado</a>
        <a href="<?php echo e(base_url('/validate.php')); ?>" target="_blank">Validar</a>
      </nav>
    </header>
    <main>
      <!-- page content start -->
      <?php if (function_exists('page_content')) page_content(); ?>
      <!-- page content end -->
    </main>
    <footer class="footer">
      <p>&copy; <?php echo date('Y'); ?> <?php echo e(ORG_NAME); ?> — <a href="<?php echo e(ORG_SITE); ?>" target="_blank" style="color:#a7f3d0; text-decoration:none;">Site</a></p>
    </footer>
  </div>
  <script src="<?php echo e(base_url('/public/js/main.js')); ?>"></script>
</body>
</html>
