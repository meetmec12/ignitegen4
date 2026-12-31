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

class LocalGovernmentsController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/localgovernmentslist[/{id}]", [PermissionMiddleware::class], "list.local_governments")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "LocalGovernmentsList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/localgovernmentsadd[/{id}]", [PermissionMiddleware::class], "add.local_governments")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "LocalGovernmentsAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/localgovernmentsview[/{id}]", [PermissionMiddleware::class], "view.local_governments")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "LocalGovernmentsView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/localgovernmentsedit[/{id}]", [PermissionMiddleware::class], "edit.local_governments")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "LocalGovernmentsEdit");
    }
}
