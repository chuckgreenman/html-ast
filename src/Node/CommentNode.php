<?php

namespace HtmlAst\Node;

class CommentNode extends AbstractNode
{
    private string $content;

    public function __construct(string $content)
    {
        $this->content = $content;
    }

    public function getType(): string
    {
        return 'comment';
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function accept(NodeVisitorInterface $visitor): void
    {
        $visitor->visitComment($this);
    }
}
