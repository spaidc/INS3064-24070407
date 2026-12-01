<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise C (Bonus): Renderable Interface
 */

interface Renderable
{
    /**
     * Render a view component with the provided data and return the HTML string.
     *
     * @param array<string, mixed> $data
     */
    public function render(array $data): string;
}
