<?php
namespace App\Routing;

use Illuminate\Routing\UrlGenerator as BaseUrlGenerator;

class UrlGenerator extends BaseUrlGenerator
{
    public function route($name, $parameters = [], $absolute = true)
    {
        $url = parent::route($name, $parameters, $absolute);
        return str_ends_with($url, '/') ? $url : $url . '/';
    }
}
