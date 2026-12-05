<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Entities;

use JsonSerializable;
use KodeFarmers\NepalData\Internal\Catalog;
use LogicException;

/** Shared identity, source language, and serialization for read-only records. */
abstract class Record implements JsonSerializable
{
    protected Catalog $catalog;
    private int $id;
    private string $name;

    /**
     * Create a record owned by a language-specific catalog.
     *
     * @internal
     * @throws LogicException If the record is already initialized.
     */
    public function __construct(Catalog $catalog, int $id, string $name)
    {
        if (isset($this->id)) {
            throw new LogicException('A record cannot be reinitialized.');
        }

        $this->catalog = $catalog;
        $this->id = $id;
        $this->name = $name;
    }

    /** Return the package ID within this record's dataset. */
    public function id(): int
    {
        return $this->id;
    }

    /** Return the exact name from the selected source language. */
    public function name(): string
    {
        return $this->name;
    }

    /** Return the `en` or `ne` code shared by this record and its relationships. */
    public function language(): string
    {
        return $this->catalog->language();
    }

    /**
     * Export the scalar fields without traversing relationships.
     *
     * @return array{id: int, name: string, language: string}
     */
    public function toArray(): array
    {
        return ['id' => $this->id(), 'name' => $this->name(), 'language' => $this->language()];
    }

    /**
     * Use the same scalar fields for JSON as for array export.
     *
     * @return array<string, int|string>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    /**
     * Reject property writes on shared records.
     *
     * @param mixed $value
     * @throws LogicException Always.
     */
    final public function __set(string $name, $value): void
    {
        throw new LogicException('Records are read-only.');
    }
}
