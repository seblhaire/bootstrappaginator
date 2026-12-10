<?php

namespace Seblhaire\BootstrapPaginator\Facades;

use Illuminate\Support\Facades\Facade;

final class BootstrapPaginator extends Facade {

    protected static function getFacadeAccessor() {
        return 'BootstrapPaginatorService';
    }
}
