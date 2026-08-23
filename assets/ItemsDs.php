<?php

    include_once "BotSdk/InventoryStorageCore/InventoryItem.php";

    use BotSdk\InventoryStorageCore\InventoryItem;

    /**
     * @var InventoryItem[] $ITEMS_BASE Массив предметов инвентаря
     */
    $ITEMS_BASE = [];

    $item = new InventoryItem("gun1", "Дробач", "250.png","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("gun2", "Винтовка", "251.png","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("gun3", "Фн", "252.png","gun");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("hat1", "Шапка1", "Hat1.png", "hat");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("hat2", "Шапка", "Hat2.png", "hat");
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
