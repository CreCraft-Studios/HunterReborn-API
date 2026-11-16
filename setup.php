<?php
    require_once DATABASE;

    class SQL {
        private static array $sql = [
            "CREATE TABLE IF NOT EXISTS `profiles` (
    `user_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `created` BIGINT(20) NOT NULL,
    `uuid` VARCHAR(36) NOT NULL COLLATE 'utf8mb4_general_ci',
    `local` VARCHAR(5) NOT NULL COLLATE 'utf8mb4_general_ci',
    `display_name` VARCHAR(30) COLLATE 'utf8mb4_general_ci' NULL DEFAULT NULL,
    `hostname` VARCHAR(30) COLLATE 'utf8mb4_general_ci' NULL DEFAULT NULL,
    `hunterscore` INT(11) UNSIGNED NOT NULL DEFAULT 0,
    `gender` TINYINT(1) NOT NULL,
    `avatar` INT(11) UNSIGNED NOT NULL,
    `avatar_body` INT(11) UNSIGNED NOT NULL,
    `avatar_url` VARCHAR(100) NOT NULL COLLATE 'utf8mb4_general_ci',
    `gms` INT(10) UNSIGNED NOT NULL DEFAULT 0,
    `tokens` INT(10) UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uq_uuid` (`uuid`),
    UNIQUE KEY `uq_display_name` (`display_name`),
    UNIQUE KEY `uq_hostname` (`hostname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",

            "CREATE TABLE IF NOT EXISTS `inventory` (
    `user_id` INT(11) UNSIGNED NOT NULL,
    `items` LONGTEXT NOT NULL,
    `streak_protection` INT(11) NOT NULL DEFAULT 0,
    `unlimited_ammo` INT(11) NOT NULL DEFAULT 0,
    `unlimited_fuel` INT(11) NOT NULL DEFAULT 0,
    `own_upgrade_capacity` BOOLEAN NOT NULL DEFAULT FALSE,
    `own_small_item_pouch_01` BOOLEAN NOT NULL DEFAULT FALSE,
    `own_small_item_pouch_02` BOOLEAN NOT NULL DEFAULT FALSE,
    `own_small_item_pouch_03` BOOLEAN NOT NULL DEFAULT FALSE,
    `own_small_weapon_holster_01` BOOLEAN NOT NULL DEFAULT FALSE,
    `own_waterfowl_caller_necklace` BOOLEAN NOT NULL DEFAULT FALSE,
    `own_dog_gps_collar_01` BOOLEAN NOT NULL DEFAULT FALSE,

    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uq_inventory_user_id` (`user_id`),

    CONSTRAINT `fk_inventory_user_id`
        FOREIGN KEY (`user_id`)
        REFERENCES `profiles` (`user_id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;",

            "CREATE TABLE IF NOT EXISTS `profile_levels` (

    `user_id` INT(11) UNSIGNED NOT NULL,
    `tracking` LONGTEXT NOT NULL DEFAULT ('[1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1]'),
    `spotting` LONGTEXT NOT NULL DEFAULT ('[1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1]'),
    `shooting` LONGTEXT NOT NULL DEFAULT ('{\"5\":1,\"6\":1,\"7\":1,\"8\":1,\"9\":1,\"67\":1,\"70\":1,\"85\":1,\"93\":1,\"94\":1,\"112\":1,\"126\":1,\"129\":1,\"138\":1,\"148\":1,\"154\":1,\"162\":1,\"164\":1,\"168\":1,\"194\":1,\"200\":1,\"203\":1,\"206\":1,\"215\":1,\"220\":1,\"223\":1,\"227\":1,\"232\":1,\"240\":1,\"257\":1,\"277\":1,\"283\":1,\"296\":1,\"297\":1,\"302\":1,\"308\":1,\"310\":1,\"345\":1,\"348\":1,\"350\":1,\"351\":1,\"361\":1,\"368\":1,\"369\":1,\"374\":1,\"384\":1,\"385\":1,\"386\":1,\"402\":1,\"413\":1,\"414\":1,\"416\":1,\"422\":1,\"423\":1,\"454\":1,\"482\":1,\"496\":1,\"523\":1,\"524\":1,\"527\":1,\"528\":1,\"568\":1,\"588\":1,\"594\":1,\"605\":1,\"606\":1,\"608\":1,\"609\":1,\"610\":1,\"614\":1,\"617\":1,\"620\":1,\"627\":1,\"628\":1,\"637\":1,\"638\":1,\"647\":1,\"649\":1,\"705\":1,\"718\":1,\"728\":1,\"767\":1,\"770\":1,\"776\":1,\"790\":1,\"793\":1,\"798\":1,\"816\":1,\"834\":1,\"838\":1,\"849\":1,\"896\":1,\"939\":1,\"942\":1,\"944\":1,\"945\":1,\"960\":1,\"961\":1,\"967\":1,\"974\":1,\"977\":1,\"978\":1,\"979\":1,\"980\":1,\"981\":1,\"982\":1,\"983\":1,\"984\":1,\"1000\":1,\"1011\":1,\"1015\":1,\"1039\":1,\"1040\":1,\"1041\":1,\"1103\":1,\"1104\":1,\"1143\":1,\"1150\":1,\"1151\":1,\"1153\":1,\"1154\":1,\"1155\":1,\"1156\":1,\"1157\":1,\"1158\":1,\"1159\":1,\"1160\":1,\"1161\":1,\"1202\":1,\"1203\":1,\"1204\":1,\"1205\":1,\"1206\":1,\"1212\":1,\"1213\":1,\"1214\":1,\"1215\":1,\"1220\":1,\"1221\":1,\"1222\":1,\"1223\":1}'),
    `tracking_xp` LONGTEXT NOT NULL DEFAULT ('[0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0]'),
    `spotting_xp` LONGTEXT NOT NULL DEFAULT ('[0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0]'),
    `shooting_xp` LONGTEXT NOT NULL DEFAULT ('{\"5\":0,\"6\":0,\"7\":0,\"8\":0,\"9\":0,\"67\":0,\"70\":0,\"85\":0,\"93\":0,\"94\":0,\"112\":0,\"126\":0,\"129\":0,\"138\":0,\"148\":0,\"154\":0,\"162\":0,\"164\":0,\"168\":0,\"194\":0,\"200\":0,\"203\":0,\"206\":0,\"215\":0,\"220\":0,\"223\":0,\"227\":0,\"232\":0,\"240\":0,\"257\":0,\"277\":0,\"283\":0,\"296\":0,\"297\":0,\"302\":0,\"308\":0,\"310\":0,\"345\":0,\"348\":0,\"350\":0,\"351\":0,\"361\":0,\"368\":0,\"369\":0,\"374\":0,\"384\":0,\"385\":0,\"386\":0,\"402\":0,\"413\":0,\"414\":0,\"416\":0,\"422\":0,\"423\":0,\"454\":0,\"482\":0,\"496\":0,\"523\":0,\"524\":0,\"527\":0,\"528\":0,\"568\":0,\"588\":0,\"594\":0,\"605\":0,\"606\":0,\"608\":0,\"609\":0,\"610\":0,\"614\":0,\"617\":0,\"620\":0,\"627\":0,\"628\":0,\"637\":0,\"638\":0,\"647\":0,\"649\":0,\"705\":0,\"718\":0,\"728\":0,\"767\":0,\"770\":0,\"776\":0,\"790\":0,\"793\":0,\"798\":0,\"816\":0,\"834\":0,\"838\":0,\"849\":0,\"896\":0,\"939\":0,\"942\":0,\"944\":0,\"945\":0,\"960\":0,\"961\":0,\"967\":0,\"974\":0,\"977\":0,\"978\":0,\"979\":0,\"980\":0,\"981\":0,\"982\":0,\"983\":0,\"984\":0,\"1000\":0,\"1011\":0,\"1015\":0,\"1039\":0,\"1040\":0,\"1041\":0,\"1103\":0,\"1104\":0,\"1143\":0,\"1150\":0,\"1151\":0,\"1153\":0,\"1154\":0,\"1155\":0,\"1156\":0,\"1157\":0,\"1158\":0,\"1159\":0,\"1160\":0,\"1161\":0,\"1202\":0,\"1203\":0,\"1204\":0,\"1205\":0,\"1206\":0,\"1212\":0,\"1213\":0,\"1214\":0,\"1215\":0,\"1220\":0,\"1221\":0,\"1222\":0,\"1223\":0}'),

    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uq_user_id` (`user_id`),

    CONSTRAINT `fk_user_id`
    FOREIGN KEY (`user_id`)
    REFERENCES `profiles` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;",

            "CREATE TABLE IF NOT EXISTS `licenses` (
    `user_id` INT(11) UNSIGNED NOT NULL,

    `alpine_ibex` BIGINT NOT NULL DEFAULT 0,
    `american_black_duck` BIGINT NOT NULL DEFAULT 0,
    `arctic_fox` BIGINT NOT NULL DEFAULT 0,
    `axis_deer` BIGINT NOT NULL DEFAULT 0,
    `banteng` BIGINT NOT NULL DEFAULT 0,
    `bighorn_sheep` BIGINT NOT NULL DEFAULT 0,
    `bison` BIGINT NOT NULL DEFAULT 0,
    `black_bear` BIGINT NOT NULL DEFAULT 0,
    `blacktail_deer_non_typical` BIGINT NOT NULL DEFAULT 0,
    `blacktail_deer_typical` BIGINT NOT NULL DEFAULT 0,
    `bobcat` BIGINT NOT NULL DEFAULT 0,
    `brown_bear` BIGINT NOT NULL DEFAULT 0,
    `canada_goose` BIGINT NOT NULL DEFAULT 0,
    `cottontail_rabbit` BIGINT NOT NULL DEFAULT 0,
    `coyote` BIGINT NOT NULL DEFAULT 0,
    `dall_sheep` BIGINT NOT NULL DEFAULT 0,
    `eurasian_lynx` BIGINT NOT NULL DEFAULT 0,
    `european_rabbit` BIGINT NOT NULL DEFAULT 0,
    `fallow_deer` BIGINT NOT NULL DEFAULT 0,
    `feral_goat` BIGINT NOT NULL DEFAULT 0,
    `feral_hog` BIGINT NOT NULL DEFAULT 0,
    `gadwall` BIGINT NOT NULL DEFAULT 0,
    `grey_wolf` BIGINT NOT NULL DEFAULT 0,
    `grizzly_bear` BIGINT NOT NULL DEFAULT 0,
    `magpie_goose` BIGINT NOT NULL DEFAULT 0,
    `mallard` BIGINT NOT NULL DEFAULT 0,
    `moose` BIGINT NOT NULL DEFAULT 0,
    `mule_deer_non_typical` BIGINT NOT NULL DEFAULT 0,
    `mule_deer_typical` BIGINT NOT NULL DEFAULT 0,
    `northern_pintail` BIGINT NOT NULL DEFAULT 0,
    `pheasant` BIGINT NOT NULL DEFAULT 0,
    `polar_bear` BIGINT NOT NULL DEFAULT 0,
    `puma` BIGINT NOT NULL DEFAULT 0,
    `red_deer` BIGINT NOT NULL DEFAULT 0,
    `red_fox` BIGINT NOT NULL DEFAULT 0,
    `red_kangaroo` BIGINT NOT NULL DEFAULT 0,
    `reindeer` BIGINT NOT NULL DEFAULT 0,
    `rock_ptarmigan` BIGINT NOT NULL DEFAULT 0,
    `rocky_mountain_elk` BIGINT NOT NULL DEFAULT 0,
    `roe_deer` BIGINT NOT NULL DEFAULT 0,
    `roe_bit` BIGINT NOT NULL DEFAULT 0,
    `roosevelt_elk` BIGINT NOT NULL DEFAULT 0,
    `rusa_deer` BIGINT NOT NULL DEFAULT 0,
    `sambar_deer` BIGINT NOT NULL DEFAULT 0,
    `sitka_deer` BIGINT NOT NULL DEFAULT 0,
    `snow_goose` BIGINT NOT NULL DEFAULT 0,
    `snowshoe_hare` BIGINT NOT NULL DEFAULT 0,
    `turkey` BIGINT NOT NULL DEFAULT 0,
    `water_buffalo` BIGINT NOT NULL DEFAULT 0,
    `wendigo` BIGINT NOT NULL DEFAULT 0,
    `werewolf` BIGINT NOT NULL DEFAULT 0,
    `white_tailed_ptarmigan` BIGINT NOT NULL DEFAULT 0,
    `whitetail_deer_non_typical` BIGINT NOT NULL DEFAULT 0,
    `whitetail_deer_typical` BIGINT NOT NULL DEFAULT 0,
    `wild_boar` BIGINT NOT NULL DEFAULT 0,
    `willow_ptarmigan` BIGINT NOT NULL DEFAULT 0,
    `wood_grouse` BIGINT NOT NULL DEFAULT 0,

    PRIMARY KEY (`user_id`),

    CONSTRAINT `fk_licenses_user_id`
        FOREIGN KEY (`user_id`)
        REFERENCES `profiles` (`user_id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;",

"CREATE TABLE IF NOT EXISTS game_sessions (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT(11) UNSIGNED NOT NULL,
    token VARCHAR(64) NOT NULL,
    refresh VARCHAR(64) NOT NULL,
    session VARCHAR(64) NOT NULL,
    start_time INT(11) NOT NULL,
    lodge INT(11) NOT NULL,
    reserve INT(2) NOT NULL,
    x INT(11) NOT NULL,
    y INT(11) NOT NULL,
    z INT(11) NOT NULL,
    dir_y INT(11) NOT NULL,
    dir_x INT(11) NOT NULL,
    dir_z INT(11) NOT NULL,
    max_players INT(11) UNSIGNED NOT NULL DEFAULT 8,
    singleplayer TINYINT(1) NOT NULL DEFAULT 1,

    PRIMARY KEY (id),
    UNIQUE KEY uq_game_sessions_user_id (user_id),
    UNIQUE KEY uq_game_sessions_token (token),
    UNIQUE KEY uq_game_sessions_refresh (refresh),

    CONSTRAINT fk_game_sessions_user_id
        FOREIGN KEY (user_id)
        REFERENCES profiles (user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;",

  "CREATE TABLE IF NOT EXISTS tents (
    tent_id INT(11) UNSIGNED NOT NULL,
    user_id INT(11)UNSIGNED NOT NULL,
    x INT(11) NOT NULL,
    y INT(11) NOT NULL,
    z INT(11) NOT NULL,
    dir_x INT(11) NOT NULL,
    dir_y INT(11) NOT NULL,
    dir_z INT(11) NOT NULL,

    PRIMARY KEY (tent_id),
    UNIQUE KEY uq_tents (tent_id),

    CONSTRAINT fk_tents_user_id
        FOREIGN KEY (user_id)
        REFERENCES profiles (user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
  ) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;",

  "CREATE TABLE IF NOT EXISTS `account_providers` (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT(11) UNSIGNED NOT NULL,
    provider_id TINYINT(11) UNSIGNED NOT NULL,
    pro_account_id VARCHAR(255) NOT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY uq_id (provider_id, pro_account_id),

    CONSTRAINT uq_account_providers_user_id
        FOREIGN KEY (user_id)
        REFERENCES profiles (user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
  ) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;",

    "CREATE TABLE IF NOT EXISTS login_sessions (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT(11) UNSIGNED NOT NULL,
    token VARCHAR(64) NOT NULL,
    expire INT UNSIGNED NOT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY uq_id (token),

    CONSTRAINT uq_login_sessions_user_id
        FOREIGN KEY (user_id)
        REFERENCES profiles (user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
  ) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;",

  "CREATE TABLE IF NOT EXISTS `gameserver_sessions` (
    `session_id` INT(11) UNSIGNED NOT NULL,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `token` VARCHAR(64) NOT NULL,
    `expire` INT(10) UNSIGNED NOT NULL,

    INDEX `idx_session_id` (`session_id`),
    INDEX `idx_user_id` (`user_id`),
    UNIQUE INDEX `idx_token` (`token`),
    INDEX `idx_expire` (`expire`),

    CONSTRAINT `fk_gameserver_sessions_session`
        FOREIGN KEY (`session_id`)
        REFERENCES `game_sessions` (`id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT `fk_gameserver_sessions_user`
        FOREIGN KEY (`user_id`)
        REFERENCES `profiles` (`user_id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;",

            "CREATE TABLE IF NOT EXISTS `harvests` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `hunt_id` INT(11) UNSIGNED NOT NULL,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `harvest_time` INT(10) UNSIGNED NOT NULL,
    `score_json` LONGTEXT COLLATE utf8mb4_bin NOT NULL,
    `shot_json` LONGTEXT COLLATE utf8mb4_bin NOT NULL,
    `animal_json` LONGTEXT COLLATE utf8mb4_bin NOT NULL,
    `score` FLOAT UNSIGNED NOT NULL,
    `type` VARCHAR(1) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `css` FLOAT UNSIGNED NOT NULL,
    `disqualified` BOOLEAN NOT NULL DEFAULT FALSE,
    `animal_id` TINYINT(2) UNSIGNED NOT NULL,

    PRIMARY KEY (`id`),

    INDEX `idx_hunt_id` (`hunt_id`),
    INDEX `idx_user_id` (`user_id`),

    CONSTRAINT `fk_harvests_profiles_user_id`
        FOREIGN KEY (`user_id`)
        REFERENCES `profiles` (`user_id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;"
        ];

        public static function create() {
            foreach(self::$sql as $query) {
                DB::query($query);
            }
        }
    }

?>
