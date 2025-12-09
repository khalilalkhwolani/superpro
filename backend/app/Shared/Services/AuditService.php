<?php

namespace App\Shared\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Log an action.
     */
    public function log(
        string $action,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $description = null,
        ?array $metadata = null
    ): AuditLog {
        $user = Auth::user();
        $request = request();

        return AuditLog::create([
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->getKey() : null,
            'user_id' => $user ? $user->id : null,
            'user_type' => $user ? get_class($user) : null,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'description' => $description,
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Log model creation.
     */
    public function logCreated(Model $model, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'created',
            $model,
            null,
            $model->toArray(),
            $description ?: "Created " . class_basename($model) . " with ID {$model->getKey()}",
            $metadata
        );
    }

    /**
     * Log model update.
     */
    public function logUpdated(Model $model, array $oldValues = [], ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'updated',
            $model,
            $oldValues,
            $model->toArray(),
            $description ?: "Updated " . class_basename($model) . " with ID {$model->getKey()}",
            $metadata
        );
    }

    /**
     * Log model deletion.
     */
    public function logDeleted(Model $model, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'deleted',
            $model,
            $model->toArray(),
            null,
            $description ?: "Deleted " . class_basename($model) . " with ID {$model->getKey()}",
            $metadata
        );
    }

    /**
     * Log login action.
     */
    public function logLogin(?Model $user = null, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'login',
            $user,
            null,
            null,
            $description ?: "User logged in",
            $metadata
        );
    }

    /**
     * Log logout action.
     */
    public function logLogout(?Model $user = null, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'logout',
            $user,
            null,
            null,
            $description ?: "User logged out",
            $metadata
        );
    }

    /**
     * Log failed login attempt.
     */
    public function logFailedLogin(string $username, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'failed_login',
            null,
            null,
            null,
            $description ?: "Failed login attempt for username: {$username}",
            array_merge($metadata ?? [], ['username' => $username])
        );
    }

    /**
     * Log permission change.
     */
    public function logPermissionChange(Model $user, string $action, array $permissions, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'permission_' . $action,
            $user,
            null,
            null,
            $description ?: ucfirst($action) . " permissions for user {$user->name}",
            array_merge($metadata ?? [], ['permissions' => $permissions])
        );
    }

    /**
     * Log role change.
     */
    public function logRoleChange(Model $user, string $action, array $roles, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log(
            'role_' . $action,
            $user,
            null,
            null,
            $description ?: ucfirst($action) . " roles for user {$user->name}",
            array_merge($metadata ?? [], ['roles' => $roles])
        );
    }

    /**
     * Get audit logs for a model.
     */
    public function getModelHistory(string $modelType, int $modelId, ?int $limit = null)
    {
        $query = AuditLog::forModel($modelType, $modelId)->orderBy('created_at', 'desc');

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Get audit logs for a user.
     */
    public function getUserActivity(int $userId, ?int $limit = null)
    {
        $query = AuditLog::byUser($userId)->orderBy('created_at', 'desc');

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Get audit logs by action.
     */
    public function getByAction(string $action, ?int $limit = null)
    {
        $query = AuditLog::action($action)->orderBy('created_at', 'desc');

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }
}