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

class StatestblController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/statestbllist[/{stateid}]", [PermissionMiddleware::class], "list.statestbl")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "StatestblList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/statestbladd[/{stateid}]", [PermissionMiddleware::class], "add.statestbl")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "StatestblAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/statestblview[/{stateid}]", [PermissionMiddleware::class], "view.statestbl")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "StatestblView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/statestbledit[/{stateid}]", [PermissionMiddleware::class], "edit.statestbl")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "StatestblEdit");
    }
}
