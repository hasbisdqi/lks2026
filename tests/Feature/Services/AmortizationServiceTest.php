<?php

use App\Models\User;
use App\Services\AmortizationService;

it('calculates amortization correctly for 12 months', function () {
    $service = new AmortizationService;

    // 10,000,000 at 12% for 12 months -> ~888,487
    $result = $service->calculate(10000000, 12, 12);

    expect($result)->not->toBeEmpty()
        ->and($result['table'])->toHaveCount(12)
        ->and(round($result['monthly_payment']))->toBe(888488.0);
});

it('renders the simulator page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/simulator')
        ->assertSuccessful()
        ->assertSee('Simulasi Pembiayaan');
});

it('updates calculation upon input change in Livewire', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('amortization-simulator')
        ->set('amount', 5000000)
        ->set('interestRate', 10)
        ->set('tenor', 6)
        ->assertSet('result.table.0.month', 1);
});
