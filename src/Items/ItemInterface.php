<?php

namespace GildedRose\Items;

interface ItemInterface
{

    /**
     * General item update logic
     *
     * @return void
     */
    public function update(): void;

    /**
     * Per item type quality update logic
     *
     * @return void
     */
    public function updateQuality(): void;

    /**
     * Apply quality restrictions
     * Ensures quality is within allowed bounds
     *
     * @return void
     */
    public function applyRestrictions(): void;

}