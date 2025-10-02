<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\View;
use ThinkHuge\Enums\Currency;
use ThinkHuge\Enums\HttpStatus;
use ThinkHuge\Models\BalanceModel;
use ThinkHuge\Models\UserModel;
use ThinkHuge\Policies\BalancePolicy;

class BalanceController
{
    /**
     * @throws \Exception
     */
    public function find(Request $request): Response
    {
        $filter = [
            'name' => $request->get('name'),
            'startDate' => $request->get('startDate'),
            'endDate' => $request->get('endDate'),
        ];

        $results = (new BalanceModel())->find($filter);

        $content = View::render('balance.find', [
            'filter' => $filter,
            'results' => $results
        ]);

        return Response::html($content, HttpStatus::OK);
    }

    /**
     * @throws \Exception
     */
    public function create(Request $request): Response
    {
        $policy = new BalancePolicy($request->getUser());

        $policy->create();

        $user_id = $request->get('user_id');
        $user_name = null;

        if (!empty($user_id)) {
            $userModel = new UserModel();

            $user = $userModel->getById($user_id);

            if (!empty($user)) {
                $user_name = $user->name;
            }
        }

        $content = View::render('balance.create', [
            'user_id' => $request->get('user_id'),
            'user_name' => $user_name,
//            'transaction_types' => TransactionType::values(),
            'currencies' => Currency::values(),
        ]);

        return Response::html($content, HttpStatus::OK);
    }
}
