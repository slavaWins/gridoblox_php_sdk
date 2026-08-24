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
        private ?InventoryComposite $_composite = null;

        public SdkGService $_service;
        public string $_storageKey;
        public int $_size = 4;
        public array $rules = [];
        public array $placeholders = [];
        public array $kitStart = [];
        public ?string $slotBacgroundImage = 'ui/modern/Cell.png';
        public ?string $slotBacgroundColor = "#3D5D7C";

        public function __construct(SdkGService $_service, $storageKey, $size = 4) {
            $this->_service = $_service;
            $this->_storageKey = $storageKey;
            $this->_size = $size ?? 4;
        }
        public function setComposite(InventoryComposite $composite): void
        {
            $this->_composite = $composite;
        }
        public function RuleCanDrop(?InventoryItem $item, $slotId): bool {

            if ($slotId < 0 || $slotId >= $this->_size) return false;

            $this->initStorage();

            if ($item==null) return false;

            $storage = $this->storage();

            if (!empty($storage[$slotId])) return false;


            if (empty($this->rules)) return true;
            if (empty($this->rules[$slotId])) return true;

            return $this->rules[$slotId] == $item->category;
        }

        public function ViewCell(?InventoryItem $item = null, $slotId = null): CellContainer {

            $cell = new CellContainer();
            $cell->Command = $this->_storageKey.$slotId;
            $cell->BgUrl = $this->slotBacgroundImage;
            $cell->BgColor = $this->slotBacgroundColor;

            $cell->DragSupport = true;
            $cell->DropSupport = true;

            if ($item) {
                $cell->Label = $item->name;
                $cell->ImageUrl = "".$item->icon;

                return $cell;
            }

            if (!empty($this->placeholders[$slotId])) {
                $cell->ImageUrl = $this->placeholders[$slotId];
            }

            $cell->Label = "[empty]";

            return $cell;
        }

        public function initStorage() {
            global $ITEMS_BASE;

            if (!isset($this->_service->CustomData["storages"])) $this->_service->CustomData["storages"] = [];
            if (!isset($this->_service->CustomData["storages"][$this->_storageKey])) {

                $start = [];
                for ($i = 0; $i < $this->_size; $i++) {
                    $start[$i] = null;

                    if (isset($this->kitStart[$i]) && $this->kitStart[$i] != null) {

                        $item = array_find($ITEMS_BASE, fn($item) => $item->id === $this->kitStart[$i]);
                        if ($item != null) {
                            $start[$i] = $this->kitStart[$i];
                        }
                    }
                }

                $this->_service->CustomData["storages"][$this->_storageKey] = $start;
            }
        }

        public function parseDragCommand(): ?DrganRequest
        {
            $command = $this->_service->ReadData()->Command;

            // Проверяем префикс команды
            if (!str_starts_with($command, "drop_")) {
                return null;
            }

            $this->initStorage();

            // Получаем хранилище
            $storage = $this->_service->CustomData["storages"][$this->_storageKey] ?? null;
            if ($storage === null || !is_array($storage)) {
                return null;
            }

            // Разбираем команду: drop__{from}__{to}
            $parts = explode("__", $command);
            if (count($parts) !== 3) {
                return null; // Неправильный формат команды
            }

            $fromRaw = $parts[1];
            $toRaw = $parts[2];

            // Проверяем что оба параметра начинаются с ключа хранилища
            if (!str_starts_with($fromRaw, $this->_storageKey)) {
                return null;
            }
            if (!str_starts_with($toRaw, $this->_storageKey)) {
                return null;
            }

            // Безопасное извлечение индексов (удаляем ключ хранилища)
            $fromStr = substr($fromRaw, strlen($this->_storageKey));
            $toStr = substr($toRaw, strlen($this->_storageKey));

            // Проверяем что остались только цифры
            if (!ctype_digit($fromStr) || !ctype_digit($toStr)) {
                return null;
            }

            $from = intval($fromStr);
            $to = intval($toStr);

            // Проверяем валидность индексов
            if ($from < 0 || $from >= $this->_size) {
                return null;
            }
            if ($to < 0 || $to >= $this->_size) {
                return null;
            }

            // Проверяем что исходный слот не пуст, а целевой пуст
            if (!isset($storage[$from]) || $storage[$from] === null) {
                return null;
            }
            if (isset($storage[$to]) && $storage[$to] !== null) {
                return null;
            }

            // Создаем объект запроса
            $request = new DrganRequest();
            $request->from = $from;
            $request->to = $to;

            return $request;
        }
        public function renderCommand() {
            global $ITEMS_BASE;

            $this->initStorage();
            $_storage = &$this->_service->CustomData["storages"][$this->_storageKey];
            $_storage = $this->storage();

            $comandParse = $this->parseDragCommand();
            if (!$comandParse) return;

            if ($_storage[$comandParse->from] == null) return;
            $item = array_find($ITEMS_BASE, fn($item) => $item->id === $_storage[$comandParse->from]);


            if (!$this->RuleCanDrop($item, $comandParse->to)) return;
            $_storage[$comandParse->to] = $_storage[$comandParse->from];
            $_storage[$comandParse->from] = null;

        }

        public function storage() {

            $_storage = &$this->_service->CustomData["storages"][$this->_storageKey];

            return $_storage;
        }

        public function getItemBySlot($slotId) :?InventoryItem{

            global $ITEMS_BASE;

            $_storage = $this->storage();
            if(!isset($_storage[$slotId])) return null;

            $item = array_find($ITEMS_BASE, fn($item) => $item->id === $_storage[$slotId]);

            if(!$item) return null;

            return  $item;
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
