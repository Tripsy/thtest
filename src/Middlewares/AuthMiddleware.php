<?php

declare(strict_types=1);

namespace ThinkHuge\Middlewares;

use ThinkHuge\Core\Config;
use ThinkHuge\Core\Middleware;
use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Models\AuthModel;
use ThinkHuge\Models\UserModel;

class AuthMiddleware implements Middleware
{
    /**
     * @throws \Exception
     */
    public function handle(Request $request, \Closure $next): Response
    {
        try {
            $authModel = new AuthModel();

            $authModel->attachJwtTokenData($request);

            $activeToken = $authModel->getActiveToken();

            if (!$activeToken) {
                throw new \Exception('No active token found');
            }

            // Check if token is expired
            if ($activeToken->expire_at < time()) {
                $authModel->delete();

                throw new \Exception('Token model is expired');
            }

            $activeTokenMetadata = json_decode($activeToken->metadata, true);

            if ($activeTokenMetadata != $authModel->prepareAuthTokenMetadata($request)) {
                throw new \Exception('Token metadata is not the same as the one in the database');
            }

            $userModel = new UserModel();

            $user = $userModel->getById($activeToken->user_id);

            if (time() - $activeToken->expire_at <= Config::get('AUTH_REFRESH_EXPIRE')) {
                $activeToken->update([
                    'used_at' => (new \DateTime())->format('Y-m-d H:i:s'),
                    'expire_at' => createFutureDate((int)Config::get('AUTH_EXPIRE'))->format('Y-m-d H:i:s'),
                ]);
            } else {
                $activeToken->update([
                    'used_at' => (new \DateTime())->format('Y-m-d H:i:s'),
                ]);
            }

            $request->setUser($user);

            return $next($request);
        } catch (\Exception $e) {
            //            dump($e->getMessage());

            return $next($request);
        }
    }
}
