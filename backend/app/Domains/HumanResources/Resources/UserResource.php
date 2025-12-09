<?php

namespace App\Domains\HumanResources\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'last_login' => $this->last_login,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // Relationships
            'branch' => $this->whenLoaded('branch', function () {
                return [
                    'id' => $this->branch->id,
                    'name' => $this->branch->name,
                ];
            }),

            'warehouse' => $this->whenLoaded('warehouse', function () {
                return [
                    'id' => $this->warehouse->id,
                    'name' => $this->warehouse->name,
                ];
            }),

            'user_profile' => $this->whenLoaded('userProfile', function () {
                return [
                    'id' => $this->userProfile->id,
                    'avatar' => $this->userProfile->avatar,
                    'bio' => $this->userProfile->bio,
                    'address' => $this->userProfile->address,
                    'city' => $this->userProfile->city,
                    'country' => $this->userProfile->country,
                    'postal_code' => $this->userProfile->postal_code,
                    'date_of_birth' => $this->userProfile->date_of_birth,
                    'gender' => $this->userProfile->gender,
                    'department' => $this->userProfile->department,
                    'position' => $this->userProfile->position,
                    'employee_id' => $this->userProfile->employee_id,
                    'hire_date' => $this->userProfile->hire_date,
                    'manager' => $this->userProfile->manager ? [
                        'id' => $this->userProfile->manager->id,
                        'full_name' => $this->userProfile->manager->full_name,
                    ] : null,
                ];
            }),

            'roles' => $this->whenLoaded('roles', function () {
                return $this->roles->map(function ($role) {
                    return [
                        'id' => $role->id,
                        'name' => $role->name,
                        'description' => $role->description,
                        'permissions' => $this->whenLoaded('roles.permissions', function () use ($role) {
                            return $role->permissions->pluck('name');
                        }),
                    ];
                });
            }),

            'permissions' => $this->whenLoaded('permissions', function () {
                return $this->permissions->pluck('name');
            }),

            // Computed fields
            'all_permissions' => $this->when($this->relationLoaded('roles') && $this->relationLoaded('permissions'), function () {
                $rolePermissions = collect();
                foreach ($this->roles as $role) {
                    if ($role->relationLoaded('permissions')) {
                        $rolePermissions = $rolePermissions->merge($role->permissions);
                    }
                }

                $directPermissions = $this->permissions ?? collect();

                return $rolePermissions->merge($directPermissions)->unique('id')->pluck('name')->values();
            }),
        ];
    }
}