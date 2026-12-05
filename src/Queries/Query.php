<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Queries;

use Countable;
use DomainException;
use InvalidArgumentException;
use JsonSerializable;
use KodeFarmers\NepalData\Entities\Record;
use LogicException;
use OutOfBoundsException;

/**
 * A read-only selection of records in source or name order.
 *
 * @template T of Record
 */
abstract class Query implements Countable, JsonSerializable
{
    /** @var array<int, T> */
    private array $records;

    /**
     * Initialize a selection from a catalog index.
     *
     * @internal
     * @param array<int, T> $records Records indexed by ID.
     * @throws LogicException If this query is already initialized.
     */
    final public function __construct(array $records)
    {
        if (isset($this->records)) {
            throw new LogicException('A query cannot be reinitialized.');
        }

        $this->records = $records;
    }

    /**
     * Return every selected record in the current order.
     *
     * @return list<T>
     */
    final public function all(): array
    {
        return array_values($this->records);
    }

    /**
     * Return all selected records as an ordered list after chaining filters.
     *
     * @return list<T>
     * @see self::all()
     */
    final public function get(): array
    {
        return $this->all();
    }

    /** Count the records remaining after filtering. */
    final public function count(): int
    {
        return count($this->records);
    }

    /**
     * Return the selected IDs in the same order as the records.
     *
     * @return list<int>
     */
    final public function ids(): array
    {
        return array_keys($this->records);
    }

    /**
     * Return source names in query order, including repeated names.
     *
     * @return list<string>
     */
    final public function names(): array
    {
        return array_map(static fn (Record $record): string => $record->name(), $this->all());
    }

    /**
     * Return the first selected record, or null when nothing matches.
     *
     * @return T|null
     */
    final public function first(): ?Record
    {
        $key = array_key_first($this->records);

        return $key === null ? null : $this->records[$key];
    }

    /**
     * Look up a record by ID within the current selection.
     *
     * @return T|null Null if the ID is absent or excluded by a filter.
     * @throws InvalidArgumentException If the ID is less than one.
     */
    final public function find(int $id): ?Record
    {
        self::validateId($id);

        return $this->records[$id] ?? null;
    }

    /**
     * Require a record by ID within the current selection.
     *
     * @return T
     * @throws InvalidArgumentException If the ID is less than one.
     * @throws OutOfBoundsException If the ID is absent or excluded by a filter.
     */
    final public function findOrFail(int $id): Record
    {
        $record = $this->find($id);

        if ($record === null) {
            throw new OutOfBoundsException('No record with ID ' . $id . ' exists in this query.');
        }

        return $record;
    }

    /**
     * Find a single exact source name, ignoring ASCII letter case.
     *
     * @return T|null Null if no selected record has that name.
     * @throws InvalidArgumentException If the name is blank or invalid UTF-8.
     * @throws DomainException If more than one selected record matches.
     */
    final public function findByName(string $name): ?Record
    {
        $matches = $this->whereName($name);

        if ($matches->count() > 1) {
            throw new DomainException('More than one record is named ' . $name . '. Narrow the query before looking it up.');
        }

        return $matches->first();
    }

    /**
     * Keep records matching any supplied ID in the current order.
     *
     * @return static
     * @throws InvalidArgumentException If any ID is less than one.
     */
    final public function whereId(int $id, int ...$moreIds): self
    {
        $query = clone $this;
        $query->records = array_intersect_key($this->records, self::idSet($id, $moreIds));

        return $query;
    }

    /**
     * Keep all exact source-name matches, ignoring ASCII letter case.
     *
     * @return static
     * @throws InvalidArgumentException If the name is blank or invalid UTF-8.
     */
    final public function whereName(string $name): self
    {
        $name = self::searchTerm($name);

        return $this->filter(static fn (Record $record): bool => self::fold($record->name()) === $name);
    }

    /**
     * Match a substring in the selected source language, ignoring ASCII letter case.
     *
     * @return static
     * @throws InvalidArgumentException If the search term is blank or invalid UTF-8.
     */
    final public function search(string $term): self
    {
        $term = self::searchTerm($term);

        return $this->filter(static fn (Record $record): bool => strpos(self::fold($record->name()), $term) !== false);
    }

    /**
     * Return a new selection containing the records accepted by the callback.
     *
     * @param callable(T): bool $predicate
     * @return static
     */
    final public function filter(callable $predicate): self
    {
        $query = clone $this;
        $query->records = array_filter($this->records, $predicate);

        return $query;
    }

    /**
     * Sort by name with ASCII case folding and break ties by ascending ID.
     *
     * @return static
     */
    final public function orderByName(): self
    {
        $query = clone $this;
        uasort($query->records, static function (Record $left, Record $right): int {
            return strcmp(self::fold($left->name()), self::fold($right->name())) ?: $left->id() <=> $right->id();
        });

        return $query;
    }

    /**
     * Export the current selection as scalar rows in query order.
     *
     * @return list<array<string, int|string>>
     */
    final public function toArray(): array
    {
        return array_map(static fn (Record $record): array => $record->toArray(), $this->all());
    }

    /**
     * Use the same scalar rows for JSON as for array export.
     *
     * @return list<array<string, int|string>>
     */
    final public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    /**
     * Reject property writes so shared queries cannot be changed by callers.
     *
     * @param mixed $value
     * @throws LogicException Always.
     */
    final public function __set(string $name, $value): void
    {
        throw new LogicException('Queries are read-only. Use a filter to create a new query.');
    }

    /**
     * Validate the supplied IDs and index them for membership checks.
     *
     * @param int[] $moreIds
     * @return array<int, true>
     * @throws InvalidArgumentException If any ID is less than one.
     */
    final protected static function idSet(int $id, array $moreIds): array
    {
        $ids = [];

        foreach (array_merge([$id], $moreIds) as $value) {
            self::validateId($value);
            $ids[$value] = true;
        }

        return $ids;
    }

    /**
     * Require a positive ID; an unknown positive ID is still a valid lookup.
     *
     * @throws InvalidArgumentException If the ID is less than one.
     */
    private static function validateId(int $id): void
    {
        if ($id < 1) {
            throw new InvalidArgumentException('IDs must be positive integers.');
        }
    }

    /**
     * Fold an exact UTF-8 term without trimming or normalizing source punctuation.
     *
     * @throws InvalidArgumentException If the term is invalid UTF-8 or contains only whitespace or controls.
     */
    private static function searchTerm(string $value): string
    {
        if (preg_match('/(*UCP)[^\s\p{Cc}]/u', $value) !== 1) {
            throw new InvalidArgumentException('Enter a non-blank UTF-8 name or search term.');
        }

        return self::fold($value);
    }

    /** Fold only ASCII letters, independently of the PHP process locale. */
    private static function fold(string $value): string
    {
        return strtr($value, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz');
    }
}
