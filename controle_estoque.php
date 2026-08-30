<?php
/**
 * Exemplo de aplicação: Controle de Estoque
 * Objetivo: demonstrar o uso de FUNÇÕES e ESTRUTURAS DE REPETIÇÃO em PHP.
 *
 * Conceitos aplicados:
 * - Funções: adicionarProduto(), listarEstoque(), calcularValorTotalEstoque(),
 *   buscarProdutoPorNome(), produtosComEstoqueBaixo()
 * - Estruturas de repetição: foreach, for e while
 */

// ---------------------------------------------------------
// "Banco de dados" simples em memória (array associativo)
// ---------------------------------------------------------
$estoque = [];

/**
 * Adiciona um novo produto ao estoque.
 * Demonstra: FUNÇÃO com parâmetros e retorno.
 */
function adicionarProduto(array &$estoque, string $nome, float $preco, int $quantidade): void
{
    $estoque[] = [
        'nome'      => $nome,
        'preco'     => $preco,
        'quantidade'=> $quantidade
    ];
}

/**
 * Lista todos os produtos do estoque.
 * Demonstra: ESTRUTURA DE REPETIÇÃO (foreach)
 */
function listarEstoque(array $estoque): void
{
    echo "===== LISTA DE PRODUTOS =====" . PHP_EOL;

    foreach ($estoque as $indice => $produto) {
        $numero = $indice + 1;
        echo "{$numero}. {$produto['nome']} | Preço: R$ " .
             number_format($produto['preco'], 2, ',', '.') .
             " | Quantidade: {$produto['quantidade']}" . PHP_EOL;
    }
}

/**
 * Calcula o valor total investido no estoque (preço * quantidade).
 * Demonstra: ESTRUTURA DE REPETIÇÃO (for) + FUNÇÃO com retorno
 */
function calcularValorTotalEstoque(array $estoque): float
{
    $total = 0.0;
    $qtdItens = count($estoque);

    for ($i = 0; $i < $qtdItens; $i++) {
        $total += $estoque[$i]['preco'] * $estoque[$i]['quantidade'];
    }

    return $total;
}

/**
 * Busca um produto pelo nome (busca simples, sem sensibilidade a maiúsculas).
 * Demonstra: ESTRUTURA DE REPETIÇÃO (while) + FUNÇÃO com retorno condicional
 */
function buscarProdutoPorNome(array $estoque, string $nomeBuscado): ?array
{
    $i = 0;
    $total = count($estoque);

    while ($i < $total) {
        if (strtolower($estoque[$i]['nome']) === strtolower($nomeBuscado)) {
            return $estoque[$i];
        }
        $i++;
    }

    return null; // não encontrado
}

/**
 * Retorna os produtos cuja quantidade está abaixo do limite informado.
 * Demonstra: ESTRUTURA DE REPETIÇÃO (foreach) + FUNÇÃO reutilizável
 */
function produtosComEstoqueBaixo(array $estoque, int $limite = 5): array
{
    $resultado = [];

    foreach ($estoque as $produto) {
        if ($produto['quantidade'] < $limite) {
            $resultado[] = $produto;
        }
    }

    return $resultado;
}

// ---------------------------------------------------------
// Execução do exemplo
// ---------------------------------------------------------

adicionarProduto($estoque, 'Teclado Mecânico', 189.90, 12);
adicionarProduto($estoque, 'Mouse Sem Fio', 79.50, 3);
adicionarProduto($estoque, 'Monitor 24"', 699.00, 7);
adicionarProduto($estoque, 'Cabo HDMI', 25.00, 2);

listarEstoque($estoque);

$valorTotal = calcularValorTotalEstoque($estoque);
echo PHP_EOL . "Valor total do estoque: R$ " . number_format($valorTotal, 2, ',', '.') . PHP_EOL;

$produtoEncontrado = buscarProdutoPorNome($estoque, 'mouse sem fio');
echo PHP_EOL . "===== BUSCA DE PRODUTO =====" . PHP_EOL;
if ($produtoEncontrado) {
    echo "Produto encontrado: {$produtoEncontrado['nome']} (Qtd: {$produtoEncontrado['quantidade']})" . PHP_EOL;
} else {
    echo "Produto não encontrado." . PHP_EOL;
}

$baixoEstoque = produtosComEstoqueBaixo($estoque, 5);
echo PHP_EOL . "===== PRODUTOS COM ESTOQUE BAIXO (< 5 unidades) =====" . PHP_EOL;
foreach ($baixoEstoque as $produto) {
    echo "- {$produto['nome']} (restam {$produto['quantidade']})" . PHP_EOL;
}
