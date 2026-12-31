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

class Profile2Controller extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/profile2list[/{id}]", [PermissionMiddleware::class], "list.profile2")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "Profile2List");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/profile2edit[/{id}]", [PermissionMiddleware::class], "edit.profile2")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "Profile2Edit");
    }
}
