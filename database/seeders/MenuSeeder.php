<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuItem;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main navigation menu
        $mainMenu = Menu::create([
            'name' => 'Main Navigation',
            'slug' => 'main-navigation',
            'description' => 'Primary website navigation menu',
            'is_active' => true
        ]);

        // Create menu items
        $homeItem = MenuItem::create([
            'menu_id' => $mainMenu->id,
            'title' => 'Home',
            'type' => 'route',
            'route_name' => 'home',
            'sort_order' => 1,
            'is_active' => true
        ]);

        $aboutItem = MenuItem::create([
            'menu_id' => $mainMenu->id,
            'title' => 'About',
            'type' => 'link',
            'url' => '/about-us',
            'sort_order' => 2,
            'is_active' => true
        ]);

        $blogItem = MenuItem::create([
            'menu_id' => $mainMenu->id,
            'title' => 'Blog',
            'type' => 'route',
            'route_name' => 'blog.grid',
            'sort_order' => 3,
            'is_active' => true
        ]);

        $contactItem = MenuItem::create([
            'menu_id' => $mainMenu->id,
            'title' => 'Contact',
            'type' => 'link',
            'url' => '/contact-us',
            'sort_order' => 4,
            'is_active' => true
        ]);

        // Create footer menu
        $footerMenu = Menu::create([
            'name' => 'Footer Menu',
            'slug' => 'footer-menu',
            'description' => 'Footer navigation links',
            'is_active' => true
        ]);

        MenuItem::create([
            'menu_id' => $footerMenu->id,
            'title' => 'Privacy Policy',
            'type' => 'link',
            'url' => '/privacy-policy',
            'sort_order' => 1,
            'is_active' => true
        ]);

        MenuItem::create([
            'menu_id' => $footerMenu->id,
            'title' => 'Terms & Conditions',
            'type' => 'link',
            'url' => '/terms-conditions',
            'sort_order' => 2,
            'is_active' => true
        ]);
    }
}
