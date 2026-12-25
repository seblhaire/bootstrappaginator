<?php

namespace Seblhaire\BootstrapPaginator\Contracts;

use Seblhaire\BootstrapPaginator\Classes\BootstrapPaginator;
/**
 *
 * @author seb
 */
interface BootstrapPaginatorContract {

    public function init(
        string $currentitem, //item where to init paginator 
        string $currentroute, // route to use
        array $options = [] // paginator options
    ): BootstrapPaginator;
}
