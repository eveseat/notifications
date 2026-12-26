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

use Seat\Services\Exceptions\EveImageException;
use Seat\Services\Image\Eve;

/**
 * Trait NotificationTools.
 *
 * @package Seat\Notifications\Traits
 */
trait NotificationTools
{
    /**
     * Convert an EVE notification duration value stored in 100ns ticks into a readable string.
     *
     * @param  int|string  $duration
     * @return string
     */
    public function eveDurationToString(int|string $duration): string
    {
        $seconds = max(0, (int) floor(((int) $duration) / 10000000));

        if ($seconds === 0)
            return '0 seconds';

        $parts = [];
        $days = intdiv($seconds, 86400);
        $seconds %= 86400;
        $hours = intdiv($seconds, 3600);
        $seconds %= 3600;
        $minutes = intdiv($seconds, 60);
        $seconds %= 60;

        if ($days > 0)
            $parts[] = sprintf('%d day%s', $days, $days === 1 ? '' : 's');

        if ($hours > 0)
            $parts[] = sprintf('%d hour%s', $hours, $hours === 1 ? '' : 's');

        if ($minutes > 0)
            $parts[] = sprintf('%d minute%s', $minutes, $minutes === 1 ? '' : 's');

        if ($seconds > 0 && count($parts) < 2)
            $parts[] = sprintf('%d second%s', $seconds, $seconds === 1 ? '' : 's');

        return implode(' ', array_slice($parts, 0, 3));
    }

    /**
     * Convert an EVE notification duration value stored in 100ns ticks into an absolute UTC datetime string.
     *
     * @param  int|string  $duration
     * @param  mixed  $reference
     * @return string
     */
    public function eveDurationToDateTimeString(int|string $duration, $reference): string
    {
        $seconds = max(0, (int) floor(((int) $duration) / 10000000));

        return carbon($reference)->copy()->setTimezone('UTC')->addSeconds($seconds)->format('Y.m.d H:i:s');
    }

    /**
     * Build a link to Eve Type.
     *
     * @param  int  $type_id
     * @return string
     */
    public function typeIconUrl(int $type_id): string
    {
        try {
            $icon = new Eve('types', 'icon', $type_id, 64, [], false);
        } catch (EveImageException $e) {
            logger()->error($e->getMessage());
            report($e);

            return '';
        }

        return sprintf('https:%s', $icon->url(64));
    }

    /**
     * Build a link to zKillboard using Slack message formatting.
     *
     * @param  string  $type  (must be ship, character, corporation or alliance)
     * @param  int|null  $id  the type entity ID, null for NPCs and structures without a character
     * @param  string  $name  the type name
     * @return string
     */
    public function zKillBoardToSlackLink(string $type, ?int $id, string $name): string
    {
        if (! in_array($type, ['ship', 'character', 'corporation', 'alliance', 'kill', 'system', 'location']))
            return '';

        if (is_null($id))
            return $name;

        return sprintf('<https://zkillboard.com/%s/%d/|%s>', $type, $id, $name);
    }

    /**
     * Build a link to zKillboard using Discord message formatting.
     *
     * @param  string  $type
     * @param  int|null  $id
     * @param  string  $name
     * @return string
     */
    public function zKillBoardToDiscordLink(string $type, ?int $id, string $name): string
    {
        if (! in_array($type, ['ship', 'character', 'corporation', 'alliance', 'kill', 'system', 'location']))
            return '';

        if (is_null($id))
            return $name;

        return sprintf('[%s](https://zkillboard.com/%s/%d/)', $name, $type, $id);
    }

    /**
     * @param  int  $timestamp
     * @return \Carbon\Carbon
     *
     * @author https://github.com/flakas/reconbot/blob/master/reconbot/notificationprinters/esi/printer.py#L317
     */
    public function mssqlTimestampToDate(int $timestamp)
    {
        // Convert microsoft epoch to unix epoch
        // Based on: http://www.wiki.eve-id.net/APIv2_Char_NotificationTexts_XML

        $seconds = $timestamp / 10000000 - 11644473600;

        return carbon()->createFromTimestamp($seconds, 'UTC');
    }

    /**
     * Convert a campaign event enum type into an Type Name.
     *
     * @param  int  $type
     * @return string
     */
    public function campaignEventType(int $type): string
    {
        switch ($type) {
            case 1:
                return 'Territorial Claim Unit';
            case 2:
                return 'Infrastructure Hub';
            case 3:
                return 'Outpost';
            default:
                return 'Unknown';
        }
    }
}
