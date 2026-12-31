<?php

namespace PHPMaker2024\pollparrotapp2023ward;

use Psr\Container\ContainerInterface;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Delete;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Get;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Map;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Options;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Patch;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Post;
use PHPMaker2024\pollparrotapp2023ward\Attributes\Put;

class PartiesController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/partieslist[/{id}]", [PermissionMiddleware::class], "list.parties")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PartiesList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/partiesadd[/{id}]", [PermissionMiddleware::class], "add.parties")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PartiesAdd");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/partiesedit[/{id}]", [PermissionMiddleware::class], "edit.parties")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PartiesEdit");
    }
}
