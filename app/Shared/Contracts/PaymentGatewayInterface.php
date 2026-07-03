<?php

namespace App\Shared\Contracts;

use App\Domains\User\Models\User;

interface PaymentGatewayInterface
{
    public function createCustomer(User $user, array $options = []): string;

    public function createCheckoutSession(User $user, string $priceId, array $options = []): string;

    public function cancelSubscription(User $user): void;

    public function resumeSubscription(User $user): void;
}
