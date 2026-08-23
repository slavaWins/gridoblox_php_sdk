<?php

    namespace BotSdk\InventoryStorageCore;

    use BotSdk\CellContainer;
    use SdkGService;

    class InventoryStorage
    {

        public SdkGService $_service;
        public string $_storageKey;
        public int $_size = 4;

        public function __construct(SdkGService $_service, $storageKey, $size = 4) {
            $this->_service = $_service;
            $this->_storageKey = $storageKey;
            $this->_size = $size ?? 4;
        }

        public function ViewCell(?InventoryItem $item = null, $slotId = null): CellContainer {

            $cell = new CellContainer();
            $cell->Command = $this->_storageKey.$slotId;

            $cell->DragSupport = true;
            $cell->DropSupport = true;

            if ($item != null) {
                $cell->Label = $item->name;
                $cell->ImageUrl = "http://demoplace.gamestore.test/img/".$item->icon;
            }

            return $cell;
        }

        public function renderCells() {

            global $ITEMS_BASE;

            if (!isset($this->_service->CustomData["storages"])) $this->_service->CustomData["storages"] = [];
            if (!isset($this->_service->CustomData["storages"][$this->_storageKey])) {

                $kitStart = [
                    0 => null,
                    1 => "gun1",
                    2 => "hat2",
                    3 => "hat2",
                ];
                $this->_service->CustomData["storages"][$this->_storageKey] = $kitStart;
            }

            $_storage = &$this->_service->CustomData["storages"][$this->_storageKey];

            $res = [];

            foreach ($_storage as $K => $slot) {

                if ($K == $this->_size - 1) continue;

                if ($slot == null) {
                    $res[] = $this->ViewCell(null, $K);
                    continue;
                }

                /**
                 * @var InventoryItem $item Массив предметов инвентаря
                 */
                $item = array_find($ITEMS_BASE, fn($item) => $item->id === $slot);

                if (!$item) {
                    $res[] = $this->ViewCell(null, $K);
                    continue;
                }


                $res[] = $this->ViewCell($item, $K);
            }

            return $res;

        }

    }
