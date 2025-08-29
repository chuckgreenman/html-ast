<?php

namespace HtmlAst\Node;

interface Node
{
    public function getType(): string;
    public function accept(NodeVisitorInterface $visitor): void;
    public function getParent(): ?Node;
    public function setParent(?Node $parent): void;
    public function getChildren(): array;
    public function addChild(Node $node): void;
    public function removeChild(Node $node): void;
}
