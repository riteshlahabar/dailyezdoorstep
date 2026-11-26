<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */

    // php artisan db:seed --class=DatabaseSeeder
    public function run()
    {

        $this->call(AllLanguagesSeeder::class);
        $this->call(AppSettingsSeeder::class);
        $this->call(BannersSeeder::class);
        $this->call(BannerTranslationsSeeder::class);
        $this->call(CartsSeeder::class);
        $this->call(CmsContentsSeeder::class);
        $this->call(ContactUsSeeder::class);
        $this->call(CouponsSeeder::class);
        $this->call(CurrenciesSeeder::class);
        $this->call(DeliveryAddressesSeeder::class);
        $this->call(DeliveryAreasSeeder::class);
        $this->call(DriversSeeder::class);
        $this->call(FavoritesSeeder::class);
        $this->call(LanguagesSeeder::class);
        $this->call(ModelHasPermissionsSeeder::class);
        $this->call(ModelHasRolesSeeder::class);
        $this->call(NonWorkingDaysSeeder::class);
        $this->call(NotificationsSeeder::class);
        $this->call(OrderCancelRequestSeeder::class);
        $this->call(OrdersProductsDeliverySeeder::class);
        $this->call(OrdersProductsSeeder::class);
        $this->call(OrdersSeeder::class);
        $this->call(OrderStatusSeeder::class);
        $this->call(PartnersSeeder::class);
        $this->call(PartnersTranslationsSeeder::class);
        $this->call(PasswordResetsSeeder::class);
        $this->call(ProductsSeeder::class);
        $this->call(ProductTranslationsSeeder::class);
        $this->call(PushNotificationsSeeder::class);
        $this->call(TimeslotsSeeder::class);
        $this->call(TimeslotsTranslationsSeeder::class);
        $this->call(UserAuthLoginsSeeder::class);
        $this->call(UserCardDetailsSeeder::class);
        $this->call(UserPaymentsSeeder::class);
        $this->call(UsersSeeder::class);
        $this->call(UserWalletsSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(PermissionTableSeeder::class);
        $this->call(RoleHasPermissionSeeder::class);
        $this->call(TranslationsAPIKeywordSeeder::class);
        $this->call(TranslationsKeywordSeeder::class);
        $this->call(TranslationsKeywordInArabicSeeder::class);
        $this->call(TranslationsAPIArabicKeywordSeeder::class);
        $this->call(CreateTranslationsFileOfDefaultLang::class);

    }
}
