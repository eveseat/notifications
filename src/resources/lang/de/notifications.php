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

return [

    'group' => 'Notification Group|Notification Groups',
    'new_group' => 'New Notifications Group',
    'edit_group' => 'Edit Group',
    'group_name' => 'Group Name',
    'group_type' => 'Group Type',

    'add' => 'Hinzufügen',
    'name' => 'Name',
    'type' => 'Typ',
    'alert' => 'Warnung|Warnungen',
    'integration' => 'Integration|Integrationen',
    'affiliation' => 'Affiliation|Affiliations',
    'add_all_alerts' => 'Alle Warnungen hinzufügen',

    'no_affiliation_notice' => 'No affiliations have been assosciated with this group ' .
        'yet. In this configuration, all notifications for the matched alerts will be ' .
        'sent without any filter.',

    'new_integration' => 'Neue Integration',
    'new_integration_message' => 'Neue Integration hinzufügen',
    'new_discord' => 'New Discord Integration',
    'new_email' => 'Neue E-Mail Integration',
    'new_slack' => 'Neue Slack-Integration',
    'configured_integrations' => 'Konfigurierte Integrationen',
    'settings' => 'Einstellungen',
    'save_settings' => 'Save',
    'suppress_duplicate_notifications' => 'Suppress duplicate notifications',
    'suppress_duplicate_notifications_help' => 'When enabled, identical copies of the same event will only be sent once per configured destination for this group.',
    'successfully_updated_settings' => 'Settings updated!',

    'setup_label' => 'Benachrichtigungseinrichtung',
    'setup_description' => 'Erlaubt einem Nutzer, Benachrichtigungskanäle und Abonnoments zu definieren.',

    'test_integration' => 'Test',

    'mention' => 'Mention|Mentions',
    'data' => 'Data',
    'actions' => 'Actions',
    'successfully_created_mention' => 'Successfully created a new mention!',
    'create_mention' => 'Create Mention',
    'create_discord_role_mention' => 'New Discord Role Mention',
    'discord_role_id' => 'Discord Role ID',
    'discord_role_id_help' => 'Enter the ID of the discord role to ping. Make sure to enable discord\'s developer mode in the \'Advanced\' section of your settings. Afterwards, open the server settings, open the \'Roles\' section, click the role and select \'Copy Role ID\'.',
    'create_discord_user_mention' => 'New Discord User Mention',
    'discord_user_id' => 'Discord User ID',
    'discord_user_id_help' => 'Enter the ID of the discord user to ping. Make sure to enable discord\'s developer mode in the \'Advanced\' section of your settings. Afterwards, click on the avatar in the member list and select \'Copy User ID\'.',
];
