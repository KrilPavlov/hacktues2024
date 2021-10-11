<?php


namespace App\Facades;


use App\Models\Type;
use URL;

class TypesHelper
{
    private $app;
    private $request;
    private $url;
    private $routeNames;

    public function __construct()
    {
        $this->app = app();
        $this->request = $this->app['request'];
        $this->url = $this->app['url'];
        $this->routeNames = [
            'categories.show',
            'categories.show.page'
        ];
    }

    public function setType()
    {
        $type = $this->request->segment(1);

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

    public function getTypeUrl($type, $category)
    {
        if (is_null($type)) {
            return URL::to("/{$category}");
        }

        return URL::to("/{$type}/{$category}");
    }
}
