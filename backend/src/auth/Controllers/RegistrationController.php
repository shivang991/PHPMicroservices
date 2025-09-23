<?php

namespace App\Auth\Controllers;

use App\Common\Http\HttpRequestMethod;
use App\Common\Http\HttpStatusCode;
use App\Common\Http\Request;
use App\Common\Http\Response;
use App\Common\Router\RouteHandler;
use App\Common\Services\Database;

class RegistrationController
{

    #[RouteHandler(HttpRequestMethod::POST, "/register")]
    public function register()
    {
        echo "Registered";
    }

    #[RouteHandler(HttpRequestMethod::GET, "/register/:name/")]
    public function registerName(bool $name)
    {
        $content = "Registered $name";
        return new Response(
            content: $content,
            status: HttpStatusCode::OK,
            headers: [
                "Content-Disposition" => "attachment; filename=test.txt",
                // "Content-Type" => "text/plain",
                "Content-Length" => strlen($content)
            ]
        );
    }

    #[RouteHandler(HttpRequestMethod::POST, "/register/:id")]
    public function postTest(string $id, Database $database, Request $request)
    {
        // throw new Exception("Helo");
        // renderJson(["message" => "Hello $id", "db" => $database->ping(), "request" => $request->ping()]);

        $qp = $request->getQueryParam('test');
        return Response::ok(["db" => $database->ping(), "message" => "Hello $id", "qp" => $qp]);
        // echo file_get_contents("php://input");
        // renderJson($_POST);
        // renderJson($_FILES["o"]);
        // $b = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT);
        // renderJson($b);
        // renderJson($request->getFiles("test"));
        // echo $_SERVER["HTTP_CONTENT_TYPE"];
        // return ["id" => $id, "qp" => $request->getQueryParam("test"), "bp" => $request->getBodyParam("test")];
    }
}
