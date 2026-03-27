<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        \Illuminate\Support\Facades\Blade::directive('vite', function ($expression) {
            return "<?php 
                \$assets = $expression;
                \$isHot = file_exists(public_path('hot'));
                if (\$isHot) {
                    \$url = rtrim(file_get_contents(public_path('hot')));
                    foreach ((array)\$assets as \$asset) {
                        if (str_ends_with(\$asset, '.css')) {
                            echo \"<link rel='stylesheet' href='{\$url}/{\$asset}'>\";
                        } else {
                            echo \"<script type='module' src='{\$url}/{\$asset}'></script>\";
                        }
                    }
                } else {
                    \$manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
                    foreach ((array)\$assets as \$asset) {
                        if (isset(\$manifest[\$asset])) {
                            \$file = \$manifest[\$asset]['file'];
                            if (str_ends_with(\$file, '.css')) {
                                echo \"<link rel='stylesheet' href='/build/{\$file}'>\";
                            } else {
                                echo \"<script type='module' src='/build/{\$file}'></script>\";
                            }
                            if (isset(\$manifest[\$asset]['css'])) {
                                foreach (\$manifest[\$asset]['css'] as \$cssFile) {
                                    echo \"<link rel='stylesheet' href='/build/{\$cssFile}'>\";
                                }
                            }
                        }
                    }
                }
            ?>";
        });
    }
}
