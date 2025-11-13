<?php
/**
 * @OA\Info(
 *     title="MovieStore API",
 *     description="API documentation for the MovieStore web application",
 *     version="1.0.0",
 *     @OA\Contact(
 *         email="harisonpl@gmail.com",
 *         name="SDP"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost/sdp/backend",
 *     description="Local development server"
 * )
 *
 * @OA\Components(
 *     @OA\SecurityScheme(
 *         securityScheme="ApiKey",
 *         type="apiKey",
 *         in="header",
 *         name="Authentication"
 *     )
 * )
 */
