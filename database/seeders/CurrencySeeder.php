<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['country_name' => 'United Arab Emirates', 'currency_name' => 'UAE Dirham', 'code' => 'AED', 'symbol' => 'AED', 'position' => 'left'],
            ['country_name' => 'Saudi Arabia', 'currency_name' => 'Saudi Riyal', 'code' => 'SAR', 'symbol' => 'SAR', 'position' => 'left'],
            ['country_name' => 'Qatar', 'currency_name' => 'Qatari Riyal', 'code' => 'QAR', 'symbol' => 'QAR', 'position' => 'left'],
            ['country_name' => 'Kuwait', 'currency_name' => 'Kuwaiti Dinar', 'code' => 'KWD', 'symbol' => 'KWD', 'position' => 'left'],
            ['country_name' => 'Bahrain', 'currency_name' => 'Bahraini Dinar', 'code' => 'BHD', 'symbol' => 'BHD', 'position' => 'left'],
            ['country_name' => 'Oman', 'currency_name' => 'Omani Rial', 'code' => 'OMR', 'symbol' => 'OMR', 'position' => 'left'],
            ['country_name' => 'Singapore', 'currency_name' => 'Singapore Dollar', 'code' => 'SGD', 'symbol' => 'S$', 'position' => 'left'],
            ['country_name' => 'Hong Kong', 'currency_name' => 'Hong Kong Dollar', 'code' => 'HKD', 'symbol' => 'HK$', 'position' => 'left'],
            ['country_name' => 'United States', 'currency_name' => 'US Dollar', 'code' => 'USD', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'European Union', 'currency_name' => 'Euro', 'code' => 'EUR', 'symbol' => '€', 'position' => 'left'],
            ['country_name' => 'United Kingdom', 'currency_name' => 'British Pound', 'code' => 'GBP', 'symbol' => '£', 'position' => 'left'],
            ['country_name' => 'India', 'currency_name' => 'Indian Rupee', 'code' => 'INR', 'symbol' => '₹', 'position' => 'left'],
            ['country_name' => 'Australia', 'currency_name' => 'Australian Dollar', 'code' => 'AUD', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'Canada', 'currency_name' => 'Canadian Dollar', 'code' => 'CAD', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'Japan', 'currency_name' => 'Japanese Yen', 'code' => 'JPY', 'symbol' => '¥', 'position' => 'left'],
            ['country_name' => 'Switzerland', 'currency_name' => 'Swiss Franc', 'code' => 'CHF', 'symbol' => 'CHF', 'position' => 'right'],
            ['country_name' => 'China', 'currency_name' => 'Chinese Yuan', 'code' => 'CNY', 'symbol' => '¥', 'position' => 'left'],
            ['country_name' => 'Sweden', 'currency_name' => 'Swedish Krona', 'code' => 'SEK', 'symbol' => 'kr', 'position' => 'right'],
            ['country_name' => 'New Zealand', 'currency_name' => 'New Zealand Dollar', 'code' => 'NZD', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'Mexico', 'currency_name' => 'Mexican Peso', 'code' => 'MXN', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'Norway', 'currency_name' => 'Norwegian Krone', 'code' => 'NOK', 'symbol' => 'kr', 'position' => 'right'],
            ['country_name' => 'South Korea', 'currency_name' => 'South Korean Won', 'code' => 'KRW', 'symbol' => '₩', 'position' => 'left'],
            ['country_name' => 'Turkey', 'currency_name' => 'Turkish Lira', 'code' => 'TRY', 'symbol' => '₺', 'position' => 'left'],
            ['country_name' => 'Russia', 'currency_name' => 'Russian Ruble', 'code' => 'RUB', 'symbol' => '₽', 'position' => 'right'],
            ['country_name' => 'Brazil', 'currency_name' => 'Brazilian Real', 'code' => 'BRL', 'symbol' => 'R$', 'position' => 'left'],
            ['country_name' => 'South Africa', 'currency_name' => 'South African Rand', 'code' => 'ZAR', 'symbol' => 'R', 'position' => 'left'],
            ['country_name' => 'Egypt', 'currency_name' => 'Egyptian Pound', 'code' => 'EGP', 'symbol' => 'E£', 'position' => 'left'],
            ['country_name' => 'Nigeria', 'currency_name' => 'Nigerian Naira', 'code' => 'NGN', 'symbol' => '₦', 'position' => 'left'],
            ['country_name' => 'Kenya', 'currency_name' => 'Kenyan Shilling', 'code' => 'KES', 'symbol' => 'KSh', 'position' => 'left'],
            ['country_name' => 'Pakistan', 'currency_name' => 'Pakistani Rupee', 'code' => 'PKR', 'symbol' => '₨', 'position' => 'left'],
            ['country_name' => 'Bangladesh', 'currency_name' => 'Bangladeshi Taka', 'code' => 'BDT', 'symbol' => '৳', 'position' => 'left'],
            ['country_name' => 'Indonesia', 'currency_name' => 'Indonesian Rupiah', 'code' => 'IDR', 'symbol' => 'Rp', 'position' => 'left'],
            ['country_name' => 'Vietnam', 'currency_name' => 'Vietnamese Dong', 'code' => 'VND', 'symbol' => '₫', 'position' => 'right'],
            ['country_name' => 'Thailand', 'currency_name' => 'Thai Baht', 'code' => 'THB', 'symbol' => '฿', 'position' => 'left'],
            ['country_name' => 'Malaysia', 'currency_name' => 'Malaysian Ringgit', 'code' => 'MYR', 'symbol' => 'RM', 'position' => 'left'],
            ['country_name' => 'Philippines', 'currency_name' => 'Philippine Peso', 'code' => 'PHP', 'symbol' => '₱', 'position' => 'left'],
            ['country_name' => 'Israel', 'currency_name' => 'Israeli New Shekel', 'code' => 'ILS', 'symbol' => '₪', 'position' => 'left'],
            ['country_name' => 'Argentina', 'currency_name' => 'Argentine Peso', 'code' => 'ARS', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'Chile', 'currency_name' => 'Chilean Peso', 'code' => 'CLP', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'Colombia', 'currency_name' => 'Colombian Peso', 'code' => 'COP', 'symbol' => '$', 'position' => 'left'],
            ['country_name' => 'Peru', 'currency_name' => 'Peruvian Sol', 'code' => 'PEN', 'symbol' => 'S/', 'position' => 'left'],
        ];

        // Safe to re-run: updates by code, never removes currencies already in use
        foreach ($currencies as $currency) {
            Currency::updateOrCreate(['code' => $currency['code']], $currency);
        }
    }
}
