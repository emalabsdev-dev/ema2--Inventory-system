<?php

namespace App\Providers;

use App\Models\AccountsPayable;
use App\Models\AccountsPayablePayment;
use App\Models\AccountsReceivable;
use App\Models\AccountsReceivablePayment;
use App\Models\Category;
use App\Models\Client;
use App\Models\CustomerReturn;
use App\Models\CustomerReturnItem;
use App\Models\DocumentAttachment;
use App\Models\InventoryMovement;
use App\Models\Kardex;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Role;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockCount;
use App\Models\StockCountItem;
use App\Models\Supplier;
use App\Models\SupplierReturn;
use App\Models\SupplierReturnItem;
use App\Models\SystemSetting;
use App\Models\TransferOrder;
use App\Models\TransferOrderItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Observers\AuditObserver;
use App\Observers\CacheInvalidationObserver;
use App\Support\AuditLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerAuditObservers();
        $this->registerAuditEvents();

        Password::defaults(function () {
            return Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(5)->by($request->string('email').'|'.$request->ip());
        });
    }

    private function getUserIdentifier(User $user): ?string
    {
        $id = $user->getAuthIdentifier();

        return is_string($id) ? $id : null;
    }

    private function registerAuditObservers(): void
    {
        foreach ([
            User::class,
            Role::class,
            Category::class,
            Client::class,
            Supplier::class,
            Warehouse::class,
            WarehouseProduct::class,
            Product::class,
            InventoryMovement::class,
            Kardex::class,
            PurchaseOrder::class,
            PurchaseOrderItem::class,
            Sale::class,
            SaleItem::class,
            TransferOrder::class,
            TransferOrderItem::class,
            StockCount::class,
            StockCountItem::class,
            SystemSetting::class,
            CustomerReturn::class,
            CustomerReturnItem::class,
            SupplierReturn::class,
            SupplierReturnItem::class,
            DocumentAttachment::class,
            AccountsReceivable::class,
            AccountsReceivablePayment::class,
            AccountsPayable::class,
            AccountsPayablePayment::class,
        ] as $model) {
            $model::observe(AuditObserver::class);
            $model::observe(CacheInvalidationObserver::class);
        }
    }

    private function registerAuditEvents(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            if (! $event->user instanceof User) {
                return;
            }

            $user = $event->user;
            $userId = $this->getUserIdentifier($user);
            AuditLogger::log('auth.login', 'users', 'login', $user, null, ['email' => $user->email], 'Inicio de sesión', $userId);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if (! $event->user instanceof User) {
                return;
            }

            $user = $event->user;
            $userId = $this->getUserIdentifier($user);
            AuditLogger::log('auth.logout', 'users', 'logout', $user, null, ['email' => $user->email], 'Cierre de sesión', $userId);
        });

        Event::listen(PasswordReset::class, function (PasswordReset $event): void {
            if (! $event->user instanceof User) {
                return;
            }

            $user = $event->user;
            $userId = $this->getUserIdentifier($user);
            AuditLogger::log('auth.password_reset', 'users', 'password_changed', $user, null, ['email' => $user->email], 'Cambio de contraseña', $userId);
        });
    }
}
