<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
  /**
   * The policy mappings for the application.
   *
   * @var array
   */
  protected $policies = [
    \App\Models\Website::class => \App\Policies\WebsitePolicy::class,
    \App\Models\Banner::class => \App\Policies\BannerPolicy::class,
    \App\Models\SquareBanner::class => \App\Policies\SquareBannerPolicy::class,
    \App\Models\TextAd::class => \App\Policies\TextAdPolicy::class,
    \App\Models\StartPage::class => \App\Policies\StartPagePolicy::class,
    \App\Models\LoginSpotlight::class => \App\Policies\LoginSpotlightPolicy::class,
    \App\Models\PrivateMessage::class => \App\Policies\PrivateMessagePolicy::class,
    \App\Models\Order::class => \App\Policies\OrderPolicy::class,
    \App\Models\PurchaseBalance::class => \App\Policies\PurchaseBalancePolicy::class,
  ];

  /**
   * Register any authentication / authorization services.
   *
   * @return void
   */
  public function boot()
  {
    $this->registerPolicies();

    //
  }
}
