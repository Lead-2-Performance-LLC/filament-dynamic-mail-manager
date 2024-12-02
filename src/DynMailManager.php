<?php

namespace Yebor974\FilamentDynMailManager;

use Illuminate\Mail\MailManager;
use Illuminate\Support\Arr;
use Illuminate\Support\ConfigurationUrlParser;

class DynMailManager extends MailManager
{

    /**
     * Get the mail connection configuration from database (id)
     *
     * @param  string  $name
     * @return array
     */
    protected function getConfig(string $name)
    {
        $mailer = config('filament-dyn-mail-manager.models.dynMailManagerMailer')::query()
            ->firstWhere('slug', '=', $name);

        if(!$mailer || !$mailer->config) {
            return parent::getConfig($name);
        }

        $configCollect = collect($mailer->config);
        $config = $configCollect->except('service')->union($configCollect->get('service'))->toArray();

        if (isset($config['url'])) {
            $config = array_merge($config, (new ConfigurationUrlParser)->parseConfiguration($config));

            $config['transport'] = Arr::pull($config, 'driver');
        }

        return $config;
    }

}
