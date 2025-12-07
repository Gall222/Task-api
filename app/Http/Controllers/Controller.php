<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Task API",
 *     version="1.0.0",
 *     description="Документация API для управления задачами"
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Основной API сервер"
 * )
 *
 * @OA\Tag(
 *     name="Tasks",
 *     description="Операции с задачами"
 * )
 *
 * @OA\Tag(
 *     name="Users",
 *     description="Операции с пользователями"
 * )
 *
 * @OA\Tag(
 *     name="Auth",
 *     description="Аутентификация и авторизация"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token",
 *     description="Введите ваш токен Sanctum для авторизации"
 * )
 *
 * @OA\Schema(
 *     schema="SuccessResponse",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string"),
 *     @OA\Property(property="data", type="object")
 * )
 *
 * @OA\Schema(
 *     schema="ErrorResponse",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=false),
 *     @OA\Property(property="message", type="string"),
 *     @OA\Property(property="errors", type="object")
 * )
 */
abstract class Controller
{

}
