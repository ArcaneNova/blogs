<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Post;
use App\Models\Page;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $menuId = $request->get('menu_id');
        $menu = null;
        
        if ($menuId) {
            $menu = Menu::findOrFail($menuId);
            $menuItems = $menu->allItems()->with(['parent', 'category', 'post', 'page'])->get();
        } else {
            $menuItems = MenuItem::with(['menu', 'parent', 'category', 'post', 'page'])->orderBy('sort_order')->paginate(15);
        }
        
        $menus = Menu::orderBy('name')->get();
        
        return view('admin.menu_items.index', compact('menuItems', 'menus', 'menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $menuId = $request->get('menu_id');
        $menus = Menu::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $posts = Post::orderBy('title')->get();
        $pages = Page::orderBy('title')->get();
        
        $parentItems = [];
        if ($menuId) {
            $parentItems = MenuItem::where('menu_id', $menuId)->whereNull('parent_id')->orderBy('title')->get();
        }
        
        return view('admin.menu_items.create', compact('menus', 'categories', 'posts', 'pages', 'parentItems', 'menuId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:link,route,category,post,page,custom',
            'url' => 'nullable|string|max:255',
            'route_name' => 'nullable|string|max:255',
            'reference_id' => 'nullable|integer',
            'parent_id' => 'nullable|exists:menu_items,id',
            'target' => 'in:_self,_blank',
            'icon' => 'nullable|string|max:255',
            'css_class' => 'nullable|string|max:255',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['target'] = $data['target'] ?? '_self';

        // Handle route params
        if ($request->filled('route_params_json')) {
            $data['route_params'] = json_decode($request->route_params_json, true);
        }

        MenuItem::create($data);

        $redirectUrl = $request->has('menu_id') 
            ? route('admin.menu_items.index', ['menu_id' => $request->menu_id])
            : route('admin.menu_items.index');
            
        return redirect($redirectUrl)->with('success', 'Menu item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MenuItem $menuItem)
    {
        $menuItem->load(['menu', 'parent', 'children', 'category', 'post', 'page']);
        return view('admin.menu_items.show', compact('menuItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuItem $menuItem)
    {
        $menus = Menu::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $posts = Post::orderBy('title')->get();
        $pages = Page::orderBy('title')->get();
        $parentItems = MenuItem::where('menu_id', $menuItem->menu_id)
            ->whereNull('parent_id')
            ->where('id', '!=', $menuItem->id)
            ->orderBy('title')->get();
            
        return view('admin.menu_items.edit', compact('menuItem', 'menus', 'categories', 'posts', 'pages', 'parentItems'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:link,route,category,post,page,custom',
            'url' => 'nullable|string|max:255',
            'route_name' => 'nullable|string|max:255',
            'reference_id' => 'nullable|integer',
            'parent_id' => 'nullable|exists:menu_items,id',
            'target' => 'in:_self,_blank',
            'icon' => 'nullable|string|max:255',
            'css_class' => 'nullable|string|max:255',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['target'] = $data['target'] ?? '_self';

        // Handle route params
        if ($request->filled('route_params_json')) {
            $data['route_params'] = json_decode($request->route_params_json, true);
        } else {
            $data['route_params'] = null;
        }

        $menuItem->update($data);

        $redirectUrl = route('admin.menu_items.index', ['menu_id' => $menuItem->menu_id]);
        return redirect($redirectUrl)->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuItem $menuItem)
    {
        $menuId = $menuItem->menu_id;
        $menuItem->delete();
        
        $redirectUrl = route('admin.menu_items.index', ['menu_id' => $menuId]);
        return redirect($redirectUrl)->with('success', 'Menu item deleted successfully.');
    }

    /**
     * Update sort order via AJAX
     */
    public function updateOrder(Request $request)
    {
        $items = $request->get('items', []);
        
        foreach ($items as $item) {
            MenuItem::where('id', $item['id'])->update([
                'sort_order' => $item['sort_order'],
                'parent_id' => $item['parent_id'] ?? null
            ]);
        }
        
        return response()->json(['success' => true]);
    }
}
