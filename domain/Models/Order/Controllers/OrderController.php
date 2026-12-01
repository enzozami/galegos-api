<?php

namespace Gal\Models\Order\Controllers;

use App\Http\Controllers\Controller;
use Gal\Models\Order\Actions\CreateOrderAction;
use Gal\Models\Order\DTOs\CreateOrderDto;
use Gal\Models\Order\Requests\StoreOrderRequest;
use Gal\Models\Order\Resources\OrderResource;

class OrderController extends Controller
{
    public function index() {}
    public function store(StoreOrderRequest $request, CreateOrderAction $action): OrderResource
    {
        $order = $action->handle(
            user: $request->user(),
            dto: CreateOrderDto::fromRequest($request),
        );

        return new OrderResource($order);
    }
    public function show() {}
    public function update() {}
    public function destroy() {}
}
