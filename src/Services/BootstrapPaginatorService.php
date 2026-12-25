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

    public function init(
        string $currentitem, //item where to init paginator 
        string $currentroute, // route to use
        array $options = [] // paginator options
    ): BootstrapPaginator {
        return new BootstrapPaginator($currentitem, $currentroute, $options);
    }
}
