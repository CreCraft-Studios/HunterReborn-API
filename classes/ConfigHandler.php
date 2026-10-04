<?php

    class Configs {
        public static function getReserve(int $reserve) {
            return json_decode(self::getReserveSwitch($reserve), true, 512, JSON_THROW_ON_ERROR);
        }

        private static function getReserveSwitch(int $reserve): string {
            switch($reserve) {
                case 1:
                    return file_get_contents(CONFIGS."reserve/spawns/whitehart_island.json");
                case 2:
                        return file_get_contents(CONFIGS."reserve/spawns/loggers_point.json");
                case 3:
                        return file_get_contents(CONFIGS."reserve/spawns/settler_creeks.json");
                case 4:
                        return file_get_contents(CONFIGS."reserve/spawns/redfeather_falls.json");
                case 5:
                        return file_get_contents(CONFIGS."reserve/spawns/hirschfelden.json");
                case 6:
                        return file_get_contents(CONFIGS."reserve/spawns/hemmeldal.json");
                case 7:
                        return file_get_contents(CONFIGS."reserve/spawns/rougarou_bayou.json");
                case 8:
                        return file_get_contents(CONFIGS."reserve/spawns/valdesbois.json");
                case 9:
                        return file_get_contents(CONFIGS."reserve/spawns/bushrangers_run.json");
                case 10:
                        return file_get_contents(CONFIGS."reserve/spawns/whiterime_ridge.json");
                case 11:
                        return file_get_contents(CONFIGS."reserve/spawns/timbergold_trails.json");
                case 12:
                        return file_get_contents(CONFIGS."reserve/spawns/piccabeen_bay.json");
                default:
                    return "{}";
            }
        }
    }

?>