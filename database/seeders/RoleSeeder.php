<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure permissions exist
        $this->call(PermissionSeeder::class);

        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Full system access',
                'permissions' => Permission::pluck('id')->toArray(),
            ],
            [
                'name' => 'Editor',
                'slug' => 'editor',
                'description' => 'Can manage posts and categories',
                'permissions' => ['view-posts', 'create-posts', 'update-posts', 'delete-posts', 'publish-posts', 'manage-categories'],
            ],
            [
                'name' => 'Author',
                'slug' => 'author',
                'description' => 'Can create and edit own posts',
                'permissions' => ['view-posts', 'create-posts', 'update-posts'],
            ],
            [
                'name' => 'Reader',
                'slug' => 'reader',
                'description' => 'Can only view published posts',
                'permissions' => ['view-posts'],
            ],
        ];

        foreach ($roles as $roleData) {
            $permissionSlugs = $roleData['permissions'];
            unset($roleData['permissions']);

            $role = Role::firstOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );

            $permissionIds = collect($permissionSlugs)->map(function ($item) {
                return is_numeric($item) ? $item : Permission::where('slug', $item)->value('id');
            })->filter()->values()->toArray();

            $role->permissions()->syncWithoutDetaching($permissionIds);
        }
    }
}
