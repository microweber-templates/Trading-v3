<?php

namespace Templates\Trading\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TradingTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Trading';

    protected string $moduleNameLower = 'trading';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
