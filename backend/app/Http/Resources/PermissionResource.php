<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermissionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'guard_name' => $this->guard_name,
            'display_name' => $this->display_name ?? ucwords(str_replace(['_', '-'], ' ', $this->name)),
            'description' => $this->description,
            'module' => $this->module ?? $this->extractModule($this->name),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Extract module name from permission name
     */
    private function extractModule(string $permissionName): string
    {
        $parts = explode('-', $permissionName);
        return $parts[0] ?? 'general';
    }
}