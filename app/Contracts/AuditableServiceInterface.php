<?php

namespace App\Contracts;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Interface AuditableServiceInterface
 *
 * Defines the contract for audit logging operations.
 * Follows Single Responsibility Principle (SRP) from SOLID.
 *
 * @package App\Contracts
 */
interface AuditableServiceInterface
{
    /**
     * Log a created action.
     *
     * @param  Model  $model
     * @return ActivityLog
     */
    public function logCreated(Model $model): ActivityLog;

    /**
     * Log an updated action.
     *
     * @param  Model  $model
     * @param  array  $oldValues
     * @return ActivityLog
     */
    public function logUpdated(Model $model, array $oldValues): ActivityLog;

    /**
     * Log a deleted action.
     *
     * @param  Model  $model
     * @return ActivityLog
     */
    public function logDeleted(Model $model): ActivityLog;
}

