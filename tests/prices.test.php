<?php

declare(strict_types=1);

use Leaf\Billing\Stripe;

test('a price becomes a whole number of the smallest unit', function () {
    $minorUnits = new ReflectionMethod(Stripe::class, 'minorUnits');

    if (PHP_VERSION_ID < 80100) {
        $minorUnits->setAccessible(true);
    }

    expect($minorUnits->invoke(null, 19.99))->toBe(1999);
    expect($minorUnits->invoke(null, 8.2))->toBe(820);
    expect($minorUnits->invoke(null, '1.15'))->toBe(115);
    expect($minorUnits->invoke(null, 500))->toBe(50000);
});
