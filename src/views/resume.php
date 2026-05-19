<div class="page-header">
    <div>
        <h1 class="page-title">Painel Currículo</h1>
        <div class="page-subtitle">Duas versões: PMO/TI e Governança/Transformação Digital.</div>
    </div>
</div>

<?php if (!empty($diag)): ?>
<div class="card mb-24">
    <h3 class="card-title">Diagnóstico</h3>
    <?php foreach ($diag as $d): ?>
        <div class="snippet"><pre><?= e($d['body']) ?></pre></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="grid grid-2">
    <div class="card">
        <h3 class="card-title">Versão PMO/TI <span class="muted">recomendada</span></h3>
        <?php foreach ($pmo as $b):
            $bid = 'res-' . $b['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title">
                    <span><?= e($b['title']) ?></span>
                    <div class="actions">
                        <button class="btn btn-sm btn-ghost" data-copy="#<?= $bid ?>">Copiar</button>
                        <button class="btn btn-sm <?= $b['applied'] ? 'btn-success' : '' ?>"
                                onclick="RP.action({action:'apply_resume_block',block_id:<?= (int)$b['id'] ?>}).then(r=>{if(r.ok){this.classList.toggle('btn-success'); this.textContent = this.classList.contains('btn-success')?'Aplicado ✓':'Marcar aplicado'}});">
                            <?= $b['applied'] ? 'Aplicado ✓' : 'Marcar aplicado' ?>
                        </button>
                    </div>
                </div>
                <pre id="<?= $bid ?>"><?= e($b['body']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="card">
        <h3 class="card-title">Versão Governança / Transformação Digital</h3>
        <?php foreach ($gov as $b):
            $bid = 'res-g-' . $b['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title">
                    <span><?= e($b['title']) ?></span>
                    <div class="actions">
                        <button class="btn btn-sm btn-ghost" data-copy="#<?= $bid ?>">Copiar</button>
                        <button class="btn btn-sm <?= $b['applied'] ? 'btn-success' : '' ?>"
                                onclick="RP.action({action:'apply_resume_block',block_id:<?= (int)$b['id'] ?>}).then(r=>{if(r.ok){this.classList.toggle('btn-success'); this.textContent = this.classList.contains('btn-success')?'Aplicado ✓':'Marcar aplicado'}});">
                            <?= $b['applied'] ? 'Aplicado ✓' : 'Marcar aplicado' ?>
                        </button>
                    </div>
                </div>
                <pre id="<?= $bid ?>"><?= e($b['body']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>
</div>
