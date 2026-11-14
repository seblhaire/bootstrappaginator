<?php

namespace Seblhaire\BootstrapPaginator\Facades;

use Illuminate\Support\Facades\Facade;

class BootstrapPaginator extends Facade {

    protected static function getFacadeAccessor() {
        return 'BootstrapPaginatorService';
    }
}
