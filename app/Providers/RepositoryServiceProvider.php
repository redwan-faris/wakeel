<?php

namespace App\Providers;

use App\Repositories\Contracts\FamilyMemberRepositoryInterface;
use App\Repositories\Contracts\FamilyPaymentRepositoryInterface;
use App\Repositories\Contracts\FamilyRationProductRepositoryInterface;
use App\Repositories\Contracts\FamilyRationRepositoryInterface;
use App\Repositories\Contracts\FamilyRepositoryInterface;
use App\Repositories\Contracts\ProductExpenseRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\RationBuybackRepositoryInterface;
use App\Repositories\Contracts\RationProductRepositoryInterface;
use App\Repositories\Contracts\RationRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\FamilyMemberRepository;
use App\Repositories\FamilyPaymentRepository;
use App\Repositories\FamilyRationProductRepository;
use App\Repositories\FamilyRationRepository;
use App\Repositories\FamilyRepository;
use App\Repositories\ProductExpenseRepository;
use App\Repositories\ProductRepository;
use App\Repositories\RationBuybackRepository;
use App\Repositories\RationProductRepository;
use App\Repositories\RationRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(FamilyRepositoryInterface::class, FamilyRepository::class);
        $this->app->bind(FamilyMemberRepositoryInterface::class, FamilyMemberRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(RationRepositoryInterface::class, RationRepository::class);
        $this->app->bind(RationProductRepositoryInterface::class, RationProductRepository::class);
        $this->app->bind(FamilyRationRepositoryInterface::class, FamilyRationRepository::class);
        $this->app->bind(FamilyRationProductRepositoryInterface::class, FamilyRationProductRepository::class);
        $this->app->bind(FamilyPaymentRepositoryInterface::class, FamilyPaymentRepository::class);
        $this->app->bind(ProductExpenseRepositoryInterface::class, ProductExpenseRepository::class);
        $this->app->bind(RationBuybackRepositoryInterface::class, RationBuybackRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
