<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'username' => 'required|string|max:50|unique:users,username|alpha_dash|regex:/^[a-zA-Z0-9_-]+$/',
            'email' => 'required|string|email|max:100|unique:users,email|regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
            'password' => 'required|string|min:8|max:128|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/',
            'full_name' => 'required|string|max:100|regex:/^[\p{L}\s\-\.\'’]+$/u',
            'branch_id' => 'required|integer|exists:branches,id',
            'roles' => 'sometimes|array|max:10',
            'roles.*' => 'string|max:50|exists:roles,name|regex:/^[a-zA-Z0-9_-]+$/',
            'permissions' => 'sometimes|array|max:50',
            'permissions.*' => 'string|max:50|exists:permissions,name|regex:/^[a-zA-Z0-9_.-]+$/',
            'is_active' => 'sometimes|boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Username is required',
            'username.unique' => 'This username is already taken',
            'username.alpha_dash' => 'Username can only contain letters, numbers, dashes, and underscores',
            'username.regex' => 'Username contains invalid characters',
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email address is already registered',
            'email.regex' => 'Please provide a valid email address format',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters long',
            'password.max' => 'Password must not exceed 128 characters',
            'password.confirmed' => 'Password confirmation does not match',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character',
            'full_name.required' => 'Full name is required',
            'full_name.regex' => 'Full name contains invalid characters',
            'branch_id.required' => 'Branch is required',
            'branch_id.exists' => 'Selected branch does not exist',
            'branch_id.integer' => 'Branch ID must be a valid number',
            'roles.*.exists' => 'One or more selected roles do not exist',
            'roles.*.regex' => 'Role name contains invalid characters',
            'roles.max' => 'Too many roles selected',
            'permissions.*.exists' => 'One or more selected permissions do not exist',
            'permissions.*.regex' => 'Permission name contains invalid characters',
            'permissions.max' => 'Too many permissions selected'
        ];
    }
}