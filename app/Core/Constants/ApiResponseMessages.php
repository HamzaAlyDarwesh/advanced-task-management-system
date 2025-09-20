<?php

namespace App\Core\Constants;

class ApiResponseMessages
{
    // Authentication Messages
    public const AUTH_LOGIN_SUCCESS = 'Login successful';

    public const AUTH_LOGIN_FAILED = 'Invalid credentials';

    public const AUTH_LOGOUT_SUCCESS = 'Logout successful';

    public const AUTH_REGISTER_SUCCESS = 'Registration successful';

    public const AUTH_REFRESH_SUCCESS = 'Token refreshed successfully';

    public const AUTH_UNAUTHORIZED = 'Authentication required';

    public const AUTH_INVALID_TOKEN = 'Invalid or expired token';

    public const AUTH_TOKEN_REFRESH_FAILED = 'Token refresh failed';

    // Task Management Messages
    public const TASK_CREATED = 'Task created successfully';

    public const TASK_UPDATED = 'Task updated successfully';

    public const TASK_DELETED = 'Task deleted successfully';

    public const TASK_RESTORED = 'Task restored successfully';

    public const TASK_RETRIEVED = 'Task retrieved successfully';

    public const TASK_LIST_RETRIEVED = 'Tasks retrieved successfully';

    public const TASK_NOT_FOUND = 'Task not found';

    public const TASK_ALREADY_DELETED = 'Task is already deleted';

    public const TASK_NOT_DELETED = 'Task is not deleted and cannot be restored';

    public const TASK_STATUS_TOGGLED = 'Task status updated successfully';

    public const TASK_LOGS_RETRIEVED = 'Task logs retrieved successfully';

    public const TASK_UNAUTHORIZED_ACCESS = 'You are not authorized to access this task';

    public const TASK_UNAUTHORIZED_UPDATE = 'You are not authorized to update this task';

    public const TASK_UNAUTHORIZED_DELETE = 'You are not authorized to delete this task';

    public const TASK_UNAUTHORIZED_RESTORE = 'You are not authorized to restore this task';

    public const TASK_UNAUTHORIZED_TOGGLE = 'You are not authorized to toggle status of this task';

    public const TASK_UNAUTHORIZED_LOGS = 'You are not authorized to view logs for this task';

    // Tag Management Messages
    public const TAG_CREATED = 'Tag created successfully';

    public const TAG_UPDATED = 'Tag updated successfully';

    public const TAG_DELETED = 'Tag deleted successfully';

    public const TAG_RETRIEVED = 'Tag retrieved successfully';

    public const TAG_LIST_RETRIEVED = 'Tags retrieved successfully';

    public const TAG_NOT_FOUND = 'Tag not found';

    public const TAG_ALREADY_EXISTS = 'A tag with this name already exists';

    public const TAG_IN_USE = 'Cannot delete tag that is being used by tasks';

    public const TAG_INVALID_COLOR = 'The tag color must be a valid hex color code (e.g., #FF0000)';

    // User Management Messages
    public const USER_CREATED = 'User created successfully';

    public const USER_UPDATED = 'User updated successfully';

    public const USER_DELETED = 'User deleted successfully';

    public const USER_RETRIEVED = 'User retrieved successfully';

    public const USER_LIST_RETRIEVED = 'Users retrieved successfully';

    public const USER_NOT_FOUND = 'User not found';

    public const USER_ALREADY_EXISTS = 'A user with this email already exists';

    // Validation Messages
    public const VALIDATION_FAILED = 'Validation failed';

    public const INVALID_TASK_ID = 'Invalid task ID';

    public const INVALID_TAG_ID = 'Invalid tag ID';

    public const INVALID_USER_ID = 'Invalid user ID';

    public const INVALID_DATE_FORMAT = 'Invalid date format';

    public const INVALID_DATE_RANGE = 'Invalid date range';

    public const INVALID_PAGINATION = 'Invalid pagination parameters';

    public const INVALID_SORT_PARAMETERS = 'Invalid sort parameters';

    // General Error Messages
    public const INTERNAL_SERVER_ERROR = 'Internal server error';

    public const SERVICE_UNAVAILABLE = 'Service temporarily unavailable';

    public const METHOD_NOT_ALLOWED = 'Method not allowed';

    public const CONFLICT = 'Resource conflict';

    public const BAD_REQUEST = 'Bad request';

    public const FORBIDDEN = 'Access forbidden';

    public const NOT_FOUND = 'Resource not found';

    public const UNAUTHORIZED = 'Unauthorized access';

    // Success Messages
    public const OPERATION_SUCCESSFUL = 'Operation completed successfully';

    public const DATA_RETRIEVED = 'Data retrieved successfully';

    public const NO_DATA_FOUND = 'No data found';

    public const OPERATION_COMPLETED = 'Operation completed';

    /**
     * Get message by key with optional parameters for string interpolation
     */
    public static function get(string $key, array $parameters = []): string
    {
        $message = constant("self::{$key}");

        if (! empty($parameters)) {
            return vsprintf($message, $parameters);
        }

        return $message;
    }

    /**
     * Get all messages for a specific category
     */
    public static function getCategory(string $category): array
    {
        $reflection = new \ReflectionClass(self::class);
        $constants = $reflection->getConstants();

        return array_filter($constants, function ($key) use ($category) {
            return str_starts_with($key, strtoupper($category));
        }, ARRAY_FILTER_USE_KEY);
    }
}
