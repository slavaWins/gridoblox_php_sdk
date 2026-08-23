<?php

    include_once "ContractsGs.php";
    include_once "ContractsApiGs.php";

    use BotSdk\CommandServerRequest;
    use BotSdk\GsContainer;
    use BotSdk\RemoteServerResponse;
    use BotSdk\ScreenState;
    use BotSdk\TextLabel;

    class SdkGService
    {

        public $PLACE_ID = 1;
        public $PLACE_TOKEN = "pct_y57AYmnbNf4kozwv";
        public static string $URL;

        public function __construct($id, $token) {

            $this->PLACE_ID = $id;
            $this->PLACE_TOKEN = $token;
            SdkGService::$URL = $this->getSiteRootUrl();
        }

        private function convertKeysToLower($data) {
            if (is_array($data)) {
                $result = [];
                foreach ($data as $key => $value) {
                    // Меняем ключ на нижний регистр
                    $newKey = is_string($key) ? strtolower($key) : $key;
                    // Рекурсивно обрабатываем значение
                    $result[$newKey] = $this->convertKeysToLower($value);
                }

                return $result;
            }

            return $data;
        }

        public  array $CustomData = [];
        public  string $CustomState = "na";


        public function Response(ScreenState $screen) {

            $rReal = new  RemoteServerResponse();
            $rReal->Screen = $screen;

            $ImgPathReal = $this->getSiteRootUrl()."img/";

            $screen->ImgPath = "___IMAGE___PARH___";;


            $rReal->CustomData = json_encode($this->CustomData);
            $rReal->CustomState = $this->CustomState;


            $array = $this->convertKeysToLower(json_decode(json_encode($rReal), true));
            header('Content-Type: application/json');
            $json = json_encode($array, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            $json = str_replace($ImgPathReal, "", $json);
            $json = str_replace($screen->ImgPath, $ImgPathReal, $json);

            echo $json;

            exit;
        }

        private ?CommandServerRequest $isReaded = null ;

        public function ReadData(): CommandServerRequest {
            if($this->isReaded!=null) return $this->isReaded;

            $response = new CommandServerRequest();

            $INPUT = $_POST;
            if (empty($INPUT)) {
                $json = file_get_contents('php://input');
                $INPUT = json_decode($json, true);
            }

            if (empty($INPUT)) {
                return  $response;
            }

            $response->Token = $INPUT['Token'];
            $response->Command = $INPUT['Command'];
            $response->PlaceId = $INPUT['PlaceId'];
            $response->PlayerId = $INPUT['PlayerId'];
            $response->PlayerName = $INPUT['PlayerName'];
            $response->PlayerData = $INPUT['PlayerData'];



           $this->CustomState = $response->PlayerData['CustomState'];

            try {
               // json_decode($response->PlayerData['CustomData']);
                $this->CustomData = json_decode($response->PlayerData['CustomData'], true);
            }catch ( Exception $exception){
                $this->CustomData = [];
            }

            $this->isReaded = $response;
            return $response;
        }

        public function ValidateOrFail() {

            $data = $this->ReadData();

            if (empty($data->Token) || $data->Token != $this->PLACE_TOKEN) {
                $this->Response($this->ShowError("Invalid token"));
            }

        }

        public function RouteMain() {

        }

        public function ShowError($msg = "Ошибка игры"): ScreenState {
            $screen = new ScreenState();

            $screen->Container = new GsContainer();
            $screen->Container->Items = [];
            $screen->Container->Items[] = new TextLabel("Ошибка в плейсе", 43);
            $screen->Container->Items[] = new TextLabel($msg, 26);

            return $screen;
        }

        private function getSiteRootUrl() {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'];

            return $protocol.$host.'/';
        }
    }

    function Src(string $partUrl) {
        return SdkGService::$URL."img/".$partUrl;
    }
