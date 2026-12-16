<?php

namespace App\Providers;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Wishlist;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Blade::directive('rupiah', function ($expression) {
            return "<?php echo \App\Support\Format::rupiah($expression); ?>";
        });

        View::composer('layouts.storefront', function ($view) {
            $navCategories = collect();
            $cartCount = 0;
            $wishlistCount = 0;

            try {
                if (Schema::hasTable('categories')) {
                    $navCategories = Category::active()->take(8)->get();
                }

                if (Auth::check()) {
                    if (Schema::hasTable('cart_items')) {
                        $cartCount = (int) CartItem::where('user_id', Auth::id())->sum('quantity');
                    }
                    if (Schema::hasTable('wishlists')) {
                        $wishlistCount = Wishlist::where('user_id', Auth::id())->count();
                    }
                }
            } catch (\Throwable $e) {
                // Ignore during fresh migration or CLI bootstrap
            }

            $view->with(compact('navCategories', 'cartCount', 'wishlistCount'));
        });

        View::composer('layouts.dashboard', function ($view) {
            $pendingVerificationCount = 0;
            $sellerPendingOrdersCount = 0;

            try {
                if (Auth::check()) {
                    $user = Auth::user();
                    if ($user->isAdmin() && Schema::hasTable('payments')) {
                        $pendingVerificationCount = Payment::where('status', Payment::STATUS_WAITING)->count();
                    } elseif ($user->isSeller() && $user->store && Schema::hasTable('orders')) {
                        $sellerPendingOrdersCount = Order::where('store_id', $user->store->id)
                            ->where('status', Order::STATUS_PROCESSING)
                            ->count();
                    }
                }
            } catch (\Throwable $e) {
                // Ignore during fresh migration
            }

            $view->with(compact('pendingVerificationCount', 'sellerPendingOrdersCount'));
        });
    }
}
