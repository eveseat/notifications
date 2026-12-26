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

namespace Seat\Notifications\Traits;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Seat\Notifications\Jobs\AbstractNotificationJob;
use Seat\Notifications\Models\NotificationHistory;
use Throwable;

trait NotificationDispatchTool
{
    public function mapGroups($groups) {
        return $groups
            ->map(function ($group) {
                return $group->integrations->map(function ($channel) use ($group) {

                    // extract the route value from settings field
                    $setting = (array) $channel->settings;
                    $key = array_key_first($setting);
                    $route = $setting[$key];

                    // build a composite object build with channel and route
                    return (object) [
                        'group_id' => $group->id,
                        'group_name' => $group->name,
                        'source' => sprintf('integration "%s" (#%d), group "%s" (#%d)', $channel->name, $channel->id, $group->name, $group->id),
                        'suppress_duplicate_notifications' => $group->suppress_duplicate_notifications,
                        'channel' => $channel->type,
                        'route' => $route,
                        'mentions' => $group->mentions->filter(function ($mention) use ($channel) {
                            return $mention->getType()->type === $channel->type;
                        }),
                    ];
                });
            })
            ->flatten();
    }

    /**
     * @param  string  $alert_type
     * @param  \Illuminate\Support\Collection  $groups
     * @param  callable  $notification_creation_callback
     * @param  array|null  $suppression_key  Scalars identifying the event, or null when it must never be suppressed.
     * @param  int[]  $suppression_windows  Time windows the event belongs to. Sharing one with an earlier copy makes it a duplicate.
     */
    public function dispatchNotifications($alert_type, $groups, $notification_creation_callback, ?array $suppression_key = null, array $suppression_windows = [0])
    {
        // loop over each group candidate and collect available integrations
        $integrations = $this->mapGroups($groups);

        $handlers = config(sprintf('notifications.alerts.%s.handlers', $alert_type), []);
        // if the notification is unsupported (no handlers available), log and interrupt
        if (empty($handlers)) {
            logger()->debug('Unsupported notification type.', [
                'type' => $alert_type,
            ]);

            return;
        }

        // attempt to enqueue a notification for each routing candidate
        $integrations->each(function ($integration) use ($alert_type, $notification_creation_callback, $handlers, $suppression_key, $suppression_windows) {
            if (array_key_exists($integration->channel, $handlers)) {

                // extract handler from the list
                $handler = $handlers[$integration->channel];

                $notification = $notification_creation_callback($handler);
                $notification->setMentions($integration->mentions);

                if ($notification instanceof AbstractNotificationJob)
                    $notification->source = $integration->source;

                if ($integration->suppress_duplicate_notifications && ! is_null($suppression_key)) {
                    $hashes = $this->claimNotification($integration, $alert_type, $suppression_key, $suppression_windows);

                    // another copy of this event has already been queued for this destination
                    if (is_null($hashes))
                        return;

                    $notification->suppression_hashes = $hashes;
                }

                try {
                    Notification::route($integration->channel, $integration->route)
                        ->notify($notification);
                } catch (Throwable $exception) {
                    if (! is_null($suppression_key))
                        $notification->releaseSuppressionClaim();

                    throw $exception;
                }
            }
        });
    }

    /**
     * Claim an event for a destination. The primary key on hash makes this safe across workers.
     *
     * @param  object  $integration
     * @param  string  $alert_type
     * @param  array  $suppression_key
     * @param  int[]  $suppression_windows
     * @return string[]|null the claimed hashes, or null if any of them was already claimed
     */
    private function claimNotification(object $integration, string $alert_type, array $suppression_key, array $suppression_windows): ?array
    {
        // sorted so concurrent workers lock the rows in the same order
        $hashes = collect($suppression_windows)->map(fn ($window) => hash('sha256', serialize([
            $integration->group_id,
            $integration->channel,
            $integration->route,
            $alert_type,
            $suppression_key,
            $window,
        ])))->sort()->values();

        $claims = $hashes->map(fn ($hash) => [
            'hash' => $hash,
            'type' => $alert_type,
            'name' => $integration->group_name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            // all or nothing, retried on deadlock
            DB::transaction(fn () => NotificationHistory::insert($claims->all()), 5);
        } catch (UniqueConstraintViolationException) {
            return null;
        }

        return $hashes->all();
    }
}
