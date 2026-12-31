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

class InputresultController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/inputresultlist[/{id}]", [PermissionMiddleware::class], "list.inputresult")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "InputresultList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/inputresultadd[/{id}]", [PermissionMiddleware::class], "add.inputresult")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "InputresultAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/inputresultview[/{id}]", [PermissionMiddleware::class], "view.inputresult")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "InputresultView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/inputresultedit[/{id}]", [PermissionMiddleware::class], "edit.inputresult")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "InputresultEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/inputresultdelete[/{id}]", [PermissionMiddleware::class], "delete.inputresult")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "InputresultDelete");
    }
}
