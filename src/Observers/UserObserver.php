<?php

/*
 * This file is part of SeAT
 *
 * Copyright (C) 2015 to present Leon Jacobs
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along
 * with this program; if not, write to the Free Software Foundation, Inc.,
 * 51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA.
 */

namespace Seat\Notifications\Observers;

use Seat\Notifications\Models\NotificationGroup;
use Seat\Notifications\Traits\NotificationDispatchTool;
use Seat\Web\Models\User;

/**
 * Class UserNotificationObserver.
 *
 * @package Seat\Notifications\Observers
 */
class UserObserver
{
    use NotificationDispatchTool;

    /**
     * @param  \Seat\Web\Models\User  $user
     */
    public function created(User $user)
    {
        logger()->debug(
            sprintf('[Notifications][%d] User Account - Queuing job due to new user account creation.', $user->id));

        $this->dispatch($user, 'created_user');
    }

    /**
     * @param  \Seat\Web\Models\User  $user
     */
    public function deleted(User $user)
    {
        logger()->debug(
            sprintf('[Notifications][%d] User Account - Queuing job due to user account deletion.', $user->id));

        $this->dispatch($user, 'deleted_user');
    }

    /**
     * Queue notification based on User Creation or Deletion.
     *
     * @param  \Seat\Web\Models\User  $user
     * @param  string  $type
     */
    private function dispatch(User $user, string $type)
    {
        $groups = NotificationGroup::with('alerts')
            ->whereHas('alerts', function ($query) use ($type) {
                $query->where('alert', $type);
            })->get();

        $this->dispatchNotifications($type, $groups, function ($notificationClass) use ($user) {
            return new $notificationClass($user);
        });
    }
}
