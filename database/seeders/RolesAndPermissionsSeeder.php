<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // Dashboard
            ['name' => 'view_dashboard', 'label' => 'View Dashboard', 'group_name' => 'Dashboard'],

            // Users
            ['name' => 'view_users', 'label' => 'View Users', 'group_name' => 'Users'],
            ['name' => 'create_users', 'label' => 'Create Users', 'group_name' => 'Users'],
            ['name' => 'edit_users', 'label' => 'Edit Users', 'group_name' => 'Users'],
            ['name' => 'delete_users', 'label' => 'Delete Users', 'group_name' => 'Users'],

            // Roles
            ['name' => 'view_roles', 'label' => 'View Roles', 'group_name' => 'Roles & Permissions'],
            ['name' => 'create_roles', 'label' => 'Create Roles', 'group_name' => 'Roles & Permissions'],
            ['name' => 'edit_roles', 'label' => 'Edit Roles', 'group_name' => 'Roles & Permissions'],
            ['name' => 'delete_roles', 'label' => 'Delete Roles', 'group_name' => 'Roles & Permissions'],

            // Enquiries
            ['name' => 'view_contacts', 'label' => 'View & Reply Enquiries', 'group_name' => 'Enquiries'],
            ['name' => 'delete_contacts', 'label' => 'Delete Enquiries', 'group_name' => 'Enquiries'],

            // Products
            ['name' => 'view_products', 'label' => 'View Products', 'group_name' => 'Products'],
            ['name' => 'create_products', 'label' => 'Create Products', 'group_name' => 'Products'],
            ['name' => 'edit_products', 'label' => 'Edit Products', 'group_name' => 'Products'],
            ['name' => 'delete_products', 'label' => 'Delete Products', 'group_name' => 'Products'],

            // Masters
            ['name' => 'view_attributes', 'label' => 'View Product Attributes', 'group_name' => 'Masters'],
            ['name' => 'create_attributes', 'label' => 'Create Product Attributes', 'group_name' => 'Masters'],
            ['name' => 'edit_attributes', 'label' => 'Edit Product Attributes', 'group_name' => 'Masters'],
            ['name' => 'delete_attributes', 'label' => 'Delete Product Attributes', 'group_name' => 'Masters'],
            ['name' => 'view_brands', 'label' => 'View Brands', 'group_name' => 'Masters'],
            ['name' => 'create_brands', 'label' => 'Create Brands', 'group_name' => 'Masters'],
            ['name' => 'edit_brands', 'label' => 'Edit Brands', 'group_name' => 'Masters'],
            ['name' => 'delete_brands', 'label' => 'Delete Brands', 'group_name' => 'Masters'],

            // Content Management
            ['name' => 'view_blog_categories', 'label' => 'View Blog Categories', 'group_name' => 'Content Management'],
            ['name' => 'create_blog_categories', 'label' => 'Create Blog Categories', 'group_name' => 'Content Management'],
            ['name' => 'edit_blog_categories', 'label' => 'Edit Blog Categories', 'group_name' => 'Content Management'],
            ['name' => 'delete_blog_categories', 'label' => 'Delete Blog Categories', 'group_name' => 'Content Management'],
            ['name' => 'view_blogs', 'label' => 'View Blogs', 'group_name' => 'Content Management'],
            ['name' => 'create_blogs', 'label' => 'Create Blogs', 'group_name' => 'Content Management'],
            ['name' => 'edit_blogs', 'label' => 'Edit Blogs', 'group_name' => 'Content Management'],
            ['name' => 'delete_blogs', 'label' => 'Delete Blogs', 'group_name' => 'Content Management'],
            ['name' => 'view_testimonials', 'label' => 'View Testimonials', 'group_name' => 'Content Management'],
            ['name' => 'create_testimonials', 'label' => 'Create Testimonials', 'group_name' => 'Content Management'],
            ['name' => 'edit_testimonials', 'label' => 'Edit Testimonials', 'group_name' => 'Content Management'],
            ['name' => 'delete_testimonials', 'label' => 'Delete Testimonials', 'group_name' => 'Content Management'],

            // CMS Pages
            ['name' => 'view_cms_pages', 'label' => 'Manage CMS Pages', 'group_name' => 'CMS Pages'],

            // Settings
            ['name' => 'manage_settings', 'label' => 'Manage Settings', 'group_name' => 'Settings'],
        ];

        // Create or update permissions
        foreach ($permissions as $permissionData) {
            $permission = Permission::firstOrNew(
                ['name' => $permissionData['name'], 'guard_name' => 'web']
            );
            $permission->label = $permissionData['label'];
            $permission->group_name = $permissionData['group_name'];
            $permission->save();
        }

        // Create Administrator Role and assign all permissions
        $adminRole = Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // Assign administrator role to seeded admin users
        $adminUser = User::where('role', 'admin')->first();
        if ($adminUser) {
            $adminUser->assignRole($adminRole);
        }
    }
}
