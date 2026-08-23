<?php

    include_once "BotSdk/InventoryStorageCore/InventoryItem.php";

    use BotSdk\InventoryStorageCore\InventoryItem;


    /**
     * @var InventoryItem[] $ITEMS_BASE Массив предметов инвентаря
     */
    $ITEMS_BASE = [];


    $item = new InventoryItem("gun1", "Дробач", "250.png");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("gun2", "Винтовка", "251.png");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("gun3", "Фн", "252.png");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("hat1", "Шапка1", "Hat1.png");
    $ITEMS_BASE[] = $item;

    $item = new InventoryItem("hat2", "Шапка", "Hat2.png");
    $ITEMS_BASE[] = $item;
