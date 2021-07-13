<?php


namespace App\Facades;


use App\Models\Type;
use Illuminate\Routing\RouteCollection;

class TypesHelper
{
    private $app;
    private $request;
    private $url;

    public function __construct()
    {
        $this->app = app();
        $this->request = $this->app['request'];
        $this->url = $this->app['url'];
    }

    public function setType($type = null)
    {
        if (empty($type) || !\is_string($type)) {
            // If the type has not been passed through the function
            // it tries to get it from the first segment of the url
            $type = $this->request->segment(1);

            // Default type
            if (!$type) {
                $type = null;
            }
        }

        $types = Type::published()->get()->pluck('url')->toArray();

        if (in_array($type, $types)) {
            $type = Type::where('url', $type)->first();
            if ($type) {
                session(['type' => $type->id]);
                return $type->url;
            }
        }

        return null;
    }

    public function getTypeUrl($type = null, $route = null, $params = [])
    {
        $routeCollection = new RouteCollection();
        $url = $routeCollection->getByName($route);

        return $url;

        /*if (empty($url)) {
            if (!empty($this->routeName)) {
                return $this->getURLFromRouteNameTranslated($locale, $this->routeName, $attributes, $forceDefaultLocation);
            }

            $url = $this->request->fullUrl();
        } else {
            $url = $this->url->to($url);
        }*/
    }
}
