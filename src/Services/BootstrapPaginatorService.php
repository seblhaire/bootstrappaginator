<?php

namespace Seblhaire\BootstrapPaginator\Services;

use Seblhaire\BootstrapPaginator\Classes\BootstrapPaginator;
use Seblhaire\BootstrapPaginator\Contracts\BootstrapPaginatorContract;
/**
 * Description of BootstrapPaginatorService
 *
 * @author seb
 */
final class BootstrapPaginatorService implements BootstrapPaginatorContract {

    public function init($currentitem, $currentroute, $options = []) {
        return new BootstrapPaginator($currentitem, $currentroute, $options);
    }
}
