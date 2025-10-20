<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Import your repository interfaces
use App\Repositories\Interfaces\UserRepositoryInterface;

// Import your repository implementations
use App\Repositories\UserRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // Bind interfaces to concrete implementations
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);

        // Example: if you have more repositories, bind them here
        // $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        // $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Optional: code to run on boot
    }
}
