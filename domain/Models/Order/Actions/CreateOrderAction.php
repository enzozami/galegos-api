<?php

namespace Gal\Models\Order\Actions;

use Gal\Models\Order\DTOs\CreateOrderDto;
use Gal\Models\Order\Enums\OrderTypeEnum;
use Gal\Models\Order\Order;
use Gal\Models\User\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

final class CreateOrderAction
{
    public function handle(User $user, CreateOrderDto $dto): Order
    {
        return DB::transaction(function () use ($user, $dto) {
            $order = new Order();

            $order->user()->associate($user);
            $order->payment_method_id = $dto->paymentMethodId;
            $order->type = $dto->type->value;

            if ($dto->type === OrderTypeEnum::DELIVERY) {
                $address = $user->addresses()->findOrFail($dto->addressId);
                $order->address()->associate($address);

                if($dto->changeFor !== null && $dto->changeFor > 0) {
                    $order->change_for = $dto->changeFor;
                }
            }

            $total = collect($dto->products)->sum(fn($product) => $product->price * $product->quantity);

            $order->total_price = $total;

            $order->save();

            $items = collect($dto->products)->map(fn ($product) => $product->toArray());

            $order->orderItems()->createMany($items);

            return $order;
        });
    }
}
