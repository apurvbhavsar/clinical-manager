<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Interface CrudServiceInterface
 *
 * Defines the contract for CRUD service operations.
 * Follows Interface Segregation Principle (ISP) from SOLID.
 *
 * @package App\Contracts
 */
interface CrudServiceInterface
{
    /**
     * Get all records.
     *
     * @return Collection
     */
    public function getAll(): Collection;

    /**
     * Get a record by ID.
     *
     * @param  int  $id
     * @return Model|null
     */
    public function getById(int $id): ?Model;

    /**
     * Create a new record.
     *
     * @param  array  $data
     * @return Model
     */
    public function create(array $data): Model;

    /**
     * Update an existing record.
     *
     * @param  Model  $model
     * @param  array  $data
     * @return Model
     */
    public function update(Model $model, array $data): Model;

    /**
     * Delete a record.
     *
     * @param  Model  $model
     * @return bool
     */
    public function delete(Model $model): bool;
}

