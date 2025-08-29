<?php

namespace HtmlAst\Node;

interface NodeVisitorInterface
{
    public function visitElement(ElementNode $node): void;
    public function visitText(TextNode $node): void;
    public function visitComment(CommentNode $node): void;
}
