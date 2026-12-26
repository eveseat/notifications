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

namespace Seat\Notifications\Notifications\Seat\Mail;

use Illuminate\Notifications\Messages\MailMessage;
use Seat\Notifications\Notifications\AbstractMailNotification;
use Seat\Web\Models\User;

/**
 * Class DeletedUser.
 *
 * @package Seat\Notifications\Notifications\Seat\Mail
 */
class DeletedUser extends AbstractMailNotification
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
     * @param  MailMessage  $message
     * @param  $notifiable
     */
    protected function populateMessage(MailMessage $message, $notifiable)
    {
        $message
            ->error()
            ->subject('SeAT account deleted')
            ->greeting('Heads up!')
            ->line('A SeAT account was deleted!')
            ->line('Account name: ' . $this->account_name)
            ->line('Main character: ' . $this->main_character)
            ->line('Last login: ' . $this->last_login);
    }
}
