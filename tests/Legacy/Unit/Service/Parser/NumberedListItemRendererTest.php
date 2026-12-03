<?php
namespace Tests\Legacy\Unit\Service\Parser;

use Coyote\Services\Parser\Parsers\NumberedListItemRenderer;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\CommonMark\Node\Block\ListItem;
use League\CommonMark\MarkdownConverter;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class NumberedListItemRendererTest extends TestCase
{
    private MarkdownConverter $converter;

    #[Before]
    public function initialize(): void
    {
        $environment = new Environment();
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addRenderer(ListItem::class, new NumberedListItemRenderer());
        $this->converter = new MarkdownConverter($environment);
    }

    #[Test]
    public function numberedItems_KeepTheirNumbers(): void
    {
        $this->assertSame(
            "<ol start=\"3\">\n<li value=\"3\">three</li>\n<li value=\"7\">seven</li>\n<li value=\"1\">one</li>\n</ol>\n",
            $this->html("3. three\n7. seven\n1. one"));
    }

    #[Test]
    public function bulletedItems_HaveNoNumber(): void
    {
        $this->assertSame("<ul>\n<li>one</li>\n</ul>\n", $this->html('- one'));
    }

    private function html(string $markdown): string
    {
        return $this->converter->convert($markdown)->getContent();
    }
}
