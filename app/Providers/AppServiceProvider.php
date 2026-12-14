<?php

 namespace App\Providers;

 use App\Models\ProductCategory;
 use Illuminate\Support\Facades\View;
 use Illuminate\Support\ServiceProvider;

 class AppServiceProvider extends ServiceProvider
 {
     /**
     * Register any application services.
     */
     public function register(): void
     {
     //
     }

     /**
      * Bootstrap any application services.
      */
     public function boot(): void
     {
         View::composer('*', function ($view) {
             $categories = ProductCategory::with('subcategories')->get();
             $view->with('categories', $categories);
         });
     }
 }