<?php

use App\Models\User;

test('a guest is redirected to login for the admin area', function () {
    $this->get(route('admin.disputes.index'))->assertRedirect(route('login'));
});

test('a regular authenticated user is forbidden from the admin area', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.disputes.index'))
        ->assertForbidden();
});

test('an admin can view the disputes index', function () {
    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    $this->actingAs($admin)
        ->get(route('admin.disputes.index'))
        ->assertOk();
});
