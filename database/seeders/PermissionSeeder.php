<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Post permissions
            ['name' => 'View Posts', 'slug' => 'view-posts', 'description' => 'Can view blog posts'],
            ['name' => 'Create Posts', 'slug' => 'create-posts', 'description' => 'Can create new blog posts'],
            ['name' => 'Update Posts', 'slug' => 'update-posts', 'description' => 'Can edit existing blog posts'],
            ['name' => 'Delete Posts', 'slug' => 'delete-posts', 'description' => 'Can delete blog posts'],
            ['name' => 'Publish Posts', 'slug' => 'publish-posts', 'description' => 'Can publish/unpublish posts'],
            // Category permissions
            ['name' => 'Manage Categories', 'slug' => 'manage-categories', 'description' => 'Can create, edit, delete categories'],
            // User & ACL permissions
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'description' => 'Can manage user accounts'],
            ['name' => 'Manage Roles', 'slug' => 'manage-roles', 'description' => 'Can manage roles and permissions'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
