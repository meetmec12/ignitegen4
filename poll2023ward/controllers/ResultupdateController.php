<?php

namespace PHPMaker2024\pollparrotapp2023ward;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Delete;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Get;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Map;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Options;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Patch;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Post;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Put;

/**
 * resultupdate controller
 */
class ResultupdateController extends ControllerBase
{
    // custom
    #[Map(["GET", "POST", "OPTIONS"], "/resultupdate[/{params:.*}]", [PermissionMiddleware::class], "custom.resultupdate")]
    public function custom(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "Resultupdate");
    }
}
