<?php

namespace Shazzoo\LegalPages\View\Components\Blocks;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * The document block as a class component. Themes that render blocks through
 * core's block resolver only pick up blocks that have one; themes that look up
 * block views by path use the same view directly.
 */
final class Document extends Component
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(public array $data = []) {}

    public function render(): View
    {
        return view('legal-pages::components.blocks.legal-pages.document', [
            'data' => $this->data,
        ]);
    }
}
