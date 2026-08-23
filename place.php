<?php



    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);


    include_once "BotSdk/ContractsGs.php";
    include_once "BotSdk/SdkGService.php";
    include_once "BotSdk/StateCore/BaseState.php";
    include_once "BotSdk/StateCore/RouterGame.php";
    include_once "BotSdk/InventoryStorageCore/InventoryStorage.php";
    include_once "BotSdk/InventoryStorageCore/InventoryComposite.php";
    include_once "States/StartState.php";
    include_once "States/DesignState.php";
    include "assets/ItemsDs.php";

    use BotSdk\StateCore\RouterGame;
    use States\StartState;

    $PLACE_ID = 1;
    $PLACE_TOKEN = "pct_y57AYmnbNf4kozwv";

    $game = new SdkGService($PLACE_ID, $PLACE_TOKEN);
    $game->ValidateOrFail();
    $request = $game->ReadData();


    $router = new RouterGame();
    $state = $router->RouteState($request->PlayerData['CustomState'], StartState::class, $game);
    //$state = new \States\DesignState($game);

    $screen = $state->Command();

    $game->Response($screen);
