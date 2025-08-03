<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Policies\RolePolicy;
use App\Models\Blog\Author;
use App\Models\Blog\Category as BlogCategory;
use App\Models\Blog\Link;
use App\Models\Blog\Post;
use App\Models\Shop\Brand;
use App\Models\Shop\Category as ShopCategory;
use App\Models\Shop\Customer;
use App\Models\Shop\Order;
use App\Models\Shop\Product;
use App\Policies\Blog\AuthorPolicy;
use App\Policies\Blog\CategoryPolicy as BlogCategoryPolicy;
use App\Policies\Blog\LinkPolicy;
use App\Policies\Blog\PostPolicy;
use App\Policies\Shop\BrandPolicy;
use App\Policies\Shop\CategoryPolicy as ShopCategoryPolicy;
use App\Policies\Shop\CustomerPolicy;
use App\Policies\Shop\OrderPolicy;
use App\Policies\Shop\ProductPolicy;
// use App\Policies\ProductPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
         
         User::class => UserPolicy::class,
        \Spatie\Permission\Models\Role::class => RolePolicy::class,
       
        // Blog Policies
        Author::class => AuthorPolicy::class,
        BlogCategory::class => BlogCategoryPolicy::class,
        Link::class => LinkPolicy::class,
        Post::class => PostPolicy::class,
       
        // Shop Policies
        Brand::class => BrandPolicy::class,
        ShopCategory::class => ShopCategoryPolicy::class,
        Customer::class => CustomerPolicy::class,
        Order::class => OrderPolicy::class,
        Product::class => ProductPolicy::class,
    ];

//     protected $policies = [
//     Product::class => ProductPolicy::class,
// ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
