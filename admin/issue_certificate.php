<?php
require_once __DIR__.'/../config.php';

function handle_post() {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
  header('Content-Type: application/json; charset=utf-8');

  try {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course_id = (int)($_POST['course_id'] ?? 0);
    $hours = (int)($_POST['hours'] ?? 0);
    $issue_date = trim($_POST['issue_date'] ?? '');
    $issuer_name = trim($_POST['issuer_name'] ?? '');
    $issuer_title = trim($_POST['issuer_title'] ?? '');

    if ($full_name === '' || $course_id <= 0 || $hours <= 0 || $issue_date === '' || $issuer_name === '' || $issuer_title === '') {
      echo json_encode(['ok'=>false,'message'=>'Preencha todos os campos obrigatórios.']);
      exit;
    }

    $pdo = pdo_conn();
    $pdo->beginTransaction();

    // Insere/altera estudante
    $studentId = null;
    if ($email !== '') {
      $st = $pdo->prepare('SELECT id FROM students WHERE email = ? LIMIT 1');
      $st->execute([$email]);
      $row = $st->fetch();
      if ($row) {
        $studentId = (int)$row['id'];
        // Atualiza nome caso tenha mudado
        $upd = $pdo->prepare('UPDATE students SET full_name = ? WHERE id = ?');
        $upd->execute([$full_name, $studentId]);
      } else {
        $ins = $pdo->prepare('INSERT INTO students (full_name, email) VALUES (?, ?)');
        $ins->execute([$full_name, $email]);
        $studentId = (int)$pdo->lastInsertId();
      }
    } else {
      // Sem email, cria um aluno novo (duplicatas possíveis por nome)
      $ins = $pdo->prepare('INSERT INTO students (full_name, email) VALUES (?, NULL)');
      $ins->execute([$full_name]);
      $studentId = (int)$pdo->lastInsertId();
    }

    // Garante que o curso existe
    $ck = $pdo->prepare('SELECT id, workload_hours FROM courses WHERE id = ?');
    $ck->execute([$course_id]);
    if (!$ck->fetch()) {
      throw new Exception('Curso inválido.');
    }

    // Gera código único e insere certificado
    $code = null;
    $tries = 0;
    do {
      $tries++;
      if ($tries > 5) throw new Exception('Falha ao gerar código único.');
      $tmp = generate_unique_code(12);
      $uq = $pdo->prepare('SELECT id FROM certificates WHERE code = ?');
      $uq->execute([$tmp]);
      if (!$uq->fetch()) { $code = $tmp; }
    } while (!$code);

    $insc = $pdo->prepare("INSERT INTO certificates (code, student_id, course_id, hours, issue_date, issuer_name, issuer_title, status) VALUES (?,?,?,?,?,?,?,'valid')");
    $insc->execute([$code, $studentId, $course_id, $hours, $issue_date, $issuer_name, $issuer_title]);

    $pdo->commit();

    $link = base_url('/certificate.php?code=' . urlencode($code));
    echo json_encode(['ok'=>true,'message'=>'Certificado emitido com sucesso!','code'=>$code,'link'=>$link]);
  } catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
    http_response_code(500);
    echo json_encode(['ok'=>false,'message'=>'Erro ao emitir certificado.']);
  }
  exit;
}

handle_post();

function page_content() {
  $pdo = pdo_conn();
  $courses = $pdo->query('SELECT id, name, workload_hours FROM courses ORDER BY name ASC')->fetchAll();
?>
<div class="card">
  <h2>Emissão manual de certificado</h2>
  <form id="certForm" method="post" action="<?php echo e(base_url('/admin/issue_certificate.php')); ?>">
    <div class="input-row">
      <div>
        <label for="full_name">Nome do aluno</label>
        <input type="text" id="full_name" name="full_name" required placeholder="Nome completo">
      </div>
      <div>
        <label for="email">E-mail (opcional)</label>
        <input type="email" id="email" name="email" placeholder="aluno@exemplo.com">
      </div>
    </div>

    <div class="input-row" style="margin-top:12px">
      <div>
        <label for="course_id">Curso</label>
        <select id="course_id" name="course_id" required>
          <option value="">Selecione</option>
          <?php foreach ($courses as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>" data-hours="<?php echo (int)$c['workload_hours']; ?>"><?php echo e($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="hours">Carga horária</label>
        <input type="number" id="hours" name="hours" min="1" required>
      </div>
    </div>

    <div class="input-row" style="margin-top:12px">
      <div>
        <label for="issue_date">Data de emissão</label>
        <input type="date" id="issue_date" name="issue_date" required value="<?php echo date('Y-m-d'); ?>">
      </div>
      <div>
        <label for="issuer_name">Nome do assinante</label>
        <input type="text" id="issuer_name" name="issuer_name" required placeholder="Nome do responsável">
      </div>
    </div>

    <div style="margin-top:12px">
      <label for="issuer_title">Título do assinante</label>
      <input type="text" id="issuer_title" name="issuer_title" required placeholder="Ex.: Diretor Acadêmico">
    </div>

    <div class="button-row" style="margin-top:12px">
      <button type="submit">Emitir certificado</button>
      <a class="btn" href="<?php echo e(base_url('/admin/create_course.php')); ?>">Gerenciar cursos</a>
    </div>
  </form>
</div>

<script>
  // Preenche horas ao selecionar curso
  const courseSelect = document.getElementById('course_id');
  const hoursInput = document.getElementById('hours');
  courseSelect?.addEventListener('change', () => {
    const opt = courseSelect.selectedOptions[0];
    if (opt && opt.dataset.hours) hoursInput.value = opt.dataset.hours;
  });

  bindAjaxForm('#certForm', {
    onSuccess: (res) => {
      if (res.ok) {
        toast(res.message);
        if (res.link) {
          setTimeout(()=> window.location.href = res.link, 800);
        }
      } else {
        toast(res.message || 'Falha.', 'error');
      }
    }
  });
</script>
<?php }

require_once __DIR__.'/_layout.php';
