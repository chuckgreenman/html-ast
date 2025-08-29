<?php

namespace HtmlAst\Node;

class TextNode extends AbstractNode
{
    private string $content;

    public function __construct(string $content)
    {
        $this->content = $content;
    }

    public function getType(): string
    {
        return 'text';
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function accept(NodeVisitorInterface $visitor): void
    {
        $visitor->visitText($this);
    }
}
