<?php
/**
 * ============================================================
 *  DASHBOARD DE BUSINESS INTELLIGENCE — SISTEMA DE RESTAURANTE
 *  Atividade Prática de BI com PHP + Bootstrap 5
 * ============================================================
 *
 *  Organizado em três camadas de responsabilidade:
 *    1. Formatação  → formatarMoeda()
 *    2. BI/Análise  → analisarDesempenho()
 *    3. Interface   → gerarCardHTML()
 * ============================================================
 */

/* ─────────────────────────────────────────────────────────
 *  1. FUNÇÃO DE FORMATAÇÃO
 *     Recebe um valor decimal e retorna string no padrão
 *     monetário brasileiro: R$ 1.250,00
 * ───────────────────────────────────────────────────────── */
function formatarMoeda(float $valor): string
{
    // number_format(valor, casas_decimais, separador_decimal, separador_milhar)
    return 'R$ ' . number_format($valor, 2, ',', '.');
}


/* ─────────────────────────────────────────────────────────
 *  2. FUNÇÃO DE INTELIGÊNCIA DE NEGÓCIO (BI)
 *     Compara a venda do item com o faturamento total e
 *     retorna um array com:
 *       - porcentagem formatada
 *       - percentual: float (para a barra de progresso)
 *       - mensagem de desempenho
 *       - nivel: 'estrela' | 'alerta'
 * ───────────────────────────────────────────────────────── */
function analisarDesempenho(float $vendaItem, float $faturamentoTotal): array
{
    // Evita divisão por zero
    if ($faturamentoTotal <= 0) {
        return [
            'porcentagem' => '0,00%',
            'percentual'  => 0,
            'mensagem'    => 'ALERTA: Sem Faturamento',
            'nivel'       => 'alerta',
        ];
    }

    // Cálculo da participação percentual no faturamento
    $percentual = ($vendaItem / $faturamentoTotal) * 100;

    // Regra de negócio BI
    if ($percentual < 10) {
        $mensagem = '⚠️ ALERTA: Baixa Conversão';
        $nivel    = 'alerta';
    } else {
        $mensagem = '⭐ Produto Estrela';
        $nivel    = 'estrela';
    }

    return [
        'porcentagem' => number_format($percentual, 2, ',', '.') . '%',
        'percentual'  => round($percentual, 2),   // float para a progress bar Bootstrap
        'mensagem'    => $mensagem,
        'nivel'       => $nivel,
    ];
}


/* ─────────────────────────────────────────────────────────
 *  3. FUNÇÃO DE INTERFACE (HTML) — com Bootstrap 5
 *     Gera o card Bootstrap para cada produto.
 *     htmlspecialchars() protege contra ataques XSS.
 * ───────────────────────────────────────────────────────── */
function gerarCardHTML(
    string $nome,
    string $preco,
    string $porcentagem,
    float  $percentualFloat,
    string $mensagemBI,
    string $nivel           // 'estrela' | 'alerta'
): string {
    // Sanitiza todas as saídas para evitar XSS
    $nomeSeguro        = htmlspecialchars($nome,        ENT_QUOTES, 'UTF-8');
    $precoSeguro       = htmlspecialchars($preco,       ENT_QUOTES, 'UTF-8');
    $porcentagemSegura = htmlspecialchars($porcentagem, ENT_QUOTES, 'UTF-8');
    $mensagemSegura    = htmlspecialchars($mensagemBI,  ENT_QUOTES, 'UTF-8');

    // Classes Bootstrap dinâmicas conforme o nível BI
    if ($nivel === 'estrela') {
        $badgeClasse    = 'bg-success';
        $progressClasse = 'bg-success';
        $bordaClasse    = 'border-success';
        $textoClasse    = 'text-success';
        $icone          = 'bi-star-fill text-success';
    } else {
        $badgeClasse    = 'bg-danger';
        $progressClasse = 'bg-danger';
        $bordaClasse    = 'border-danger';
        $textoClasse    = 'text-danger';
        $icone          = 'bi-exclamation-triangle-fill text-danger';
    }

    // Geração do HTML via concatenação usando classes Bootstrap 5
    $html  = '<div class="col">';
    $html .=   '<div class="card h-100 shadow-sm border-2 ' . $bordaClasse . ' card-produto">';

    // ── Cabeçalho do card
    $html .=     '<div class="card-header bg-light d-flex align-items-center gap-2">';
    $html .=       '<i class="bi ' . $icone . ' fs-5"></i>';
    $html .=       '<h5 class="card-title mb-0 fw-bold">' . $nomeSeguro . '</h5>';
    $html .=     '</div>';

    // ── Corpo do card
    $html .=     '<div class="card-body">';

    // Linha: Preço unitário
    $html .=       '<div class="d-flex justify-content-between align-items-center mb-3">';
    $html .=         '<small class="text-muted text-uppercase fw-semibold">';
    $html .=           '<i class="bi bi-tag-fill me-1"></i>Preço unitário';
    $html .=         '</small>';
    $html .=         '<span class="fs-5 fw-bold text-warning">' . $precoSeguro . '</span>';
    $html .=       '</div>';

    // Linha: Participação + barra de progresso
    $html .=       '<div>';
    $html .=         '<div class="d-flex justify-content-between align-items-center mb-1">';
    $html .=           '<small class="text-muted text-uppercase fw-semibold">';
    $html .=             '<i class="bi bi-pie-chart-fill me-1"></i>Participação';
    $html .=           '</small>';
    $html .=           '<small class="fw-bold ' . $textoClasse . '">' . $porcentagemSegura . '</small>';
    $html .=         '</div>';
    // Barra de progresso Bootstrap (aria para acessibilidade)
    $html .=         '<div class="progress" style="height:10px;" role="progressbar"';
    $html .=              ' aria-valuenow="' . $percentualFloat . '"';
    $html .=              ' aria-valuemin="0" aria-valuemax="100">';
    $html .=           '<div class="progress-bar progress-bar-striped ' . $progressClasse . '"';
    $html .=                ' style="width:' . $percentualFloat . '%"></div>';
    $html .=         '</div>';
    $html .=       '</div>';

    $html .=     '</div>'; // fim card-body

    // ── Rodapé do card
    $html .=     '<div class="card-footer bg-transparent d-flex align-items-center">';
    $html .=       '<span class="badge ' . $badgeClasse . ' rounded-pill px-3 py-2">';
    $html .=         $mensagemSegura;
    $html .=       '</span>';
    $html .=     '</div>';

    $html .=   '</div>'; // fim .card
    $html .= '</div>';   // fim .col

    return $html;
}


/* ─────────────────────────────────────────────────────────
 *  4. DADOS DO CARDÁPIO
 *     Cada item representa um produto com suas métricas.
 *     Adicione ou remova produtos neste array.
 * ───────────────────────────────────────────────────────── */
$cardapio = [
    ['nome' => 'Pizza Peperonni',        'preco' => 45.90, 'totalVendas' => 300.00],
    ['nome' => 'Hambúrguer Artesanal',   'preco' => 38.50, 'totalVendas' => 800.00],
    ['nome' => 'Suco Natural de Cupuaçu','preco' => 12.00, 'totalVendas' => 180.00],
    ['nome' => 'Risoto de Camarão',       'preco' => 62.00, 'totalVendas' => 620.00],
    ['nome' => 'Pudim de Pistache',           'preco' => 22.00, 'totalVendas' => 110.00],
    ['nome' => 'Água Mineral',           'preco' =>  5.00, 'totalVendas' =>  40.00],
];

// Faturamento total fixo do período
$faturamentoTotal = 5000.00;


/* ─────────────────────────────────────────────────────────
 *  5. PRÉ-PROCESSAMENTO
 *     Gera os cards e métricas antes de renderizar o HTML.
 * ───────────────────────────────────────────────────────── */
$cards         = [];
$totalEstrelas = 0;
$totalAlertas  = 0;

foreach ($cardapio as $item) {
    $analise = analisarDesempenho($item['totalVendas'], $faturamentoTotal);

    // Contadores para o resumo executivo (KPIs)
    if ($analise['nivel'] === 'estrela') {
        $totalEstrelas++;
    } else {
        $totalAlertas++;
    }

    $cards[] = gerarCardHTML(
        nome:            $item['nome'],
        preco:           formatarMoeda($item['preco']),
        porcentagem:     $analise['porcentagem'],
        percentualFloat: $analise['percentual'],
        mensagemBI:      $analise['mensagem'],
        nivel:           $analise['nivel']
    );
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard BI — Restaurante</title>

    <!-- Bootstrap 5.3 CSS (CDN oficial) -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >

    <!-- Bootstrap Icons (CDN) -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        /* ── Ajustes finos sobre o Bootstrap ──────────────── */

        body {
            background-color: #f0f2f5;
        }

        /* Navbar com gradiente escuro */
        .navbar-bi {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
        }

        /* Hover suave nos cards de produto */
        .card-produto {
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .card-produto:hover {
            transform: translateY(-5px);
            box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.18) !important;
        }

        /* Animação de entrada nas barras de progresso */
        .progress-bar {
            transition: width 1.2s ease;
        }

        /* Cards KPI com borda superior colorida */
        .kpi-card-total   { border-top: 4px solid #0d6efd; }
        .kpi-card-estrela { border-top: 4px solid #198754; }
        .kpi-card-alerta  { border-top: 4px solid #dc3545; }
    </style>
</head>
<body>

<!-- ══════════════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════════════ -->
<nav class="navbar navbar-dark navbar-bi py-3 shadow-sm">
    <div class="container-xl">
        <span class="navbar-brand d-flex align-items-center gap-2 fs-5 fw-bold mb-0">
            <i class="bi bi-bar-chart-fill text-warning fs-4"></i>
            Dashboard <span class="text-warning ms-1">BI</span>
            <span class="text-white-50 fw-light fs-6 ms-2 d-none d-sm-inline">
                · Sistema de Restaurante
            </span>
        </span>
        <span class="badge bg-warning text-dark fw-semibold px-3 py-2">
            <i class="bi bi-calendar3 me-1"></i>Período Atual
        </span>
    </div>
</nav>

<!-- ══════════════════════════════════════════════════════
     CONTEÚDO PRINCIPAL
══════════════════════════════════════════════════════ -->
<main class="container-xl py-5">

    <!-- ── Faturamento Total ──────────────────────── -->
    <div class="text-center mb-5">
        <p class="text-muted text-uppercase fw-semibold small mb-1 letter-spacing-1">
            <i class="bi bi-cash-stack me-1"></i>Faturamento Total do Período
        </p>
        <h1 class="display-4 fw-bold text-dark">
            <?= formatarMoeda($faturamentoTotal) ?>
        </h1>
        <hr class="w-25 mx-auto mt-3">
    </div>

    <!-- ── KPIs / Resumo Executivo ─────────────────── -->
    <section aria-label="Resumo executivo" class="mb-5">
        <div class="row g-3 justify-content-center">

            <!-- KPI: Total de produtos -->
            <div class="col-12 col-sm-4 col-lg-3">
                <div class="card border-0 shadow-sm text-center kpi-card-total">
                    <div class="card-body py-4">
                        <i class="bi bi-grid-3x3-gap-fill fs-1 text-primary mb-2 d-block"></i>
                        <h2 class="display-5 fw-bold text-primary mb-0"><?= count($cardapio) ?></h2>
                        <p class="text-muted small text-uppercase fw-semibold mb-0">Total de Produtos</p>
                    </div>
                </div>
            </div>

            <!-- KPI: Produtos Estrela -->
            <div class="col-12 col-sm-4 col-lg-3">
                <div class="card border-0 shadow-sm text-center kpi-card-estrela">
                    <div class="card-body py-4">
                        <i class="bi bi-star-fill fs-1 text-success mb-2 d-block"></i>
                        <h2 class="display-5 fw-bold text-success mb-0"><?= $totalEstrelas ?></h2>
                        <p class="text-muted small text-uppercase fw-semibold mb-0">Produtos Estrela</p>
                    </div>
                </div>
            </div>

            <!-- KPI: Alertas de Conversão -->
            <div class="col-12 col-sm-4 col-lg-3">
                <div class="card border-0 shadow-sm text-center kpi-card-alerta">
                    <div class="card-body py-4">
                        <i class="bi bi-exclamation-triangle-fill fs-1 text-danger mb-2 d-block"></i>
                        <h2 class="display-5 fw-bold text-danger mb-0"><?= $totalAlertas ?></h2>
                        <p class="text-muted small text-uppercase fw-semibold mb-0">Alertas de Conversão</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ── Título da seção de produtos ────────────── -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <h4 class="mb-0 fw-bold text-dark">
            <i class="bi bi-list-ul me-2 text-primary"></i>Análise por Produto
        </h4>
        <hr class="flex-grow-1 m-0">
        <span class="badge bg-secondary rounded-pill">
            <?= count($cardapio) ?> itens
        </span>
    </div>

    <!-- ── Grid de Cards dos Produtos ─────────────── -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($cards as $card): ?>
            <?= $card ?>
        <?php endforeach; ?>
    </div>

</main>

<!-- ══════════════════════════════════════════════════════
     RODAPÉ
══════════════════════════════════════════════════════ -->
<footer class="py-4 mt-3 border-top bg-white"></footer>

<!-- Bootstrap 5 JS Bundle (inclui Popper) -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmxXMFMkXFxVhsVepMt4WA7vHMvr"
    crossorigin="anonymous">
</script>

</body>
</html>