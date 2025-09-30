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
    public ?array $metadata = null;

    protected ?string $created_at = null;
    protected ?string $used_at = null;
    protected ?string $expire_at = null;

    public function __construct()
    {
        parent::__construct();

        $this->setTable('account_token');
        $this->setColumns(['user_id', 'ident', 'metadata', 'created_at', 'used_at', 'expire_at']);
    }

    /**
     * @description Save entry
     */
    private function save(): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (user_id, ident, metadata, created_at, used_at, expire_at) VALUES (:user_id, :ident, :metadata, NOW(), NOW(), :expire_at)"
        );

        $stmt->execute([
            'user_id' => $this->user_id,
            'ident' => $this->ident,
            'metadata' => json_encode($this->metadata),
            'expire_at' => $this->expire_at,
        ]);
    }

    /**
     * @throws \Exception
     */
    private function createAuthToken(int $user_id): array
    {
        $ident = uuid();
        $expire_at = createFutureDate((int) Config::get('AUTH_EXPIRE'));

        $jwtPayload = jwtPayload('auth', $expire_at, [
            'user_id' => $user_id,
            'ident' => $ident
        ]);

        $jwtToken = jwtEncode($jwtPayload, Config::get('AUTH_SECRET'));

        return [$jwtToken, $ident, $expire_at];
    }

    private function getAuthTokenMetadata(Request $request): array
    {
        return [
            'user-agent'      => $request->header('User-Agent') ?? '',
            'accept-language' => $request->header('Accept-Language') ?? '',
            'ip'              => $request->ip(),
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
        $this->metadata = $this->getAuthTokenMetadata($request);
        $this->expire_at = $expire_at->format('Y-m-d H:i:s');

        // Create token
        $this->save();

        return $token;
    }

//    /**
//     * @description Update existing user
//     * @throws \Exception
//     */
//    public function update(): bool
//    {
//        if (!$this->id) {
//            throw new \Exception('Cannot update user without ID');
//        }
//
//        $stmt = $this->db->prepare(
//            "UPDATE {$this->table} SET name = :name, email = :email, updated_at = NOW() WHERE id = :id"
//        );
//
//        return $stmt->execute([
//            'id' => $this->id,
//            'name' => $this->name,
//            'email' => $this->email,
//        ]);
//    }
}
