<?php

namespace Tests\Feature;

use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ReservationRoutesTest extends TestCase
{
    public function test_availability_route_has_the_expected_name_and_url(): void
    {
        $route = Route::getRoutes()->getByName('reservation.available');

        $this->assertNotNull($route);
        $this->assertSame('reservation/available-schedules', $route->uri());
        $this->assertSame(
            ReservationController::class . '@availableSchedules',
            $route->getActionName()
        );
    }
}
