<?php
require_once __DIR__.'/../config.php';

function handle_post() {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
  header('Content-Type: application/json; charset=utf-8');
  try {
    $name = trim($_POST['name'] ?? '');
    $hours = (int)($_POST['workload_hours'] ?? 0);
    $syllabus = trim($_POST['syllabus'] ?? '');

    if ($name === '' || $hours <= 0) {
      echo json_encode(['ok'=>false,'message'=>'Preencha nome e carga horária válida.']);
      exit;
    }

    $pdo = pdo_conn();
    $stmt = $pdo->prepare('INSERT INTO courses (name, workload_hours, syllabus) VALUES (?,?,?)');
    $stmt->execute([$name, $hours, $syllabus]);

    echo json_encode(['ok'=>true,'message'=>'Curso criado com sucesso!']);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'message'=>'Erro ao criar curso.']);
  }
  exit;
}

handle_post();

function page_content() {
  $pdo = pdo_conn();
  $courses = $pdo->query('SELECT * FROM courses ORDER BY id DESC')->fetchAll();
?>
<div class="card">
  <h2>Cadastrar curso</h2>
  <form id="courseForm" method="post" action="<?php echo e(base_url('/admin/create_course.php')); ?>">
    <div class="input-row">
      <div>
        <label for="name">Nome do curso</label>
        <input type="text" id="name" name="name" required placeholder="Ex.: Introdução a HTML e CSS">
      </div>
      <div>
        <label for="workload_hours">Carga horária (horas)</label>
        <input type="number" id="workload_hours" name="workload_hours" min="1" required>
      </div>
    </div>
    <div style="margin-top:12px">
      <label for="syllabus">Ementa</label>
      <textarea id="syllabus" name="syllabus" placeholder="Ementa resumida do curso (opcional)"></textarea>
    </div>
    <div class="button-row" style="margin-top:12px">
      <button type="submit">Salvar curso</button>
      <a class="btn" href="<?php echo e(base_url('/admin/issue_certificate.php')); ?>">Ir para emissão</a>
    </div>
  </form>
</div>

<div class="card" style="margin-top:16px">
  <h2>Cursos cadastrados</h2>
  <?php if (!$courses): ?>
    <div class="notice">Nenhum curso cadastrado.</div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Carga</th>
          <th>Criado em</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td><?php echo (int)$c['id']; ?></td>
            <td><?php echo e($c['name']); ?></td>
            <td><?php echo (int)$c['workload_hours']; ?>h</td>
            <td><?php echo e($c['created_at']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<script>
  bindAjaxForm('#courseForm', {
    onSuccess: (res, form) => {
      if (res.ok) {
        toast(res.message);
        setTimeout(()=> window.location.reload(), 700);
      } else {
        toast(res.message || 'Falha.', 'error');
      }
    }
  });
</script>
<?php }

require_once __DIR__.'/_layout.php';
?>
