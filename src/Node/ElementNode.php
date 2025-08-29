<?php

namespace HtmlAst\Node;

class ElementNode extends AbstractNode
{
    private string $tagName;
    private array $attributes;

    public function __construct(string $tagName, array $attributes = [])
    {
        $this->tagName = strtolower($tagName);
        $this->attributes = array_change_key_case($attributes, CASE_LOWER);
    }

    public function getType(): string
    {
        return 'element';
    }

    public function getTagName(): string
    {
        return $this->tagName;
    }

    public function getAttribute(string $name): ?string
    {
        return $this->attributes[strtolower($name)] ?? null;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function accept(NodeVisitorInterface $visitor): void
    {
        $visitor->visitElement($this);
    }
}
