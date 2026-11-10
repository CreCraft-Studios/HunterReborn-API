<?php
    require_once DATABASE;

    class Lodges {
        private static function getTent(int $id, int $userid): stdClass {
            $tent = new stdClass();
            $tent->dir = new stdClass();
            $tent->pos = new stdClass();
            $tent->success=false;

            $tentDB = DB::query("SELECT tent_id, x, y, z, dir_x, dir_y, dir_z FROM tents WHERE tent_id=:tent_id AND user_id=:user_id", array(":tent_id"=>$id, ":user_id"=>$userid));
            if (empty($tentDB))
                return $tent;

            $tentDB = $tentDB[0];

            $tent->pos->x=$tentDB['x'];
            $tent->pos->y=$tentDB['y'];
            $tent->pos->z=$tentDB['z'];

            $tent->dir->x=$tentDB['dir_x'];
            $tent->dir->y=$tentDB['dir_y'];
            $tent->dir->z=$tentDB['dir_z'];
            $tent->id = $tentDB["tent_id"];

            $tent->success=true;
            return $tent;
        }

        public static function getLodgeLocation(int $id, string $type, int $userid): stdClass {
            if (str_starts_with($type, "TENT"))
                return self::getTent($id, $userid);

            $lodge = new stdClass();

            if ($type!=="LODGE") {
                $lodge->success=false;
                return $lodge;
            }
            
            $lodge->dir = new stdClass();
            $lodge->pos = new stdClass();

            $lodge->success=true;
            $lodge->id=$id;
            $lodge->dir->y=0;
            $lodge->dir->x=-816;
            $lodge->dir->z=-572;

            switch($id) {
                case 0:
                    $lodge->pos->y=235;
                    $lodge->pos->x=-13285;
                    $lodge->pos->z=3512;

                    $lodge->dir->x=-1000;
                    $lodge->dir->z=0;
                    return $lodge;

                case 1:
                    $lodge->pos->y=223;
                    $lodge->pos->x=-13661;
                    $lodge->pos->z=8645;

                    $lodge->dir->x=900;
                    $lodge->dir->z=-400;
                    return $lodge;

                case 100:
                    $lodge->pos->y=215;
                    $lodge->pos->x=-10380;
                    $lodge->pos->z=7926;

                    $lodge->dir->x=333;
                    $lodge->dir->z=-942;
                    return $lodge;

                case 101:
                    $lodge->pos->y=217;
                    $lodge->pos->x=-8172;
                    $lodge->pos->z=5228;

                    $lodge->dir->x=-988;
                    $lodge->dir->z=158;
                    return $lodge;

                case 200:
                    $lodge->pos->y=272;
                    $lodge->pos->x=-7750;
                    $lodge->pos->z=4432;

                    $lodge->dir->x=572;
                    $lodge->dir->z=-820;
                    return $lodge;

                case 201:
                    $lodge->pos->y=224;
                    $lodge->pos->x=-6227;
                    $lodge->pos->z=5733;

                    $lodge->dir->x=-71;
                    $lodge->dir->z=995;
                    return $lodge;

                case 300:
                    $lodge->pos->y=212;
                    $lodge->pos->x=-11811;
                    $lodge->pos->z=-2108;

                    $lodge->dir->x=998;
                    $lodge->dir->z=-63;
                    return $lodge;

                case 301:
                    $lodge->pos->y=240;
                    $lodge->pos->x=-9719;
                    $lodge->pos->z=-3180;

                    $lodge->dir->x=998;
                    $lodge->dir->z=69;
                    return $lodge;

                case 400:
                    $lodge->pos->y=206;
                    $lodge->pos->x=8894;
                    $lodge->pos->z=1021;

                    $lodge->dir->x=671;
                    $lodge->dir->z=738;
                    return $lodge;

                case 401:
                    $lodge->pos->y=211;
                    $lodge->pos->x=10296;
                    $lodge->pos->z=151;

                    $lodge->dir->x=-92;
                    $lodge->dir->z=995;
                    return $lodge;

                case 500:
                    $lodge->pos->y=217;
                    $lodge->pos->x=8496;
                    $lodge->pos->z=-3792;

                    return $lodge;

                case 501:
                    $lodge->pos->y=236;
                    $lodge->pos->x=7411;
                    $lodge->pos->z=-5368;

                    $lodge->dir->x=960;
                    $lodge->dir->z=-280;
                    return $lodge;

                case 600:
                    $lodge->pos->y=259;
                    $lodge->pos->x=-3789;
                    $lodge->pos->z=7315;

                    return $lodge;

                case 601:
                    $lodge->pos->y=200;
                    $lodge->pos->x=-2211;
                    $lodge->pos->z=8482;

                    return $lodge;

                case 700:
                    $lodge->pos->y=336;
                    $lodge->pos->x=2981;
                    $lodge->pos->z=-22;

                    return $lodge;

                case 701:
                    $lodge->pos->y=211;
                    $lodge->pos->x=3776;
                    $lodge->pos->z=-1874;

                    return $lodge;

                case 800:
                    $lodge->pos->y=220;
                    $lodge->pos->x=2154;
                    $lodge->pos->z=11249;

                    return $lodge;

                case 801:
                    $lodge->pos->y=220;
                    $lodge->pos->x=3304;
                    $lodge->pos->z=11377;

                    return $lodge;

                case 900:
                    $lodge->pos->y=323;
                    $lodge->pos->x=-3885;
                    $lodge->pos->z=-7707;

                    return $lodge;

                case 901:
                    $lodge->pos->y=223;
                    $lodge->pos->x=-6070;
                    $lodge->pos->z=-12436;

                    return $lodge;

                case 1000:
                    $lodge->pos->y=314;
                    $lodge->pos->x=-3517;
                    $lodge->pos->z=-119;

                    $lodge->dir->x=225000;
                    $lodge->dir->z=873;

                    return $lodge;

                case 1001:
                    $lodge->pos->y=300;
                    $lodge->pos->x=-7279;
                    $lodge->pos->z=1158;

                    return $lodge;

                case 1100:
                    $lodge->pos->y=245;
                    $lodge->pos->x=8153;
                    $lodge->pos->z=9915;

                    $lodge->dir->x=516;
                    $lodge->dir->z=-856;

                    return $lodge;

                case 1101:
                    $lodge->pos->y=303;
                    $lodge->pos->x=4573;
                    $lodge->pos->z=7317;

                    $lodge->dir->y=-21;
                    $lodge->dir->x=986;
                    $lodge->dir->z=-164;

                    return $lodge;

                default:
                $lodge->success=false;
                return $lodge;
            }
        }
    }

?>