<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Resources;

use Harryqt\Aiograpi\Connector\AiograpiConnector;
use Harryqt\Aiograpi\Requests\User\DeleteUserFollowRequest;
use Harryqt\Aiograpi\Requests\User\GetUserFollowingRequest;
use Harryqt\Aiograpi\Requests\User\GetUserReelsRequest;
use Harryqt\Aiograpi\Requests\User\GetUserRequest;

class UserResource
{
    public function __construct(
        protected AiograpiConnector $connector,
    ) {}

    public function get(
        ?string $userId = null,
        ?string $username = null,
    ) {
        return $this->connector
            ->send(new GetUserRequest($userId, $username,
            ))
            ->json();
    }

    public function following(
        string $userId,
        ?int $amount = null,
    ) {
        return $this->connector
            ->send(new GetUserFollowingRequest(
                $userId,
                $amount,
            ))
            ->json();
    }

    public function reels(
        ?string $userId = null,
        ?string $username = null,
        ?int $amount = null,
        ?string $cursor = null,
    ) {
        return $this->connector
            ->send(new GetUserReelsRequest(
                $userId,
                $username,
                $amount,
                $cursor,
            ))
            ->json();
    }

    public function unfollow(
        int $userId,
    ) {
        return $this->connector
            ->send(new DeleteUserFollowRequest(
                $userId,
            ))
            ->json();
    }
}
