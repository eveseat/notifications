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
    // Core Notifications
    'created_user' => [
        'label' => 'notifications::alerts.created_user',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Seat\Mail\CreatedUser::class,
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\CreatedUser::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\CreatedUser::class,
        ],
    ],
    'deleted_user' => [
        'label' => 'notifications::alerts.deleted_user',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Seat\Mail\DeletedUser::class,
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\DeletedUser::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\DeletedUser::class,
        ],
    ],
    'registered_token' => [
        'label' => 'notifications::alerts.registered_token',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\RegisteredToken::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\RegisteredToken::class,
        ],
    ],
    'disabled_token' => [
        'label' => 'notifications::alerts.disabled_token',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\DisabledToken::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\DisabledToken::class,
        ],
    ],
    'unlinked_token' => [
        'label' => 'notifications::alerts.unlinked_token',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\UnlinkedToken::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\UnlinkedToken::class,
        ],
    ],
    'enabled_token' => [
        'label' => 'notifications::alerts.enabled_token',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\EnabledToken::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\EnabledToken::class,
        ],
    ],
    //
    // Squads
    //
    'squad_application' => [
        'label' => 'notifications::alerts.squad_application',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Seat\Mail\SquadApplicationNotification::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\SquadApplicationNotification::class,
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\SquadApplicationNotification::class,
        ],
    ],
    'squad_member' => [
        'label' => 'notifications::alerts.squad_member',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Seat\Mail\SquadMemberNotification::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\SquadMemberNotification::class,
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\SquadMemberNotification::class,
        ],
    ],
    'squad_member_removed' => [
        'label' => 'notifications::alerts.squad_member_removed',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Seat\Mail\SquadMemberRemovedNotification::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\SquadMemberRemovedNotification::class,
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\SquadMemberRemovedNotification::class,
        ],
    ],
    //
    // Killmails
    //
    'Killmail' => [
        'label' => 'notifications::alerts.killmails',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Characters\Mail\Killmail::class,
            'slack' => \Seat\Notifications\Notifications\Characters\Slack\Killmail::class,
            'discord' => \Seat\Notifications\Notifications\Characters\Discord\Killmail::class,
        ],
    ],
    //
    // Esi Character Notifications
    //
    'AllAnchoringMsg' => [
        'label' => 'notifications::alerts.alliance_anchoring',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\AllAnchoringMsg::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\AllAnchoringMsg::class,
        ],
    ],
    'AllWarDeclaredMsg' => [
        'label' => 'notifications::alerts.alliance_war_declared',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Wars\Discord\AllWarDeclaredMsg::class,
            'slack' => \Seat\Notifications\Notifications\Wars\Slack\AllWarDeclaredMsg::class,
        ],
    ],
    'AllWarInvalidatedMsg' => [
        'label' => 'notifications::alerts.alliance_war_invalidated',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Wars\Discord\AllWarInvalidatedMsg::class,
            'slack' => \Seat\Notifications\Notifications\Wars\Slack\AllWarInvalidatedMsg::class,
        ],
    ],
    'AllianceCapitalChanged' => [
        'label' => 'notifications::alerts.alliance_capital_changed',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Alliances\Discord\AllianceCapitalChanged::class,
            'slack' => \Seat\Notifications\Notifications\Alliances\Slack\AllianceCapitalChanged::class,
        ],
    ],
    'AllyJoinedWarAggressorMsg' => [
        'label' => 'notifications::alerts.ally_joined_war_aggressor',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Wars\Discord\AllyJoinedWarAggressorMsg::class,
            'slack' => \Seat\Notifications\Notifications\Wars\Slack\AllyJoinedWarAggressorMsg::class,
        ],
    ],
    'AllyJoinedWarAllyMsg' => [
        'label' => 'notifications::alerts.ally_joined_war_ally',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Wars\Discord\AllyJoinedWarAllyMsg::class,
            'slack' => \Seat\Notifications\Notifications\Wars\Slack\AllyJoinedWarAllyMsg::class,
        ],
    ],
    'AllyJoinedWarDefenderMsg' => [
        'label' => 'notifications::alerts.ally_joined_war_defender',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Wars\Discord\AllyJoinedWarDefenderMsg::class,
            'slack' => \Seat\Notifications\Notifications\Wars\Slack\AllyJoinedWarDefenderMsg::class,
        ],
    ],
    'BillPaidCorpAllMsg' => [
        'label' => 'notifications::alerts.bill_paid_corporation_alliance',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Corporations\Discord\BillPaidCorpAllMsg::class,
            'slack' => \Seat\Notifications\Notifications\Corporations\Slack\BillPaidCorpAllMsg::class,
        ],
    ],
    'CharLeftCorpMsg' => [
        'label' => 'notifications::alerts.character_left_corporation',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Corporations\Discord\CharLeftCorpMsg::class,
            'mail' => \Seat\Notifications\Notifications\Corporations\Mail\CharLeftCorpMsg::class,
            'slack' => \Seat\Notifications\Notifications\Corporations\Slack\CharLeftCorpMsg::class,
        ],
    ],
    'CorpAllBillMsg' => [
        'label' => 'notifications::alerts.corporation_alliance_bill',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Corporations\Discord\CorpAllBillMsg::class,
            'mail' => \Seat\Notifications\Notifications\Corporations\Mail\CorpAllBillMsg::class,
            'slack' => \Seat\Notifications\Notifications\Corporations\Slack\CorpAllBillMsg::class,
        ],
    ],
    'CorpAppNewMsg' => [
        'label' => 'notifications::alerts.corporation_application_new',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Corporations\Discord\CorpAppNewMsg::class,
            'slack' => \Seat\Notifications\Notifications\Corporations\Slack\CorpAppNewMsg::class,
        ],
    ],
    'EntosisCaptureStarted' => [
        'label' => 'notifications::alerts.entosis_capture_started',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Sovereignties\Discord\EntosisCaptureStarted::class,
            'mail' => \Seat\Notifications\Notifications\Sovereignties\Mail\EntosisCaptureStarted::class,
            'slack' => \Seat\Notifications\Notifications\Sovereignties\Slack\EntosisCaptureStarted::class,
        ],
    ],
    'MoonminingExtractionFinished' => [
        'label' => 'notifications::alerts.moon_mining_extraction_finished',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\MoonMiningExtractionFinished::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\MoonMiningExtractionFinished::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\MoonMiningExtractionFinished::class,
        ],
    ],
    'MoonminingExtractionStarted' => [
        'label' => 'notifications::alerts.moon_mining_extraction_started',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\MoonMiningExtractionStarted::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\MoonMiningExtractionStarted::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\MoonMiningExtractionStarted::class,
        ],
    ],
    'MercenaryDenAttacked' => [
        'label' => 'notifications::alerts.mercenary_den_attacked',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\MercenaryDenAttacked::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\MercenaryDenAttacked::class,
        ],
    ],
    'MercenaryDenReinforced' => [
        'label' => 'notifications::alerts.mercenary_den_reinforced',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\MercenaryDenReinforced::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\MercenaryDenReinforced::class,
        ],
    ],
    'OrbitalAttacked' => [
        'label' => 'notifications::alerts.orbital_attacked',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\OrbitalAttacked::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\OrbitalAttacked::class,
        ],
    ],
    'OrbitalReinforced' => [
        'label' => 'notifications::alerts.orbital_reinforced',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\OrbitalReinforced::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\OrbitalReinforced::class,
        ],
    ],
    'OwnershipTransferred' => [
        'label' => 'notifications::alerts.ownership_transferred',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\OwnershipTransferred::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\OwnershipTransferred::class,
        ],
    ],
    'RaffleCreated' => [
        'label' => 'notifications::alerts.raffle_created',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Characters\Slack\RaffleCreated::class,
            'discord' => \Seat\Notifications\Notifications\Characters\Discord\RaffleCreated::class,
        ],
    ],
    'RaffleExpired' => [
        'label' => 'notifications::alerts.raffle_expired',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Characters\Slack\RaffleExpired::class,
            'discord' => \Seat\Notifications\Notifications\Characters\Discord\RaffleExpired::class,
        ],
    ],
    'RaffleFinished' => [
        'label' => 'notifications::alerts.raffle_finished',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Characters\Slack\RaffleFinished::class,
            'discord' => \Seat\Notifications\Notifications\Characters\Discord\RaffleFinished::class,
        ],
    ],
    'ResearchMissionAvailableMsg' => [
        'label' => 'notifications::alerts.research_mission_available',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Characters\Slack\ResearchMissionAvailableMsg::class,
            'discord' => \Seat\Notifications\Notifications\Characters\Discord\ResearchMissionAvailableMsg::class,
        ],
    ],
    'SkyhookDeployed' => [
        'label' => 'notifications::alerts.skyhook_deployed',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\SkyhookDeployed::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\SkyhookDeployed::class,
        ],
    ],
    'SkyhookDestroyed' => [
        'label' => 'notifications::alerts.skyhook_destroyed',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\SkyhookDestroyed::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\SkyhookDestroyed::class,
        ],
    ],
    'SkyhookLostShields' => [
        'label' => 'notifications::alerts.skyhook_lost_shields',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\SkyhookLostShields::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\SkyhookLostShields::class,
        ],
    ],
    'SkyhookOnline' => [
        'label' => 'notifications::alerts.skyhook_online',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\SkyhookOnline::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\SkyhookOnline::class,
        ],
    ],
    'SkyhookUnderAttack' => [
        'label' => 'notifications::alerts.skyhook_under_attack',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\SkyhookUnderAttack::class,
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\SkyhookUnderAttack::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\SkyhookUnderAttack::class,
        ],
    ],
    'SovCommandNodeEventStarted' => [
        'label' => 'notifications::alerts.sovereignty_command_node_event_started',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Sovereignties\Discord\SovCommandNodeEventStarted::class,
            'mail' => \Seat\Notifications\Notifications\Sovereignties\Mail\SovCommandNodeEventStarted::class,
            'slack' => \Seat\Notifications\Notifications\Sovereignties\Slack\SovCommandNodeEventStarted::class,
        ],
    ],
    'SovStructureDestroyed' => [
        'label' => 'notifications::alerts.sovereignty_structure_destroyed',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Sovereignties\Discord\SovStructureDestroyed::class,
            'mail' => \Seat\Notifications\Notifications\Sovereignties\Mail\SovStructureDestroyed::class,
            'slack' => \Seat\Notifications\Notifications\Sovereignties\Slack\SovStructureDestroyed::class,
        ],
    ],
    'SovStructureReinforced' => [
        'label' => 'notifications::alerts.sovereignty_structure_reinforced',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Sovereignties\Discord\SovStructureReinforced::class,
            'mail' => \Seat\Notifications\Notifications\Sovereignties\Mail\SovStructureReinforced::class,
            'slack' => \Seat\Notifications\Notifications\Sovereignties\Slack\SovStructureReinforced::class,
        ],
    ],
    'StoryLineMissionAvailableMsg' => [
        'label' => 'notifications::alerts.story_line_mission_available',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Characters\Slack\StoryLineMissionAvailableMsg::class,
            'discord' => \Seat\Notifications\Notifications\Characters\Discord\StoryLineMissionAvailableMsg::class,
        ],
    ],
    'StructureAnchoring' => [
        'label' => 'notifications::alerts.structure_anchoring',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureAnchoring::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureAnchoring::class,
        ],
    ],
    'StructureDestroyed' => [
        'label' => 'notifications::alerts.structure_destroyed',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureDestroyed::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureDestroyed::class,
        ],
    ],
    'StructureFuelAlert' => [
        'label' => 'notifications::alerts.structure_fuel_alert',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\StructureFuelAlert::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureFuelAlert::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureFuelAlert::class,
        ],
    ],
    'StructureLostArmor' => [
        'label' => 'notifications::alerts.structure_lost_armor',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureLostArmor::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureLostArmor::class,
        ],
    ],
    'StructureLostShields' => [
        'label' => 'notifications::alerts.structure_lost_shield',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureLostShields::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureLostShields::class,
        ],
    ],
    'StructureLowReagentsAlert' => [
        'label' => 'notifications::alerts.structure_low_reagents_alert',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureFuelAlert::class,
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\StructureFuelAlert::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureFuelAlert::class,
        ],
    ],
    'StructureNoReagentsAlert' => [
        'label' => 'notifications::alerts.structure_no_reagents_alert',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureServicesOffline::class,
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\StructureServicesOffline::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureServicesOffline::class,
        ],
    ],
    'StructureServicesOffline' => [
        'label' => 'notifications::alerts.structure_services_offline',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\StructureServicesOffline::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureServicesOffline::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureServicesOffline::class,
        ],
    ],
    'StructureUnanchoring' => [
        'label' => 'notifications::alerts.structure_unanchoring',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureUnanchoring::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureUnanchoring::class,
        ],
    ],
    'StructureUnderAttack' => [
        'label' => 'notifications::alerts.structure_under_attack',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\StructureUnderAttack::class,
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureUnderAttack::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureUnderAttack::class,
        ],
    ],
    'StructureWentHighPower' => [
        'label' => 'notifications::alerts.structure_went_high_power',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureWentHighPower::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureWentHighPower::class,
        ],
    ],
    'StructureWentLowPower' => [
        'label' => 'notifications::alerts.structure_went_low_power',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Structures\Slack\StructureWentLowPower::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\StructureWentLowPower::class,
        ],
    ],
    'TowerAlertMsg' => [
        'label' => 'notifications::alerts.tower_alert_msg',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\TowerAlertMsg::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\TowerAlertMsg::class,
        ],
    ],
    'TowerResourceAlertMsg' => [
        'label' => 'notifications::alerts.tower_resource_alert_msg',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Structures\Mail\TowerResourceAlertMsg::class,
            'discord' => \Seat\Notifications\Notifications\Structures\Discord\TowerResourceAlertMsg::class,
        ],
    ],
    'WarDeclared' => [
        'label' => 'notifications::alerts.corporation_war_declared',
        'handlers' => [
            'discord' => \Seat\Notifications\Notifications\Wars\Discord\WarDeclaredMsg::class,
            'slack' => \Seat\Notifications\Notifications\Wars\Slack\WarDeclaredMsg::class,
        ],
    ],
    'inactive_member' => [
        'label' => 'notifications::alerts.inactive_member',
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Corporations\Mail\InActiveCorpMember::class,
            'discord' => \Seat\Notifications\Notifications\Corporations\Discord\InActiveCorpMember::class,
            'slack' => \Seat\Notifications\Notifications\Corporations\Slack\InActiveCorpMember::class,
        ],
    ],
    'contract_created' => [
        'label' => 'notifications::alerts.contract_created',
        'handlers' => [
            'slack' => \Seat\Notifications\Notifications\Contracts\Slack\ContractNotification::class,
            'discord' => \Seat\Notifications\Notifications\Contracts\Discord\ContractNotification::class,
        ],
    ],
    // even though the test notification can't be added to a notification group, it is here for consistency
    'test_integration' => [
        'label' => 'notifications::notifications.test_integration', // Since it's hidden, it shouldn't really matter
        'handlers' => [
            'mail' => \Seat\Notifications\Notifications\Seat\Mail\TestNotification::class,
            'slack' => \Seat\Notifications\Notifications\Seat\Slack\TestNotification::class,
            'discord' => \Seat\Notifications\Notifications\Seat\Discord\TestNotification::class,
        ],
        'visible' => false,
    ],
];
