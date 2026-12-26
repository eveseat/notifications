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

namespace Seat\Notifications\Exceptions;

use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Notifications\Notification;
use RuntimeException;

/**
 * Class WebhookException.
 *
 * Anyone with a webhook URL can post to its channel, so it must not end up in logs.
 *
 * @package Seat\Notifications\Exceptions
 */
class WebhookException extends RuntimeException
{
    /**
     * Copy a Guzzle error without the path and query of the webhook. The original
     * is left out on purpose, as it would be logged along with this one.
     *
     * @param  \GuzzleHttp\Exception\GuzzleException  $exception
     * @param  string  $url
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return self
     */
    public static function fromGuzzle(GuzzleException $exception, string $url, Notification $notification): self
    {
        $secrets = array_filter(
            [parse_url($url, PHP_URL_PATH), parse_url($url, PHP_URL_QUERY)],
            fn ($part) => strlen($part ?: '') > 1);

        return new self(sprintf('%s alert failed for %s: %s',
            class_basename($notification),
            $notification->source ?? 'an unknown integration',
            str_replace($secrets, '[hidden]', $exception->getMessage())
        ), $exception->getCode());
    }
}
