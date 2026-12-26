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

namespace Seat\Notifications\Notifications\Seat\Discord;

use Seat\Notifications\Notifications\AbstractDiscordNotification;
use Seat\Notifications\Services\Discord\Messages\DiscordEmbed;
use Seat\Notifications\Services\Discord\Messages\DiscordMessage;
use Seat\Web\Models\User;

/**
 * Class DeletedUser.
 *
 * @package Seat\Notifications\Notifications\Seat\Discord
 */
class DeletedUser extends AbstractDiscordNotification
{
    /**
     * The account is gone once this is sent, so keep its details instead of the model.
     *
     * @var string
     */
    private string $account_name;

    /**
     * @var string
     */
    private string $main_character;

    /**
     * @var string
     */
    private string $last_login;

    /**
     * DeletedUser constructor.
     *
     * @param  \Seat\Web\Models\User  $user
     */
    public function __construct(User $user)
    {
        $this->account_name = $user->name;
        $this->main_character = $user->main_character->name ?? trans('web::seat.unknown');
        $this->last_login = $user->last_login ? carbon($user->last_login)->toRfc7231String() : '-';
    }

    /**
     * @param  DiscordMessage  $message
     * @param  $notifiable
     */
    public function populateMessage(DiscordMessage $message, $notifiable)
    {
        $message
            ->content('A SeAT account was deleted!')
            ->embed(function (DiscordEmbed $embed) {
                $embed->timestamp(carbon());
                $embed->author(
                    'SeAT State of Things',
                    asset('web/img/favicon/apple-icon-180x180.png'));

                $embed->fields([
                    'Account Name' => $this->account_name,
                    'Main Character' => $this->main_character,
                    'Last Login' => $this->last_login,
                ]);
            })
            ->error();
    }
}
