<?php

    namespace BotSdk\InventoryStorageCore;

    use BotSdk\CellContainer;


    class InventoryItem
    {
        public string $id;
        public string $name;
        public string $icon;

        public function __construct(string $id, string $name, string $icon)
        {
            $this->id = $id;
            $this->name = $name;
            $this->icon = $icon;
        }

        public function View():CellContainer{

            $cell =new CellContainer();
            $cell->Command = $this->id;
            $cell->Label = $this->name;
            $cell->ImageUrl = "http://demoplace.gamestore.test/img/".  $this->icon;

            return $cell;
        }

    }
