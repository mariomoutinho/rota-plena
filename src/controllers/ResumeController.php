<?php
class ResumeController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        // Seed resume_blocks on first visit (so the panel never feels empty even though main seed focuses on linkedin_blocks).
        $count = (int) Db::val('SELECT COUNT(*) FROM resume_blocks WHERE user_id=?', [$uid]);
        if ($count === 0) {
            $rows = [
                // diagnosis
                ['both','diagnosis','Diagnóstico estratégico do currículo',
                 "O currículo atual já constrói uma boa tese: 10 anos liderando operações complexas, criando governança, organizando processos, acompanhando riscos, indicadores e equipes — com experiências reais de interface entre operação e tecnologia. O coração da narrativa está sólido.\n\nGaps a corrigir:\n• Garantir que HORUS, SIES, SEI e PEC apareçam com destaque (elo mais valioso da transição).\n• Manter duas versões: PMO/TI e Governança/Transformação Digital.\n• Título profissional alinhado à vaga em cada candidatura.\n• Evitar 'Agile Coach' como primeira identidade — usar 'Gestão Ágil | Facilitação de Times | Melhoria Contínua'."],
                // PMO/TI
                ['pmo_it','headline','Título profissional — PMO/TI (RECOMENDADO)',
                 "Gestão de Projetos de TI e Transformação Digital | PMO, Governança e Melhoria Contínua"],
                ['pmo_it','summary','Resumo — PMO/TI',
                 "Profissional com 10 anos de experiência liderando operações complexas, governança de processos, riscos, indicadores e articulação entre áreas. Atuou na interface entre operação, negócio e tecnologia durante a implantação e uso de sistemas como HORUS, SIES, SEI e PEC. Formação recente em Gestão de Projetos de TI, Gestão Ágil, Product Management e Engenharia & Arquitetura de Dados. Foco em Projetos de TI, PMO, Governança de Portfólio e Transformação Digital."],
                ['pmo_it','bullet','Bullet PMO/TI — rituais',
                 "Condução de rituais de planejamento, alinhamento, revisão e retrospectiva — cadência, previsibilidade e visibilidade de entregas."],
                ['pmo_it','bullet','Bullet PMO/TI — sistemas',
                 "Atuação na interface operação↔TI durante a implantação e uso dos sistemas HORUS, SIES, SEI e PEC — tradução de necessidades operacionais, capacitações e governança da adoção."],
                ['pmo_it','bullet','Bullet PMO/TI — riscos & indicadores',
                 "Gestão de riscos, impedimentos e planos de ação; acompanhamento por indicadores de qualidade, prazo e produtividade."],
                ['pmo_it','checklist','Checklist — finalização PMO/TI',
                 "[ ] Título profissional aplicado\n[ ] Resumo de 4 linhas com tese de transição\n[ ] Bullet de sistemas (HORUS, SIES, SEI, PEC) no topo\n[ ] Bullet de riscos e indicadores\n[ ] Bullet de governança/portfólio\n[ ] 15 competências priorizadas\n[ ] Formação recente (Gestão de Projetos de TI, Gestão Ágil, PM, Dados)\n[ ] Versão salva em PDF com nome 'Aline Rosendo - PMO TI.pdf'"],
                // Governança / TD
                ['governance_digital','headline','Título profissional — Governança/TD',
                 "Governança, Processos e Transformação Digital | Liderança de Operações Complexas | PMO"],
                ['governance_digital','summary','Resumo — Governança/TD',
                 "Profissional com trajetória em operações críticas, governança operacional, melhoria contínua e implantação de sistemas. Especialidade em transformar prioridades em entregas previsíveis por meio de processos, indicadores e articulação entre áreas. Foco em Governança, Processos Digitais, Transformação Digital e PMO."],
                ['governance_digital','bullet','Bullet GovTD — operação crítica',
                 "Coordenação de operação crítica com indicadores de perdas, riscos, qualidade e performance — base direta para governança de transformação digital em ambientes regulados."],
                ['governance_digital','bullet','Bullet GovTD — processos',
                 "Padronização de processos, POPs e checklists; mapeamento de fluxos e redução de retrabalho operacional."],
                ['governance_digital','checklist','Checklist — finalização Governança/TD',
                 "[ ] Título profissional aplicado\n[ ] Resumo enfatizando processos e governança\n[ ] Bullet de operação crítica\n[ ] Bullet de melhoria contínua\n[ ] Bullet de articulação entre áreas\n[ ] Versão salva em PDF com nome 'Aline Rosendo - Governanca TD.pdf'"],
            ];
            foreach ($rows as $i => [$track, $type, $title, $body]) {
                Db::run("INSERT INTO resume_blocks (user_id, track, block_type, title, body, sort_order) VALUES (?,?,?,?,?,?)",
                    [$uid, $track, $type, $title, $body, $i]);
            }
        }

        $diag = Db::all('SELECT * FROM resume_blocks WHERE user_id=? AND block_type="diagnosis" ORDER BY sort_order', [$uid]);
        $pmo  = Db::all('SELECT * FROM resume_blocks WHERE user_id=? AND track="pmo_it" ORDER BY block_type="headline" DESC, block_type="summary" DESC, sort_order', [$uid]);
        $gov  = Db::all('SELECT * FROM resume_blocks WHERE user_id=? AND track="governance_digital" ORDER BY block_type="headline" DESC, block_type="summary" DESC, sort_order', [$uid]);

        $pageTitle = 'Currículo';
        $contentView = __DIR__ . '/../views/resume.php';
        require __DIR__ . '/../views/layout.php';
    }
}
