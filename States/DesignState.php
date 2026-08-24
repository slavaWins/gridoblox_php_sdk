<?php

    namespace States;

    use BotSdk\BaseState;
    use BotSdk\ButtonInline;
    use BotSdk\ColumnContainer;
    use BotSdk\GridContainer;
    use BotSdk\ImageLayerinContainer;
    use BotSdk\InventoryStorageCore\InventoryComposite;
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

            $equpInventoryStorage = new InventoryStorage($this->service, 'equiped', 4);
            /*   $EqupInventoryStorage->kitStart = [
                   0 => 'hat1',
                   1 => "zxvzxv",
                   2 => "hat2",
                   3 => "gun1",
               ];*/

            $equpInventoryStorage->placeholders = [
                0 => 'p_hat.png',
                1 => 'p_armor.png',
                2 => 'p_gun.png',
                3 => 'knife.png',
            ];

            $equpInventoryStorage->rules = [
                0 => 'hat',
                1 => 'armor',
                2 => 'gun',
                3 => 'eat',
            ];

            $BackpackInventoryStorage = new InventoryStorage($this->service, 'myitems3', 16);
            $BackpackInventoryStorage->kitStart = [
                'hat1',
                "eat1",
                "eat1",
                "eat2",
                "eat2",
                "hat2",
                "gun1",
                "gun2",
                "hat2",
                "armor1",
                "armor2",
            ];

            $composite = new InventoryComposite($this->service);
            $composite->addInventory($equpInventoryStorage);
            $composite->addInventory($BackpackInventoryStorage);

            $composite->update();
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
            $screen->BackgroundImage = "ui/modern/backInv.png";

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
            $button1->IconLeftUrl = "2.png";

            $button2 = new ButtonInline("[ДОНАТ]");
            $button2->Command = "VESHI";
            $button2->IconLeftUrl = "vlute_04.png";

            $button3 = new ButtonInline("[Квесты]");
            $button3->Command = "VESHI";
            $button3->IconLeftUrl = "1.png";

            $rowContainer->Items = [$button1, $button2, $button3];

            // Основной контент
            $contentContainer = new ColumnContainer();
            $contentContainer->IsExpandWidth = true;
            $contentContainer->Padding = 8;

            // HP Bar
            $hpRow = new RowContainer();
            $hpRow->Command = "BARHP";
            $hpRow->BgColor = "#101A24";
            $hpRow->BgUrl = "ui/modern/GradientBar.png";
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
            $gridContainer->Items = $equpInventoryStorage->renderCells();

            // Добавляем LayerChar в начало массива
            array_unshift($gridContainer->Items, $this->getLayerChar($equpInventoryStorage));

            // Панель с категориями
            $categoryRow = new RowContainer();
            $categoryRow->BgColor = "#101A24";
            $categoryRow->BgUrl = "ui/modern/PanelWide.png";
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
                new TextLabel("Guns", 16, align: TextAlign::Center),
                $this->createGunsGrid(),
            ];

            $grid = new GridContainer();
            $grid->SizeX = 70;
            $grid->SizeY = 70;
            $grid->Items = $BackpackInventoryStorage->renderCells();

            // Правая колонка - Props
            $propsColumn = new ColumnContainer();
            $propsColumn->Items = [
                new TextLabel("Props", 16),
                $grid,
            ];

            $doubleGridRow->Items = [$gunsColumn, $propsColumn];

            $updateButton = new ButtonInline("Update");
            $updateButton->BgUrl = "ui/modern/CellWide.png";

            // Собираем все в контент-контейнер
            $contentContainer->Items = [
                $hpRow,
                $gridContainer,
                $categoryRow,
                $doubleGridRow,
                $updateButton,
            ];

            // Собираем основной контейнер
            $mainContainer->Items = [$rowContainer, $contentContainer];
            $screen->Container = $mainContainer;

            return $screen;
        }

        private function getLayerChar(InventoryStorage $inventoryStorage): ImageLayerinContainer {
            $layerChar = new ImageLayerinContainer();
            $layerChar->Command = "ClickLayer";
            $layerChar->IsFlip = false;
            $layerChar->IsFill = true;

            $layerChar->Layers = [];

            $armor = $inventoryStorage->getItemBySlot(1);
            if ($armor){
                $layerChar->Layers[] = new Layer($armor->UntrimedImage());
            } else{
                $layerChar->Layers[] = new Layer("MortyRig/Armor0.png");
            }

            $layerChar->Layers[] = new Layer("MortyRig/Head1.png");

            $hat = $inventoryStorage->getItemBySlot(0);
            if ($hat) $layerChar->Layers[] = new Layer($hat->UntrimedImage());


            $gun = $inventoryStorage->getItemBySlot(2);
            if ($gun) $layerChar->Layers[] = new Layer($gun->UntrimedImage());



            return $layerChar;
        }

        private function createGunsGrid(): GridContainer {
            $grid = new GridContainer();
            $grid->SizeX = 240;
            $grid->SizeY = 90;
            $grid->RowCountFixed = 4;
            $grid->Items = $this->getInventoryItems("ui/modern/CellWide.png");

            return $grid;
        }

        private function getInventoryItems(string $cellBg = "ui/modern/Cell.png"): array {
            global $ITEMS_BASE;

            $res = [];

            $i = -1;
            foreach ($ITEMS_BASE as $item) {
                $i++;
                if ($i == 4) break;
                $res[] = $item->View();
            }

            return $res;

        }


    }
