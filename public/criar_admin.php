<?php
/**
 * EmpregOWL — Utilitário: criar/redefinir usuário admin
 * 
 * ACESSO: http://localhost/conecta-emprego/public/criar_admin.php
 * DELETE ESTE ARQUIVO APÓS USO!
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

// ── Conexão direta PDO ────────────────────────────────────────
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('<b>Erro de conexão:</b> ' . htmlspecialchars($e->getMessage()));
}

// ── Dados do admin ────────────────────────────────────────────
$email = 'admin@empregowl.com';
$senha = 'admin123';
$hash  = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);

// ── Remove admin antigo (se existir) e insere novo ────────────
$pdo->prepare("DELETE FROM usuarios WHERE tipo = 'admin'")->execute();

$stmt = $pdo->prepare(
    "INSERT INTO usuarios (email, senha, tipo, ativo) VALUES (?, ?, 'admin', 1)"
);
$stmt->execute([$email, $hash]);

$id = $pdo->lastInsertId();

// ── Verificação: testa password_verify ───────────────────────
$row = $pdo->prepare("SELECT senha FROM usuarios WHERE id = ?");
$row->execute([$id]);
$saved = $row->fetchColumn();
$ok    = password_verify($senha, $saved);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Admin criado — EmpregOWL</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 520px; margin: 80px auto; padding: 2rem; }
  .card { border: 1px solid #e0e0e0; border-radius: 12px; padding: 2rem; background: #fff; }
  h2 { margin-top: 0; }
  .ok   { color: #2e7d52; font-weight: 700; }
  .fail { color: #c0392b; font-weight: 700; }
  .field { background: #f5f5f5; border-radius: 6px; padding: .6rem 1rem; font-family: monospace; margin: .4rem 0; }
  .warn { background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 1rem; margin-top: 1.5rem; font-size: .9rem; }
</style>
</head>
<body>
<div class="card">
  <h2>🦉 Usuário admin <?= $ok ? '<span class="ok">criado com sucesso</span>' : '<span class="fail">ERRO na verificação</span>' ?></h2>

  <p><strong>E-mail:</strong></p>
  <div class="field"><?= htmlspecialchars($email) ?></div>

  <p><strong>Senha:</strong></p>
  <div class="field"><?= htmlspecialchars($senha) ?></div>

  <p><strong>Hash gerado:</strong></p>
  <div class="field" style="font-size:.78rem;word-break:break-all"><?= htmlspecialchars($hash) ?></div>

  <p><strong>password_verify:</strong>
    <?= $ok ? '<span class="ok">✅ OK</span>' : '<span class="fail">❌ FALHOU</span>' ?>
  </p>

  <p style="margin-top:1.5rem">
    <a href="<?= APP_URL ?>/login" style="font-weight:700">→ Ir para o login</a>
  </p>

  <div class="warn">
    ⚠️ <strong>Delete este arquivo</strong> após fazer login:
    <code>public/criar_admin.php</code>
  </div>
</div>
</body>
</html>
