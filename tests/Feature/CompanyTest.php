<?php

use App\Models\User;

test('authenticated user can access company index', function () {

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('companies.index'))
        ->assertStatus(200);

});