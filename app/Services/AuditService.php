<?php

namespace App\Services;

use App\Contracts\AuditableServiceInterface;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Class AuditService
 *
 * Handles activity logging for audit trail functionality.
 * Implements AuditableServiceInterface for consistent audit operations.
 *
 * Follows:
 * - Single Responsibility Principle: Only handles audit logging
 * - Open/Closed Principle: Can be extended for different log types
 *
 * @package App\Services
 */
class AuditService implements AuditableServiceInterface
{
    /**
     * Log an activity to the audit trail.
     *
     * @param  string  $modelType  The fully qualified class name of the model
     * @param  int  $modelId  The ID of the model instance
     * @param  string  $action  The action performed (created, updated, deleted)
     * @param  array|null  $oldValues  Previous values (for updates/deletes)
     * @param  array|null  $newValues  New values (for creates/updates)
     * @return ActivityLog
     */
    public function log(
        string $modelType,
        int $modelId,
        string $action,
        ?array $oldValues = null,
        ?array $newValues = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => Auth::id(),
            'model_type' => $modelType,
            'model_id' => $modelId,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log a create action.
     *
     * @param  Model  $model
     * @return ActivityLog
     */
    public function logCreated(Model $model): ActivityLog
    {
        return $this->log(
            get_class($model),
            $model->id,
            'created',
            null,
            $this->sanitizeValues($model->toArray())
        );
    }

    /**
     * Log an update action.
     *
     * @param  Model  $model
     * @param  array  $oldValues
     * @return ActivityLog
     */
    public function logUpdated(Model $model, array $oldValues): ActivityLog
    {
        return $this->log(
            get_class($model),
            $model->id,
            'updated',
            $this->sanitizeValues($oldValues),
            $this->sanitizeValues($model->toArray())
        );
    }

    /**
     * Log a delete action.
     *
     * @param  Model  $model
     * @return ActivityLog
     */
    public function logDeleted(Model $model): ActivityLog
    {
        return $this->log(
            get_class($model),
            $model->id,
            'deleted',
            $this->sanitizeValues($model->toArray()),
            null
        );
    }

    /**
     * Get recent activity logs.
     *
     * @param  int  $limit  Maximum number of logs to retrieve
     * @return Collection
     */
    public function getRecentLogs(int $limit = 50): Collection
    {
        return ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get logs for a specific model instance.
     *
     * @param  string  $modelType  The model class name
     * @param  int  $modelId  The model ID
     * @return Collection
     */
    public function getModelLogs(string $modelType, int $modelId): Collection
    {
        return ActivityLog::with('user')
            ->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get logs for a specific user.
     *
     * @param  int  $userId
     * @param  int  $limit
     * @return Collection
     */
    public function getUserLogs(int $userId, int $limit = 50): Collection
    {
        return ActivityLog::with('user')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Sanitize values by removing sensitive data.
     *
     * @param  array  $values
     * @return array
     */
    protected function sanitizeValues(array $values): array
    {
        $sensitiveFields = ['password', 'remember_token', 'api_token'];

        foreach ($sensitiveFields as $field) {
            if (isset($values[$field])) {
                $values[$field] = '[REDACTED]';
            }
        }

        return $values;
    }
}

