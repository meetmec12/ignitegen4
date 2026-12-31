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

class TotalresultController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/totalresultlist[/{id}]", [PermissionMiddleware::class], "list.totalresult")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TotalresultList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/totalresultadd[/{id}]", [PermissionMiddleware::class], "add.totalresult")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TotalresultAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/totalresultview[/{id}]", [PermissionMiddleware::class], "view.totalresult")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TotalresultView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/totalresultedit[/{id}]", [PermissionMiddleware::class], "edit.totalresult")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TotalresultEdit");
    }
}
