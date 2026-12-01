<?php

namespace Gal\Models\User;

use Database\Factories\UserFactory;
use Gal\Base\Traits\HasUuidRouteKey;
use Gal\Models\Address\Address;
use Gal\Models\Order\Order;
use Gal\Models\Product\Product;
use Gal\Models\User\Enums\UserEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'birth_date', 'phone_number', 'cpf'])]
#[Hidden(['id', 'password', 'remember_token', 'type', 'status'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids, HasApiTokens, HasUuidRouteKey {
        HasUuidRouteKey::uniqueIds insteadof HasUuids;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'birth_date' => 'date',
            'phone_number' => 'string',
            'cpf' => 'string',
            'last_order' => 'datetime',
            'type' => UserEnum::class,
        ];
    }

    public function isAdmin(): bool
    {
        return $this->type === UserEnum::ADMIN;
    }

    public function isCustomer(): bool
    {
        return $this->type === UserEnum::CUSTOMER;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'created_by');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }
}
