<div class="page-header">
    <div>
        <h1 class="page-title">Objeções e entrevistas</h1>
        <div class="page-subtitle">Trate as 5 objeções previstas. Tenha resposta pronta e evidência.</div>
    </div>
</div>

<?php foreach ($items as $i): ?>
    <div class="card mb-24">
        <div class="flex-between mb-12">
            <h3 class="card-title" style="margin:0">"<?= e($i['objection']) ?>"</h3>
            <span class="badge badge-cat">
                <?= $i['status']==='ready'?'Pitch finalizado':($i['status']==='drafted'?'Em rascunho':'Aberta') ?>
            </span>
        </div>

        <div class="grid grid-2">
            <div>
                <div class="text-xs text-muted">Por que surge</div>
                <p class="text-sm text-soft"><?= nl2br(e($i['why_arises'])) ?></p>
                <div class="text-xs text-muted mt-16">Mitigação no LinkedIn</div>
                <p class="text-sm text-soft"><?= nl2br(e($i['linkedin_fix'])) ?></p>
                <div class="text-xs text-muted mt-16">Mitigação no currículo</div>
                <p class="text-sm text-soft"><?= nl2br(e($i['resume_fix'])) ?></p>
            </div>

            <form method="post" action="/index.php">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save_objection">
                <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">

                <div class="form-row">
                    <label>Resposta em entrevista (sugestão)</label>
                    <textarea name="interview_reply" style="min-height:120px"><?= e($i['interview_reply']) ?></textarea>
                </div>
                <div class="form-row">
                    <label>Evidências que sustentam a resposta</label>
                    <textarea name="evidence"><?= e($i['evidence']) ?></textarea>
                </div>
                <div class="form-row">
                    <label>Pitch final (sua versão)</label>
                    <textarea name="final_pitch" placeholder="Escreva com suas palavras a versão que vai usar em entrevistas."><?= e($i['final_pitch']) ?></textarea>
                </div>
                <div class="form-row-h">
                    <div class="form-row"><label>Status</label>
                        <select name="status">
                            <option value="open"    <?= $i['status']==='open'?'selected':'' ?>>Aberta</option>
                            <option value="drafted" <?= $i['status']==='drafted'?'selected':'' ?>>Em rascunho</option>
                            <option value="ready"   <?= $i['status']==='ready'?'selected':'' ?>>Finalizada</option>
                        </select>
                    </div>
                    <div style="display:flex;align-items:flex-end"><button class="btn">Salvar</button></div>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
