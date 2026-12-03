<?php

namespace Libraries\Middlewares;

use Libraries\Exceptions\UnauthorizedException;
use Libraries\Request;

class AuthUrlMiddleware
{
    public static function handle(Request $request)
    {
        $user = auth()->userUrl();

        if (!$user) {
            throw new UnauthorizedException([
                'message' => 'Unauthorized'
            ]);
        }

        $request->setUser($user);
    }
}