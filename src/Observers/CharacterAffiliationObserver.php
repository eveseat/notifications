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

use Seat\Eveapi\Models\Character\CharacterAffiliation;
use Seat\Eveapi\Models\RefreshToken;

/**
 * Class CharacterAffiliationObserver.
 *
 * @package Seat\Notifications\Observers
 */
class CharacterAffiliationObserver
{
    /**
     * Report a new character once its corporation is known.
     *
     * @param  \Seat\Eveapi\Models\Character\CharacterAffiliation  $affiliation
     */
    public function created(CharacterAffiliation $affiliation)
    {
        // ignore characters without a token, and older ones whose affiliation is created again
        $token = RefreshToken::where('created_at', '>', now()->subDay())->find($affiliation->character_id);

        if (is_null($token))
            return;

        $observer = new RefreshTokenObserver;
        $observer->reportRegistration($token);
    }
}
