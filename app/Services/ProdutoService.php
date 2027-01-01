<?php

namespace App\Services;

use App\Models\Produto;

class ProdutoService
{

    /**
     * Format product and variant data for the home quick-view/cart modal.
     */
    public function formatarProdutoParaModal(Produto $produto): array
    {
        $fallbackImagem = asset('image/banner1.png');

        $imagensPorCor = $produto->variantesProduto
            ->groupBy(fn ($v) => $v->cor_id ?? 'sem_cor')
            ->map(function ($variantesDaCor) use ($fallbackImagem) {
                $imagens = $variantesDaCor
                    ->flatMap(fn ($v) => $v->imagemProduto)
                    ->sortBy('ordem')
                    ->unique('url_imagem')
                    ->pluck('url_imagem')
                    ->filter()
                    ->map(fn ($path) => asset('storage/' . $path))
                    ->values()
                    ->all();

                return !empty($imagens) ? $imagens : [$fallbackImagem];
            });

        $variantes = $produto->variantesProduto->values()->map(function ($variante, $index) use ($produto, $imagensPorCor) {
            $preco = (float) ($variante->preco ?? $produto->preco_base);
            $imagensVariante = $imagensPorCor->get($variante->cor_id ?? 'sem_cor');

            $vendidos = $variante->vendidos ?? (120 + (($produto->id * 37 + $variante->id * 19 + $index * 11) % 900));

            return [
                'id' => $variante->id,
                'sku' => $variante->sku ?: '-',
                'preco' => $preco,
                'preco_formatado' => number_format($preco, 2, ',', '.'),
                'vendidos' => $vendidos,
                'imagens' => $imagensVariante,
                'cor' => $variante->cor ? [
                    'id' => $variante->cor->id,
                    'nome' => $variante->cor->nome,
                    'codigo_hex' => $variante->cor->codigo_hex,
                ] : null,
                'tamanho' => $variante->tamanho ? [
                    'id' => $variante->tamanho->id,
                    'nome' => $variante->tamanho->nome,
                    'sistema' => $variante->tamanho->sistema,
                    'disponivel' => $variante->tamanho->disponivel?->value === 'active',
                ] : null,
            ];
        })->values()->all();

        return [
            'id' => $produto->id,
            'nome' => $produto->nome,
            'marca' => $produto->marca?->nome ?? 'FS Modas',
            'preco_base_formatado' => number_format((float) $produto->preco_base, 2, ',', '.'),
            'rate' => '4.9',
            'total_avaliacoes' => 318,
            'variantes' => $variantes,
            'url' => route('produto.show', ['id' => $produto->id]),
        ];
    }
}