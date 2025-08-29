<?php

namespace HtmlAst\Node;

abstract class AbstractNode implements Node
{
    protected ?Node $parent = null;
    protected array $children = [];

    public function getParent(): ?Node
    {
        return $this->parent;
    }

    public function setParent(?Node $parent): void
    {
        $this->parent = $parent;
    }

    public function getChildren(): array
    {
        return $this->children;
    }

    public function addChild(Node $node): void
    {
        $this->children[] = $node;
        $node->setParent($this);
    }

    public function removeChild(Node $node): void
    {
        $key = array_search($node, $this->children, true);
        if ($key !== false) {
            unset($this->children[$key]);
            $node->setParent(null);
            $this->children = array_values($this->children);
        }
    }

    abstract public function accept(NodeVisitorInterface $visitor): void;
    abstract public function getType(): string;
}
