<?php

    include_once "BotSdk/InventoryStorageCore/InventoryItem.php";

    use BotSdk\InventoryStorageCore\InventoryItem;

    /**
     * @var InventoryItem[] $ITEMS_BASE Массив предметов инвентаря
     */
    $ITEMS_BASE = [];

    $item = new InventoryItem("gun1", "Дробач", "MortyRig/Gun1.png?trim","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("gun2", "Винтовка", "MortyRig/Gun2.png?trim","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("gun3", "Фн", "MortyRig/Gun3.png?trim","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("gun3", "Фн", "MortyRig/Gun4.png?trim","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("pistol1", "Пистолет 1", "MortyRig/Pistol1.png?trim","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("pistol2", "Пистолет 2", "MortyRig/Pistol2.png?trim","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("pistol3", "Пистолет 3", "MortyRig/Pistol3.png?trim","gun");
    $ITEMS_BASE[] = $item;


    $item = new InventoryItem("hat1", "Шапка 1", "MortyRig/Hat1.png?trim", "hat");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("hat2", "Шапка 2", "MortyRig/Hat2.png?trim", "hat");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("hat3", "Шапка 3", "MortyRig/Hat3.png?trim", "hat");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("hat4", "Шапка 4", "MortyRig/Hat4.png?trim", "hat");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("armor1", "Броня 1", "MortyRig/Armor1.png?trim", "armor");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("armor2", "Броня 2", "MortyRig/Armor2.png?trim", "armor");
    $ITEMS_BASE[] = $item;


    $item = new InventoryItem("CopperIngots", "CopperIngots", "CopperIngots.png");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("jilet01", "jilet01", "jilet01.png");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("eat1", "Ham", "Ham.png", "eat");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("box1", "2", "2.png");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("eat2", "Grapes", "Grapes.png", "eat");
    $ITEMS_BASE[] = $item;

