<?php

namespace GildedRose;

use GildedRose\Items\ItemInterface;

class ItemFactory
{

    /**
     * Create item object from array
     *
     * @param array $items
     * @return array<ItemInterface>
     */
    public static function createFromArray(array $items = []): array
    {
        $itemObjs = [];
        foreach ($items as $item) {

            $itemObjs[] = self::create($item['name'], $item['sellIn'], $item['quality']);
        }
        return $itemObjs;
    }

    /**
     * Create item object from array
     *
     * @param array $items
     * @return array<ItemInterface|Item>
     */
    public static function createFromItemArray(array $items = []): array
    {
        $itemObjs = [];
        /** @var Item $item */
        foreach ($items as $item) {

            $itemObjs[] = self::create($item->name, $item->sellIn, $item->quality);
        }
        return $itemObjs;
    }

    /**
     * Create item object in their respectful class
     *
     * @param string $name
     * @param int $sellIn
     * @param int $quality
     * @return ItemInterface
     */
    public static function create(string $name, int $sellIn, int $quality): ItemInterface
    {
        if ($name === 'Aged Brie') {
            return new Items\AgedBrie($name, $sellIn, $quality);
        }
        // if Sulfuras is in string
        if (strpos($name, 'Sulfuras') !== false) {
            return new Items\Sulfuras($name, $sellIn, $quality);
        }
        // if Backstage passes is in string
        if (strpos($name, 'Backstage passes') !== false) {
            return new Items\BackstagePasses($name, $sellIn, $quality);
        }
        // if Conjured is in string
        if (strpos($name, 'Conjured') !== false) {
            return new Items\Conjured($name, $sellIn, $quality);
        }
        return new Items\Item($name, $sellIn, $quality);
    }
}