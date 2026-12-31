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

class AgentsController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/agentslist[/{id}]", [PermissionMiddleware::class], "list.agents")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AgentsList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/agentsadd[/{id}]", [PermissionMiddleware::class], "add.agents")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AgentsAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/agentsview[/{id}]", [PermissionMiddleware::class], "view.agents")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AgentsView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/agentsedit[/{id}]", [PermissionMiddleware::class], "edit.agents")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AgentsEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/agentsdelete[/{id}]", [PermissionMiddleware::class], "delete.agents")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AgentsDelete");
    }
}
