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

namespace Seat\Notifications\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class NotificationGroup.
 *
 * @package Seat\Notifications\Models
 */
class NotificationGroup extends Model
{
    use Notifiable;

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'suppress_duplicate_notifications',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'suppress_duplicate_notifications' => 'boolean',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function alerts()
    {

        return $this->hasMany(GroupAlert::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function affiliations()
    {

        return $this->hasMany(GroupAffiliation::class);
    }

    /**
     * Limit to groups with at least one of these characters or corporations as affiliation.
     * A group without affiliations wants everything, so it always matches.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  array  $entity_ids
     */
    public function scopeConcerning(Builder $query, array $entity_ids)
    {
        $query->where(function (Builder $query) use ($entity_ids) {
            $query->doesntHave('affiliations')
                ->orWhereHas('affiliations', function (Builder $query) use ($entity_ids) {
                    $query->whereIn('affiliation_id', $entity_ids);
                });
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mentions()
    {

        return $this->hasMany(GroupMention::class);
    }

    /**
     * Get all of the configured notification channels.
     *
     * @return mixed
     */
    public function notificationChannels(): array
    {

        return $this->integrations()
            ->pluck('type')->unique()->all();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function integrations()
    {

        return $this->belongsToMany(Integration::class);
    }

    /**
     * Return the URL used to route Slack Notifications.
     *
     * @return mixed
     */
    public function routeNotificationForSlack(): string
    {

        return $this->integrations
            ->where('type', 'slack')
            ->first()->settings['url'];
    }

    /**
     * Return the email address used to route Mail Notifications.
     *
     * @return mixed
     */
    public function routeNotificationForMail(): string
    {

        return $this->integrations
            ->where('type', 'mail')
            ->first()->settings['email'];
    }
}
