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

namespace Seat\Notifications\Notifications\Seat\Slack;

use Illuminate\Notifications\Messages\SlackMessage;
use Seat\Eveapi\Models\RefreshToken;
use Seat\Notifications\Notifications\AbstractSlackNotification;
use Seat\Web\Models\User;

/**
 * Class EnabledToken.
 *
 * @package Seat\Notifications\Notifications\Seat\Slack
 */
class EnabledToken extends AbstractSlackNotification
{
    protected const CONTENT = 'A corporation members token has been enabled!';

    /**
     * @var \Seat\Eveapi\Models\RefreshToken
     */
    protected $token;

    /**
     * EnabledToken constructor.
     *
     * @param  \Seat\Eveapi\Models\RefreshToken  $token
     */
    public function __construct(RefreshToken $token)
    {
        $this->token = $token;
    }

    /**
     * Get the Slack representation of the notification.
     *
     * @param  $notifiable
     * @return \Illuminate\Notifications\Messages\SlackMessage
     */
    public function toSlack($notifiable)
    {
        return (new SlackMessage)
            ->success()
            ->content(static::CONTENT)
            ->from('SeAT State of Things')
            ->attachment(function ($attachment) {
                $owner = User::where('id', $this->token->user_id)
                    ->first();

                $corporation_id = $this->token->affiliation->corporation_id;

                $attachment->title(
                    'Token Details',
                    $corporation_id ? route('seatcore::corporation.view.tracking', ['corporation' => $corporation_id]) : null
                )->fields([
                    'Character Name' => $this->token->character->name ?? trans('web::seat.unknown'),
                    'Main Character' => $owner->name ?? trans('web::seat.unknown'),
                ]);
            });
    }
}
