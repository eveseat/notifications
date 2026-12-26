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

    'group' => 'Groupe de notifications|Groupes de notifications',
    'new_group' => 'Nouveau groupe de notifications',
    'edit_group' => 'Modifier le groupe',
    'group_name' => 'Nom du groupe',
    'group_type' => 'Type de groupe',

    'add' => 'Ajouter',
    'name' => 'Nom',
    'type' => 'Type',
    'alert' => 'Alerte | Alertes',
    'integration' => 'Intégration | Intégrations',
    'affiliation' => 'Affiliation|Affiliations',
    'add_all_alerts' => 'Ajouter toutes les alertes',

    'no_affiliation_notice' => 'Aucune affiliation n\'a été associée à ce groupe ' .
        'pour le moment, dans cette configuration, toutes les notifications pour les alertes correspondantes seront ' .
        'envoyé sans filtre.',

    'new_integration' => 'Nouvelle intégration',
    'new_integration_message' => 'Ajouter une intégration',
    'new_discord' => 'New Discord Integration',
    'new_email' => 'Intégration par e-mail',
    'new_slack' => 'Intégration par Slack',
    'configured_integrations' => 'Intégrations configurées',
    'settings' => 'Paramètres',
    'save_settings' => 'Save',
    'suppress_duplicate_notifications' => 'Suppress duplicate notifications',
    'suppress_duplicate_notifications_help' => 'When enabled, identical copies of the same event will only be sent once per configured destination for this group.',
    'successfully_updated_settings' => 'Settings updated!',

    'setup_label' => 'Paramètres de notification',
    'setup_description' => 'Permet à l\'utilisateur de définir des canaux de notification et des abonnements.',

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
