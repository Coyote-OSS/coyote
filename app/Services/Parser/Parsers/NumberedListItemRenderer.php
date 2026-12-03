<?php
namespace Coyote\Services\Parser\Parsers;

use League\CommonMark\Extension\CommonMark\Node\Block\ListBlock;
use League\CommonMark\Extension\CommonMark\Node\Block\ListItem;
use League\CommonMark\Extension\CommonMark\Renderer\Block\ListItemRenderer;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;

class NumberedListItemRenderer implements NodeRendererInterface
{
    private ListItemRenderer $renderer;

    public function __construct()
    {
        $this->renderer = new ListItemRenderer();
    }

    public function render(Node $node, ChildNodeRendererInterface $childRenderer): HtmlElement
    {
        ListItem::assertInstanceOf($node);
        $item = $this->renderer->render($node, $childRenderer);
        $listData = $node->getListData();
        if ($listData->type === ListBlock::TYPE_ORDERED) {
            $item->setAttribute('value', (string)$listData->start);
        }
        return $item;
    }
}
