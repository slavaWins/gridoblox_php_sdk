<?php

    namespace States;

    use BotSdk\BaseState;
    use BotSdk\ButtonInline;
    use BotSdk\CellContainer;
    use BotSdk\ColumnContainer;
    use BotSdk\GridContainer;
    use BotSdk\ImageLayerinContainer;
    use BotSdk\InventoryStorageCore\InventoryStorage;
    use BotSdk\Layer;
    use BotSdk\RowContainer;
    use BotSdk\ScreenState;
    use BotSdk\TextAlign;
    use BotSdk\TextLabel;

    class DesignState extends BaseState
    {
        public function Command(): ScreenState {
            $screen = new ScreenState();

            if ($this->service === null) {
                die("no ser");
            }
            /*
                        if ($this->service->ReadData()->Command == "start") {
                            return $this->MoveToState(StartState::class);
                        }
                        if ($this->service->ReadData()->Command == "inv") {
                            return $this->MoveToState(InvState::class);
                        }
                        if ($this->service->ReadData()->Command == "home") {
                            return $this->MoveToState(HomeState::class);
                        }
            */
            $screen->BackgroundImage = "https://dev.onflex.ru/img/ui/modern/backInv.png";

            // Создаем основной контейнер
            $mainContainer = new ColumnContainer();
            $mainContainer->Padding = 0;

            // Верхняя панель с кнопками
            $rowContainer = new RowContainer();
            $rowContainer->Spacing = 19;
            $rowContainer->Padding = 24;
            $rowContainer->Align = TextAlign::Center;
            $rowContainer->IsExpandWidth = true;

            $button1 = new ButtonInline("[ВЕЩИ]");
            $button1->Command = "VESHI";
            $button1->IconLeftUrl = "https://dev.onflex.ru/img/2.png";

            $button2 = new ButtonInline("[ДОНАТ]");
            $button2->Command = "VESHI";
            $button2->IconLeftUrl = "https://dev.onflex.ru/img/vlute_04.png";

            $button3 = new ButtonInline("[Квесты]");
            $button3->Command = "VESHI";
            $button3->IconLeftUrl = "https://dev.onflex.ru/img/1.png";

            $rowContainer->Items = [$button1, $button2, $button3];

            // Основной контент
            $contentContainer = new ColumnContainer();
            $contentContainer->IsExpandWidth = true;
            $contentContainer->Padding = 32;

            // HP Bar
            $hpRow = new RowContainer();
            $hpRow->Command = "BARHP";
            $hpRow->BgColor = "#101A24";
            $hpRow->BgUrl = "https://dev.onflex.ru/img/ui/modern/GradientBar.png";
            $hpRow->Spacing = 16;
            $hpRow->Align = TextAlign::Center;
            $hpRow->Padding = 9;

            $hpLabel1 = new TextLabel("LEVEL", 16);
            $hpLabel2 = new TextLabel("14", 40);

            $expColumn = new ColumnContainer();
            $expColumn->Spacing = 4;
            $expColumn->Align = TextAlign::Left;
            $expColumn->Padding = 0;

            $expLabel1 = new TextLabel("EXPERIANCE BAR", 10);
            $expLabel1->Command = "EXP INNER";
            $expLabel2 = new TextLabel("4224k / 22512k", 10);

            $expColumn->Items = [$expLabel1, $expLabel2];
            $hpRow->Items = [$hpLabel1, $hpLabel2, $expColumn];

            // Grid контейнер с инвентарем
            $gridContainer = new GridContainer();
            $gridContainer->BgPreserveAspect = true;
            $gridContainer->RowCountFixed = 2;
            $gridContainer->SpacingX = 150;
            $gridContainer->SpacingY = 30;
            $gridContainer->SizeX = 122;
            $gridContainer->SizeY = 122;
            //$gridContainer->Items = $this->getInventoryItemsLogic();

            $_InventoryStorage = new InventoryStorage($this->service, 'equip', 4);

            $gridContainer->Items = $_InventoryStorage->renderCells();


            // Добавляем LayerChar в начало массива
            array_unshift($gridContainer->Items, $this->getLayerChar());

            // Панель с категориями
            $categoryRow = new RowContainer();
            $categoryRow->BgColor = "#101A24";
            $categoryRow->BgUrl = "https://dev.onflex.ru/img/ui/modern/PanelWide.png";
            $categoryRow->Spacing = 42;
            $categoryRow->Padding = 18;
            $categoryRow->Align = TextAlign::Center;

            $categoryRow->Items = [
                new TextLabel("ВЕЩИ", 26),
                new TextLabel("ЕДА", 26),
            ];

            // Двойная сетка (Guns и Props)
            $doubleGridRow = new RowContainer();
            $doubleGridRow->IsExpandWidth = true;
            $doubleGridRow->Spacing = 8;

            // Левая колонка - Guns
            $gunsColumn = new ColumnContainer();
            $gunsColumn->Items = [
                new TextLabel("Guns", 16),
                $this->createGunsGrid(),
            ];

            // Правая колонка - Props
            $propsColumn = new ColumnContainer();
            $propsColumn->Items = [
                new TextLabel("Props", 16),
                $this->createPropsGrid(),
            ];

            $doubleGridRow->Items = [$gunsColumn, $propsColumn];

            // Дополнительные элементы
            $label1 = new TextLabel("LEVEL");
            $label2 = new TextLabel("LEVEL", 30);
            $label3 = new TextLabel("14", 50);

            $updateButton = new ButtonInline("Update");
            $updateButton->BgUrl = "https://dev.onflex.ru/img/ui/modern/CellWide.png";

            // Собираем все в контент-контейнер
            $contentContainer->Items = [
                $hpRow,
                $gridContainer,
                $categoryRow,
                $doubleGridRow,
                $label1,
                $label2,
                $label3,
                $updateButton,
            ];

            // Собираем основной контейнер
            $mainContainer->Items = [$rowContainer, $contentContainer];
            $screen->Container = $mainContainer;

            return $screen;
        }

        private function getLayerChar(): ImageLayerinContainer {
            $layerChar = new ImageLayerinContainer();
            $layerChar->Command = "ClickLayer";
            $layerChar->IsFlip = true;
            $layerChar->IsFill = true;

            $layer1 = new Layer("https://dev.onflex.ru/img/Body1.png");
            $layer2 = new Layer("https://dev.onflex.ru/img/Hat2.png");
            $layerChar->Layers = [$layer1, $layer2];

            return $layerChar;
        }

        private function createGunsGrid(): GridContainer {
            $grid = new GridContainer();
            $grid->SizeX = 240;
            $grid->SizeY = 90;
            $grid->RowCountFixed = 4;
            $grid->Items = $this->getInventoryItems("https://dev.onflex.ru/img/ui/modern/CellWide.png");

            return $grid;
        }

        private function createPropsGrid(): GridContainer {
            $grid = new GridContainer();
            $grid->SizeX = 70;
            $grid->SizeY = 70;
            $grid->Items = $this->getInventoryItemsAll();

            return $grid;
        }

        private function getInventoryItemsLogic(string $cellBg = "https://dev.onflex.ru/img/ui/modern/Cell.png"): array {
            $itemsStorage = [
                [
                    "icon" => "https://dev.onflex.ru/img/Flintlock.png",
                    "name" => "Мушкет",
                    "ammo" => "1 / 1",
                ],
                [
                    "icon" => "https://dev.onflex.ru/img/250.png",
                    "name" => "Дробовик",
                    "ammo" => "2 / 2",
                ],
                [
                    "icon" => "https://dev.onflex.ru/img/251.png",
                    "name" => "Винтовка",
                    "ammo" => "10 / 20",
                ],
            ];
            $response = [];

            $pd = $this->service->CustomData;

            $dropCmd = null;
            if (str_starts_with($this->service->ReadData()->Command, "drop_")) {
                $ex = explode("__", $this->service->ReadData()->Command);
                $dropCmd = [
                    'from' => $ex[1],
                    'to'   => $ex[2],
                ];
            }

            if (!isset($pd["inv"])) {
                $pd["inv"] = [
                    0 => null,
                    1 => 1,
                    2 => 2,
                    3 => null,
                ];
            }

            if ($dropCmd) {
                if ($pd["inv"][$dropCmd['to']] === null && $pd["inv"][$dropCmd['from']] != null) {
                    $pd["inv"][$dropCmd['to']] = $pd["inv"][$dropCmd['from']];
                    $pd["inv"][$dropCmd['from']] = null;
                }
            }

            $this->service->CustomData = $pd;

            foreach ($pd["inv"] as $K => $slotContent) {
                $itemST = null;

                if ($slotContent != null) {
                    $itemST = $itemsStorage[$slotContent] ?? null;
                }

                if ($itemST == null) {
                    $cell1 = new CellContainer();
                    $cell1->DragSupport = false;
                    $cell1->DropSupport = true;
                    $cell1->BgColor = "#3D5D7C";
                    $cell1->BgUrl = $cellBg;

                    $cell1->Label = "[empty]";
                    $cell1->Command = $K;
                    $response[] = $cell1;
                    continue;
                }

                $cell1 = new CellContainer();
                $cell1->DragSupport = true;
                $cell1->DropSupport = true;
                $cell1->BgColor = "#3D5D7C";
                $cell1->BgUrl = $cellBg;
                $cell1->ImageUrl = $itemST["icon"];
                $cell1->Label = $itemST["name"];
                $cell1->IconRight = "https://dev.onflex.ru/img/star.png";
                $cell1->Command = $K;
                $response[] = $cell1;

            }

            return $response;
        }

        private function getInventoryItems(string $cellBg = "https://dev.onflex.ru/img/ui/modern/Cell.png"): array {
            global $ITEMS_BASE;

            $res = [];

            $i=-1;
            foreach ($ITEMS_BASE as $item) {
                $i++;
                if($i==4)break;
                $res[] = $item->View();
            }

            return $res;

        }

        private function getInventoryItemsAll(): array {
            global $ITEMS_BASE;

            $res = [];

            foreach ($ITEMS_BASE as $item) {

                $res[] = $item->View();
            }

            return $res;

        }

    }
