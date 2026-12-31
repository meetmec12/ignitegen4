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

class ReportissuesController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/reportissueslist[/{id}]", [PermissionMiddleware::class], "list.reportissues")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ReportissuesList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/reportissuesadd[/{id}]", [PermissionMiddleware::class], "add.reportissues")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ReportissuesAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/reportissuesview[/{id}]", [PermissionMiddleware::class], "view.reportissues")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ReportissuesView");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/reportissuesdelete[/{id}]", [PermissionMiddleware::class], "delete.reportissues")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ReportissuesDelete");
    }
}
