<?php

    namespace BotSdk;

    class PlayCommandRequest
    {
        public int $PlaceId;
        public string $Command;
    }

    class PlayerDataModel // implements IBaseModel (если нужен интерфейс)
    {
        public int $Id;
        public int $PlayerId;
        public int $PlaceId;
        public string $CustomState;
        public string $CustomData;
        public ?\DateTime $CreatedAt = null;
        public ?\DateTime $UpdatedAt = null;
    }

    class CommandServerRequest
    {
        public int $PlaceId;
        public string $Command;
        public int $PlayerId;
        public string $PlayerName;
        public string $Token;
        public PlayerDataModel|array $PlayerData;
    }

    class RemoteServerResponse
    {
        public ScreenState $Screen;
        public string $CustomState;
        public string $CustomData;
    }
