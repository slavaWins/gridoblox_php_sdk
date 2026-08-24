<?php

    namespace BotSdk\InventoryStorageCore;

    use BotSdk\CellContainer;

    class InventoryItem
    {
        public string $id;
        public string $name;

        public string $icon;
        public string $category;

        public function __construct(string $id, string $name, string $icon, string $category = "none") {
            $this->id = $id;
            $this->name = $name;
            $this->icon = $icon;
            $this->category = $category;
        }

        public function UntrimedImage(): string {
            $xz = str_replace("?trim=1", "", $this->icon);
            $xz = str_replace("?trim", "", $xz);

            return $xz;
        }

        public function View(): CellContainer {

            $cell = new CellContainer();
            $cell->Command = $this->id;
            $cell->Label = $this->name;
            $cell->ImageUrl = "".$this->icon;

            return $cell;
        }

    }
