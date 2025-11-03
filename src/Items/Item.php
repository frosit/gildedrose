<?php

namespace GildedRose\Items;

use GildedRose\Item as BaseItem;

class Item extends BaseItem implements ItemInterface
{

    /**
     * SellIn: decreases by 1 each day.
     * Quality before sellIn: decreases by 1.
     * Quality after sellIn: decreases by 2.
     *
     * @return void
     */
    public function updateQuality(): void
    {
        $this->sellIn--;
        if($this->sellIn < 0) {
            $this->quality -= 2;
        } else {
            $this->quality -= 1;
        }
    }

    /**
     * Main item update logic
     *
     * @return void
     */
    public function update(): void
    {
        $this->updateQuality();
        $this->applyRestrictions();
    }

    /**
     * quality never below 0 or above 50
     *
     * @return void
     */
    public function applyRestrictions(): void
    {
        if($this->quality < 0) {
            $this->quality = 0;
        }
        if($this->quality > 50) {
            $this->quality = 50;
        }
    }

}