<?php

    namespace BotSdk\InventoryStorageCore;

    use BotSdk\CellContainer;
    use SdkGService;

    class DrganRequest
    {

        public int $from;
        public int $to;
    }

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
                $cell->ImageUrl = "https://dev.onflex.ru/img/".$item->icon;
            }else {
                $cell->Label = "[empty]";
            }

            return $cell;
        }

        public function initStorage() {
            global $ITEMS_BASE;

            if (!isset($this->_service->CustomData["storages"])) $this->_service->CustomData["storages"] = [];
            if (!isset($this->_service->CustomData["storages"][$this->_storageKey])) {

                $kitStart = [
                    0 => null,
                    1 => "gun1",
                    2 => "hat2",
                    3 => null,
                ];
                $this->_service->CustomData["storages"][$this->_storageKey] = $kitStart;
            }
        }

        public function parseDragCommand(): ?DrganRequest {

            if (!str_starts_with($this->_service->ReadData()->Command, "drop_")) {
                return null;
            }

            $this->initStorage();
            $_storage = &$this->_service->CustomData["storages"][$this->_storageKey];

            $ex = explode("__", $this->_service->ReadData()->Command);
            $from = $ex[1];
            $to = $ex[2];

            if (!str_starts_with($from, $this->_storageKey)) return null;
            if (!str_starts_with($to, $this->_storageKey)) return null;

            $from = str_replace($this->_storageKey, '', $from);
            $to = str_replace($this->_storageKey, '', $to);

            $from = intval($from);
            $to = intval($to);

            if ($_storage[$from] == null) return null;
            if ($_storage[$to] != null) return null;


            $r = new DrganRequest();
            $r->from = $from;
            $r->to = $to;

            return $r;

        }
        public function renderCommand() {
            $this->initStorage();
            $_storage = &$this->_service->CustomData["storages"][$this->_storageKey];
            $_storage = $this->storage();

            $comandParse = $this->parseDragCommand();

            if (!$comandParse) return;
            $_storage[$comandParse->to] = $_storage[$comandParse->from];
            $_storage[$comandParse->from] = null;

        }

        public function storage() {

            $_storage = &$this->_service->CustomData["storages"][$this->_storageKey];
            return $_storage;
        }

        public function renderCells() {

            global $ITEMS_BASE;

            $this->initStorage();

            $this->renderCommand();
            $_storage = $this->storage();

            $res = [];

            for ($K = 0; $K < $this->_size; $K++) {

                $slot = $_storage[$K];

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
