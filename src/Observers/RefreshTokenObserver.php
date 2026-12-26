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

use Seat\Eveapi\Models\RefreshToken;
use Seat\Notifications\Models\NotificationGroup;
use Seat\Notifications\Traits\NotificationDispatchTool;
use Throwable;

/**
 * Class RefreshTokenObserver.
 *
 * @package Seat\Notifications\Observers
 */
class RefreshTokenObserver
{
    use NotificationDispatchTool;

    /**
     * Seconds during which a token disabled again without being restored is not reported.
     */
    const REPEAT_DELAY = 3600;

    /**
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     */
    public function created(RefreshToken $token)
    {
        cache()->forget($this->getCacheKey($token));

        // groups are matched by corporation - when it is still unknown, CharacterAffiliationObserver takes over
        if (! $token->affiliation()->exists())
            return;

        $this->reportRegistration($token);
    }

    /**
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     */
    public function reportRegistration(RefreshToken $token)
    {
        // an affiliation can be created again during the first day, report the character once
        $key = sprintf('notifications.registered_token.%d.%d', $token->character_id, $token->created_at->timestamp);

        if (! cache()->add($key, true, now()->addDay()))
            return;

        logger()->debug(
            sprintf('[Notifications][%d] Access Token - Queuing job due to first access token.', $token->character_id));

        $this->dispatch($token, 'registered_token');
    }

    /**
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     */
    public function deleted(RefreshToken $token)
    {
        // the user is being deleted, there will be nothing left to report on
        if ($token->isForceDeleting())
            return;

        // every queued job using a revoked token deletes it again, report it once
        if (! cache()->add($this->getCacheKey($token), true, self::REPEAT_DELAY))
            return;

        logger()->debug(
            sprintf('[Notifications][%d] Access Token - Queuing job due to removed access token.', $token->character_id));

        $this->dispatch($token, 'disabled_token');
    }

    /**
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     */
    public function restored(RefreshToken $token)
    {
        cache()->forget($this->getCacheKey($token));

        logger()->debug(
            sprintf('[Notifications][%d] Access Token - Queuing job due to restored access token.', $token->character_id));

        $this->dispatch($token, 'enabled_token');
    }

    /**
     * Report a character removed from an account by its user.
     *
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     */
    public function reportUnlink(RefreshToken $token)
    {
        logger()->debug(
            sprintf('[Notifications][%d] Access Token - Queuing job due to unlinked character.', $token->character_id));

        $this->dispatch($token, 'unlinked_token');
    }

    /**
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     * @param  string  $type
     */
    private function dispatch(RefreshToken $token, string $type)
    {
        // a failing alert must not interrupt a login or a job
        try {
            $groups = NotificationGroup::with('alerts', 'affiliations')
                ->whereHas('alerts', function ($query) use ($type) {
                    $query->where('alert', $type);
                })->whereHas('affiliations', function ($query) use ($token) {
                    $query->where('affiliation_id', $token->character_id);
                    $query->orWhere('affiliation_id', $token->affiliation->corporation_id);
                })->get();

            $this->dispatchNotifications($type, $groups, function ($notificationClass) use ($token, $type) {
                $notification = new $notificationClass($token);

                // the login which registers a character stores its name after the token
                return $type === 'registered_token' ? $notification->delay(60) : $notification;
            });
        } catch (Throwable $exception) {
            logger()->error($exception->getMessage());

            // allow the next attempt to report it
            cache()->forget($this->getCacheKey($token));
        }
    }

    /**
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     * @return string
     */
    private function getCacheKey(RefreshToken $token): string
    {
        return sprintf('notifications.disabled_token.%d', $token->character_id);
    }
}
