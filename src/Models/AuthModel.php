<?php

declare(strict_types=1);

namespace ThinkHuge\Models;

use ThinkHuge\Core\Config;
use ThinkHuge\Core\Request;

final class AuthModel extends BaseModel
{
    // Model properties
    public ?int $user_id = null;
    public ?string $ident = null;
    public string|array|null $metadata = null;

    protected ?string $created_at = null;
    public ?string $used_at = null;
    public ?string $expire_at = null;

    public function __construct()
    {
        parent::__construct();

        $this->setTable('account_token');
        $this->setColumns(['user_id', 'ident', 'metadata', 'created_at', 'used_at', 'expire_at']);
    }

    /**
     * Save entry
     */
    private function save(): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO $this->table (user_id, ident, metadata, created_at, used_at, expire_at) VALUES (:user_id, :ident, :metadata, NOW(), NOW(), :expire_at)"
        );

        $stmt->execute([
            'user_id' => $this->user_id,
            'ident' => $this->ident,
            'metadata' => is_array($this->metadata) ? json_encode($this->metadata) : $this->metadata,
            'expire_at' => $this->expire_at,
        ]);
    }

    /**
     * @throws \Exception
     */
    private function createAuthToken(int $user_id): array
    {
        $ident = uuid();
        $expire_at = createFutureDate((int)Config::get('AUTH_EXPIRE'));

        $jwtPayload = jwtPayload('auth', $expire_at, [
            'user_id' => $user_id,
            'ident' => $ident,
        ]);

        $jwtToken = jwtEncode($jwtPayload, Config::get('AUTH_SECRET'));

        return [$jwtToken, $ident, $expire_at];
    }

    public function prepareAuthTokenMetadata(Request $request): array
    {
        return [
            'user-agent' => $request->header('User-Agent') ?? '',
            'accept-language' => $request->header('Accept-Language') ?? '',
            'ip' => $request->ip(),
        ];
    }

    /**
     * @throws \Exception
     */
    public function setupAuth(Request $request, int $user_id): string
    {
        [$token, $ident, $expire_at] = $this->createAuthToken($user_id);

        // Set model properties
        $this->user_id = $user_id;
        $this->ident = $ident;
        $this->metadata = json_encode($this->prepareAuthTokenMetadata($request));
        $this->expire_at = $expire_at->format('Y-m-d H:i:s');

        // Create token
        $this->save();

        return $token;
    }

    /**
     * Get jwt token data (eg: `sub`) via cookie & set model properties (eg: `id`, `ident`)
     *
     * @throws \Exception
     */
    public function attachJwtTokenData(Request $request): void
    {
        $jwtToken = $request->cookie(Config::get('AUTH_TOKEN'));

        if (!$jwtToken) {
            throw new \Exception('Jwt token not set');
        }

        $jwtPayload = jwtDecode($jwtToken, Config::get('AUTH_SECRET'));

        if (!$jwtPayload) {
            throw new \Exception('Jwt payload is empty');
        }

        if ($jwtPayload->aud != 'auth') {
            throw new \Exception('Invalid jwt `aud`');
        }

        if ($jwtPayload->exp < time()) {
            throw new \Exception('Jwt token expired');
        }

        $jwtTokenData = json_decode($jwtPayload->sub, true);

        $this->user_id = $jwtTokenData['user_id'] ?? null;
        $this->ident = $jwtTokenData['ident'] ?? null;
    }

    public function getActiveToken(): ?AuthModel
    {
        $stmt = $this->db->prepare("
            SELECT 
                id, metadata, expire_at 
            FROM $this->table 
            WHERE 
                    ident = :ident
                AND user_id = :user_id
            LIMIT 1");

        $stmt->execute([
            'ident' => $this->ident,
            'user_id' => $this->user_id,
        ]);

        $data = $stmt->fetch();

        return $data ? $this->fill($data) : null;
    }
}
