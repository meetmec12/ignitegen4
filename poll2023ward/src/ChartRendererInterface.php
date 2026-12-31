<?php

namespace PHPMaker2024\pollparrotapp2023ward;

/**
 * Chart renderer interface
 */
interface ChartRendererInterface
{

    public function getContainer($width, $height);

    public function getScript($width, $height);
}
