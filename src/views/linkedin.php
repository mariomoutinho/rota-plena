<?php
$labels = [
    'headline'   => ['Headline', 'Cabeçalho profissional. Define em 2 segundos para que tipo de vaga você quer ser encontrada.'],
    'about'      => ['Seção "Sobre"', 'Narrativa contínua do perfil. Aqui mora a tese de transição.'],
    'experience' => ['Experiências reescritas', 'Bullets prontos para colar no LinkedIn. Espelham o currículo e instalam vocabulário de PMO/TI.'],
    'skills'     => ['Competências', 'Termos pelos quais você quer ser buscada pelo Recruiter.'],
    'featured'   => ['Destaques', 'Vitrine curada. Substituir os destaques antigos por estes 5.'],
    'services'   => ['Página de serviços', 'Recomendação estratégica.'],
];
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Painel LinkedIn</h1>
        <div class="page-subtitle">Reposicionar o perfil — copiar, aplicar, marcar concluído.</div>
    </div>
    <div class="text-sm text-muted"><?= (int)$appliedCount ?>/<?= (int)$totalBlocks ?> blocos aplicados</div>
</div>

<div class="grid grid-asym mb-24">
    <div class="card">
        <h3 class="card-title">Progresso de aplicação</h3>
        <div class="progress mt-8">
            <div class="fill" style="width: <?= $totalBlocks > 0 ? (int)floor($appliedCount*100/$totalBlocks) : 0 ?>%"></div>
        </div>
        <p class="text-xs text-muted mt-16">Cada bloco abaixo tem o texto pronto. Copie, aplique no LinkedIn e marque como "já aplicado".</p>
    </div>
    <div class="card">
        <h3 class="card-title">Tarefas de LinkedIn em aberto</h3>
        <?php
        $open = array_filter($linkedinTasks, fn($t) => $t['status'] !== 'done');
        $open = array_slice($open, 0, 5);
        if (empty($open)): ?>
            <div class="text-muted text-sm">Nada pendente — tudo aplicado 🎉</div>
        <?php else: foreach ($open as $t): include __DIR__ . '/_task_row.php'; endforeach; endif; ?>
    </div>
</div>

<?php foreach ($labels as $type => [$title, $sub]):
    $blocks = $blocksByType[$type] ?? [];
    if (empty($blocks)) continue;
?>
    <div class="card mb-24">
        <h3 class="card-title"><?= e($title) ?> <span class="muted"><?= count($blocks) ?></span></h3>
        <div class="card-subtle"><?= e($sub) ?></div>
        <?php foreach ($blocks as $i => $b):
            $blockId = 'lib-block-' . $b['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title">
                    <span><?= e($b['title']) ?></span>
                    <div class="actions">
                        <button class="btn btn-sm btn-ghost" data-copy="#<?= $blockId ?>">Copiar</button>
                        <button class="btn btn-sm <?= $b['applied'] ? 'btn-success' : '' ?>"
                                onclick="RP.action({action:'apply_linkedin_block',block_id:<?= (int)$b['id'] ?>}).then(r=>{if(r.ok){this.classList.toggle('btn-success'); this.textContent = this.classList.contains('btn-success')?'Aplicado ✓':'Marcar aplicado'}});">
                            <?= $b['applied'] ? 'Aplicado ✓' : 'Marcar aplicado' ?>
                        </button>
                    </div>
                </div>
                <pre id="<?= $blockId ?>"><?= e($b['suggested_text']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<div class="card">
    <h3 class="card-title">Buscas booleanas prontas (Recruiter / People)</h3>
    <div class="card-subtle">Cole no campo de busca avançada do LinkedIn.</div>
    <div class="grid grid-2">
        <?php foreach ($searches as $s):
            $codeId = 'search-' . $s['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title">
                    <span><?= e($s['title']) ?></span>
                    <div class="actions"><button class="btn btn-sm btn-ghost" data-copy="#<?= $codeId ?>">Copiar</button></div>
                </div>
                <pre id="<?= $codeId ?>"><?= e($s['body']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>
</div>
