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

class CandidatesController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/candidateslist[/{id}]", [PermissionMiddleware::class], "list.candidates")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CandidatesList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/candidatesadd[/{id}]", [PermissionMiddleware::class], "add.candidates")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CandidatesAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/candidatesview[/{id}]", [PermissionMiddleware::class], "view.candidates")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CandidatesView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/candidatesedit[/{id}]", [PermissionMiddleware::class], "edit.candidates")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CandidatesEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/candidatesdelete[/{id}]", [PermissionMiddleware::class], "delete.candidates")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CandidatesDelete");
    }
}
