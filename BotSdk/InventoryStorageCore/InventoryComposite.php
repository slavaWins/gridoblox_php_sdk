<?php

    namespace BotSdk\InventoryStorageCore;

    use BotSdk\CellContainer;
    use SdkGService;

    class InventoryComposite
    {
        /**
         * @var InventoryStorage[]
         */
        private array $inventories = [];

        /**
         * @var SdkGService
         */
        private SdkGService $_service;

        /**
         * Карта соответствия команд инвентарям
         */
        private array $commandMap = [];

        public function __construct(SdkGService $service)
        {
            $this->_service = $service;
        }

        /**
         * Добавить инвентарь в композит
         */
        public function addInventory(InventoryStorage $inventory, string $alias = null): void
        {
            $key = $inventory->_storageKey;
            $this->inventories[$key] = $inventory;

            if ($alias) {
                $this->commandMap[$alias] = $key;
            }
        }

        /**
         * Получить инвентарь по ключу
         */
        public function getInventory(string $storageKey): ?InventoryStorage
        {
            return $this->inventories[$storageKey] ?? null;
        }

        /**
         * Получить все инвентари
         */
        public function getAllInventories(): array
        {
            return $this->inventories;
        }

        /**
         * Обработка команды перетаскивания между разными инвентарями
         */
        public function handleCrossDrag(): ?array
        {
            $command = $this->_service->ReadData()->Command;

            // Проверяем префикс команды
            if (!str_starts_with($command, "drop_")) {
                return null;
            }

            // Разбираем команду: drop__{fromStorage}__{fromSlot}__{toStorage}__{toSlot}
            // или формат: drop__{fromStorage}{fromSlot}__{toStorage}{toSlot}
            $parts = explode("__", $command);

            if (count($parts) !== 3) {
                return null;
            }

            $fromRaw = $parts[1];
            $toRaw = $parts[2];

            // Парсим источник
            $fromInfo = $this->parseStorageSlot($fromRaw);
            if (!$fromInfo) {
                return null;
            }

            // Парсим приемник
            $toInfo = $this->parseStorageSlot($toRaw);
            if (!$toInfo) {
                return null;
            }

            $fromStorageKey = $fromInfo['storageKey'];
            $fromSlot = $fromInfo['slot'];
            $toStorageKey = $toInfo['storageKey'];
            $toSlot = $toInfo['slot'];

            // Получаем инвентари
            $fromInventory = $this->getInventory($fromStorageKey);
            $toInventory = $this->getInventory($toStorageKey);

            if (!$fromInventory || !$toInventory) {
                return null;
            }

            // Инициализируем хранилища
            $fromInventory->initStorage();
            $toInventory->initStorage();

            $fromStorage = &$fromInventory->_service->CustomData["storages"][$fromStorageKey];
            $toStorage = &$toInventory->_service->CustomData["storages"][$toStorageKey];

            // Проверяем валидность слотов
            if ($fromSlot < 0 || $fromSlot >= $fromInventory->_size) {
                return null;
            }
            if ($toSlot < 0 || $toSlot >= $toInventory->_size) {
                return null;
            }

            // Проверяем что исходный слот не пуст
            if (!isset($fromStorage[$fromSlot]) || $fromStorage[$fromSlot] === null) {
                return null;
            }

            // Проверяем что целевой слот пуст
            if (isset($toStorage[$toSlot]) && $toStorage[$toSlot] !== null) {
                return null;
            }

            // Получаем предмет
            global $ITEMS_BASE;
            $itemId = $fromStorage[$fromSlot];
            $item = array_find($ITEMS_BASE, fn($item) => $item->id === $itemId);

            if (!$item) {
                return null;
            }

            // Проверяем правило для целевого слота
            if (!$toInventory->RuleCanDrop($item, $toSlot)) {
                return null;
            }

            // Выполняем перемещение
            $toStorage[$toSlot] = $itemId;
            $fromStorage[$fromSlot] = null;

            return [
                'from' => [
                    'storage' => $fromStorageKey,
                    'slot' => $fromSlot
                ],
                'to' => [
                    'storage' => $toStorageKey,
                    'slot' => $toSlot
                ],
                'item' => $item
            ];
        }

        /**
         * Парсинг строки вида "storageKey123" на ключ хранилища и номер слота
         */
        private function parseStorageSlot(string $raw): ?array
        {
            // Ищем совпадение с ключами инвентарей
            foreach ($this->inventories as $key => $inventory) {
                if (str_starts_with($raw, $key)) {
                    $slotStr = substr($raw, strlen($key));
                    if (ctype_digit($slotStr)) {
                        $slot = intval($slotStr);
                        if ($slot >= 0 && $slot < $inventory->_size) {
                            return [
                                'storageKey' => $key,
                                'slot' => $slot
                            ];
                        }
                    }
                }
            }

            return null;
        }

        /**
         * Рендеринг всех ячеек всех инвентарей
         */
        public function renderAllCells(): array
        {
            $result = [];

            foreach ($this->inventories as $key => $inventory) {
                $result[$key] = $inventory->renderCells();
            }

            return $result;
        }

        /**
         * Обновить все инвентари (обработать команды)
         */
        public function update(): void
        {
            // Сначала пытаемся обработать меж-инвентарное перемещение
            $crossResult = $this->handleCrossDrag();

            // Если меж-инвентарное перемещение не было обработано,
            // обрабатываем внутри-инвентарные команды
            if (!$crossResult) {
                foreach ($this->inventories as $inventory) {
                    $inventory->renderCommand();
                }
            }
        }

        /**
         * Создать расширенную ViewCell с поддержкой кросс-инвентарных команд
         */
        public function createCrossCell(InventoryStorage $inventory, ?InventoryItem $item = null, $slotId = null): CellContainer
        {
            $cell = new CellContainer();

            // Создаем команду с полным путем к инвентарю
            $cell->Command = $this->buildDropCommand($inventory->_storageKey, $slotId);

            $cell->DragSupport = true;
            $cell->DropSupport = true;

            if ($item) {
                $cell->Label = $item->name;
                $cell->ImageUrl = "https://dev.onflex.ru/img/" . $item->icon;
                return $cell;
            }

            if (!empty($inventory->placeholders[$slotId])) {
                $cell->ImageUrl = $inventory->placeholders[$slotId];
            }

            $cell->Label = "[empty]";
            return $cell;
        }

        /**
         * Построение команды для перетаскивания между инвентарями
         */
        private function buildDropCommand(string $storageKey, int $slotId): string
        {
            return "drop__{$storageKey}{$slotId}__{target}";
        }
    }
