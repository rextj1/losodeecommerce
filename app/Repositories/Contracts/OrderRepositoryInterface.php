<?php

namespace App\Repositories\Contracts;

use App\Models\Order;

interface OrderRepositoryInterface
{
    /**
     * Create an order record.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Order;

    /**
     * Load order relations needed by API responses.
     */
    public function loadRelations(Order $order): Order;
}
