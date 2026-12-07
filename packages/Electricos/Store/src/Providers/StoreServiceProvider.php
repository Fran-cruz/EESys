<?php

namespace Electricos\Store\Providers;

use Electricos\Store\Http\Requests\RegistrationRequest;
use Electricos\Store\Payment\CardOffline;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Webkul\Shop\Http\Requests\Customer\RegistrationRequest as BagistoRegistrationRequest;
use Webkul\Theme\ViewRenderEventManager;

class StoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BagistoRegistrationRequest::class, RegistrationRequest::class);

        config(['payment_methods.cardoffline' => [
            'code' => 'cardoffline',
            'title' => 'Tarjeta (cobro aparte)',
            'description' => 'Tarjeta (cobro aparte)',
            'class' => CardOffline::class,
            'active' => true,
            'sort' => 3,
        ]]);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'electricos');
        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'electricos');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Event::listen('bagisto.admin.sales.order.shipping_address.after', static function (ViewRenderEventManager $eventManager): void {
            $eventManager->addTemplate('electricos::admin.address-map');
        });

        Event::listen('bagisto.admin.sales.order.payment-method.after', static function (ViewRenderEventManager $eventManager): void {
            $eventManager->addTemplate('electricos::admin.transfer-proof');
        });

        foreach (['bagisto.shop.customers.account.addresses.create_form_controls.after', 'bagisto.shop.customers.account.address.edit_form_controls.after'] as $event) {
            Event::listen($event, static function (ViewRenderEventManager $eventManager): void {
                $eventManager->addTemplate('electricos::customers.address-map-field');
            });
        }

        Event::listen('bagisto.shop.checkout.onepage.address.form.phone.after', static function (ViewRenderEventManager $eventManager): void {
            $eventManager->addTemplate('electricos::checkout.address-map-field');
        });

        Event::listen('bagisto.shop.layout.body.after', static function (ViewRenderEventManager $eventManager): void {
            if (request()->routeIs('shop.customers.account.addresses.create', 'shop.customers.account.addresses.edit')) {
                $eventManager->addTemplate('electricos::customers.address-map-script');
            }

            if (request()->routeIs('shop.checkout.onepage.index')) {
                $eventManager->addTemplate('electricos::checkout.address-map-script');
            }
        });

        Event::listen('bagisto.shop.customers.signup_form.email.after', static function (ViewRenderEventManager $eventManager): void {
            $eventManager->addTemplate('electricos::customers.phone-field');
        });
    }
}
